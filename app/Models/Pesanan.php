<?php

namespace App\Models;

use App\Services\Hpp;
use App\Services\Kuota;
use App\Services\NotifikasiPesanan;
use App\Services\Toko;
use App\Support\PenggunaAktif;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $primaryKey = 'id_pesanan';

    // Kolom tanggal pesanan dibuat. Kalau migration-mu memakai $table->timestamps()
    // biasa, ganti CREATED_AT menjadi 'created_at'.
    const CREATED_AT = 'tanggal_pesan';

    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'catatan',
        'total_harga',
        'status',
        'id_user_konfirmasi',
        'jenis_layanan',
        'id_zona',
        'ongkir',
    ];

    protected $casts = [
        'total_harga' => 'float',
        'ongkir' => 'float',
    ];

    public const STATUS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'diproses' => 'Diproses',
        'diantar' => 'Diantar',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    // Urutan alur normal sebuah pesanan
    public const ALUR = ['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'diantar', 'selesai'];

    // Label tombol, berdasarkan status TUJUAN
    public const AKSI_LABEL = [
        'dikonfirmasi' => 'Konfirmasi Pesanan',
        'diproses' => 'Mulai Proses',
        'diantar' => 'Tandai Sedang Diantar',
        'selesai' => 'Selesaikan Pesanan',
    ];

    public const STATUS_BAYAR = [
        'belum' => 'Belum bayar',
        'sebagian' => 'Dibayar sebagian',
        'lunas' => 'Lunas',
    ];

    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function penjualan()
    {
        return $this->hasOne(Penjualan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan')->orderBy('id_pembayaran');
    }

    public function zona()
    {
        return $this->belongsTo(ZonaOngkir::class, 'id_zona', 'id_zona');
    }

    public function userKonfirmasi()
    {
        return $this->belongsTo(User::class, 'id_user_konfirmasi', 'id_user');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'id_entitas', 'id_pesanan')
            ->where('entitas', 'pesanan')
            ->orderByDesc('id_audit_log');
    }

    /**
     * Buat pesanan baru lengkap dengan detailnya dalam satu transaction.
     *
     * $data  : nama_pelanggan, no_hp, alamat, catatan (opsional), status (opsional)
     * $items : [id_menu => qty]. Harga SELALU diambil ulang dari tabel menu.
     * $opsi  : ['publik' => true] untuk pesanan dari pelanggan (cek jam buka dan minimum order).
     */
    public static function buat(array $data, array $items, array $opsi = []): self
    {
        $pesanan = DB::transaction(function () use ($data, $items, $opsi) {
            $menus = Menu::where('status_aktif', 1)
                ->whereIn('id_menu', array_keys($items))
                ->get()
                ->keyBy('id_menu');

            if ($menus->count() !== count($items)) {
                throw new \RuntimeException('Ada menu yang sudah tidak tersedia. Muat ulang halaman lalu coba lagi.');
            }

            // Periksa kuota harian (baris kuota dikunci supaya pesanan bersamaan tidak sama-sama lolos)
            Kuota::periksa($items, $menus);

            $subtotal = 0;
            $baris = [];
            foreach ($items as $idMenu => $qty) {
                $menu = $menus[$idMenu];
                $sub = $menu->harga * $qty;
                $subtotal += $sub;
                $baris[] = [$menu, $qty, $sub];
            }

            $jenis = ($data['jenis_layanan'] ?? 'antar') === 'ambil' ? 'ambil' : 'antar';

            // Pesanan dari pelanggan: hanya saat toko buka dan memenuhi minimum order
            if (! empty($opsi['publik'])) {
                $toko = Toko::status();
                if (! $toko['buka']) {
                    throw new \RuntimeException($toko['pesan']);
                }

                $minimum = Toko::minimumOrder();
                if ($minimum > 0 && $subtotal < $minimum) {
                    throw new \RuntimeException('Minimum pesanan Rp '.number_format($minimum, 0, ',', '.').'.');
                }
            }

            $hitung = Toko::ongkir($jenis, $data['id_zona'] ?? null, $subtotal);
            $ongkir = $jenis === 'ambil'
                ? 0.0
                : ((isset($data['ongkir']) && $data['ongkir'] !== '') ? max(0.0, (float) $data['ongkir']) : $hitung['ongkir']);
            $idZona = $jenis === 'ambil' ? null : $hitung['id_zona'];
            $total = $subtotal + $ongkir;

            $status = $data['status'] ?? 'menunggu_konfirmasi';

            $pesanan = self::create([
                'kode_pesanan' => self::buatKode(),
                'nama_pelanggan' => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
                'catatan' => $data['catatan'] ?? null,
                'total_harga' => $total,
                'status' => $status,
                'id_user_konfirmasi' => $status === 'menunggu_konfirmasi' ? null : PenggunaAktif::id(),
                'jenis_layanan' => $jenis,
                'id_zona' => $idZona,
                'ongkir' => $ongkir,
            ]);

            // HPP per porsi dicatat pada saat pesanan dibuat, supaya laba pesanan lama
            // tidak berubah ketika harga bahan naik atau turun
            $hpp = Hpp::peta(array_keys($items));

            foreach ($baris as [$menu, $qty, $sub]) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => $menu->id_menu,
                    'qty' => $qty,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $sub,
                    'hpp_satuan' => $hpp[$menu->id_menu]['hpp'] ?? null,
                ]);
            }

            // Pembayaran awal (DP atau lunas) kalau diisi
            $awal = $data['bayar_awal'] ?? 'belum';
            if (in_array($awal, ['dp', 'lunas'], true)) {
                $dibayar = $awal === 'lunas'
                    ? $total
                    : min((float) ($data['bayar_jumlah'] ?? 0), $total);

                if ($dibayar > 0) {
                    Pembayaran::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'jumlah' => $dibayar,
                        'metode' => $data['bayar_metode'] ?? 'cash',
                        'catatan' => 'Pembayaran awal',
                        'id_user' => PenggunaAktif::id(),
                    ]);
                }
            }

            return $pesanan;
        });

        
        if ($pesanan->status === 'menunggu_konfirmasi') {
            NotifikasiPesanan::kirim($pesanan);
        }

        return $pesanan;
    }

    // Kode urut per hari, contoh: NC-20261022-001
    public static function buatKode(): string
    {
        $awal = 'NC-'.now('Asia/Jakarta')->format('Ymd').'-';

        $terakhir = self::where('kode_pesanan', 'like', $awal.'%')
            ->lockForUpdate()
            ->orderByDesc('kode_pesanan')
            ->value('kode_pesanan');

        $urut = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $awal.sprintf('%03d', $urut);
    }

    // Tanggal pesanan 
    public function getTanggalAttribute()
    {
        return $this->getAttribute($this->getCreatedAtColumn());
    }

    // Status tujuan berikutnya dalam alur, null kalau sudah selesai/dibatalkan
    public function getStatusBerikutnyaAttribute(): ?string
    {
        $i = array_search($this->status, self::ALUR, true);

        return $i === false ? null : (self::ALUR[$i + 1] ?? null);
    }

    // Total yang sudah dibayar (memakai withSum / relasi yang sudah dimuat kalau ada)
    public function getTotalDibayarAttribute(): float
    {
        if (array_key_exists('dibayar', $this->attributes)) {
            return (float) $this->attributes['dibayar'];
        }

        if ($this->relationLoaded('pembayarans')) {
            return (float) $this->pembayarans->sum('jumlah');
        }

        return (float) $this->pembayarans()->sum('jumlah');
    }

    public function getSisaBayarAttribute(): float
    {
        return max(0.0, (float) $this->total_harga - $this->total_dibayar);
    }

    // belum / sebagian / lunas
    public function getStatusBayarAttribute(): string
    {
        $dibayar = $this->total_dibayar;

        if ($dibayar <= 0) {
            return 'belum';
        }

        return $dibayar + 0.001 >= (float) $this->total_harga ? 'lunas' : 'sebagian';
    }

    // Filter daftar pesanan berdasarkan status pembayaran
    public function scopeBayar($query, ?string $status)
    {
        if (! in_array($status, ['belum', 'sebagian', 'lunas'], true)) {
            return $query;
        }

        $tp = $this->getTable();
        $tb = (new Pembayaran)->getTable();
        $dibayar = "(SELECT COALESCE(SUM($tb.jumlah), 0) FROM $tb WHERE $tb.id_pesanan = $tp.id_pesanan)";

        return match ($status) {
            'belum' => $query->whereRaw("$dibayar <= 0"),
            'sebagian' => $query->whereRaw("$dibayar > 0 AND $dibayar < $tp.total_harga"),
            'lunas' => $query->whereRaw("$dibayar >= $tp.total_harga"),
        };
    }

    // Link WhatsApp ke pelanggan (nomor 08xx otomatis jadi 628xx)
    public function getWaLinkAttribute(): string
    {
        $nomor = preg_replace('/\D+/', '', (string) $this->no_hp);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62'.$nomor;
        }

        $pesan = "Halo {$this->nama_pelanggan}, kami dari Nasi Cekot terkait pesanan {$this->kode_pesanan}.";

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan);
    }
}
