<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Penjualan;
use App\Models\Pesanan;
use App\Models\ZonaOngkir;
use App\Services\AuditLogger;
use App\Services\Kuota;
use App\Support\PenggunaAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));
        $bayar = $request->query('bayar');

        // Jumlah pesanan per status (untuk chip filter)
        $counts = Pesanan::query()
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $pesanans = Pesanan::query()
            ->with('userKonfirmasi')
            ->withSum('pembayarans as dibayar', 'jumlah')
            ->bayar($bayar)
            ->when($status && array_key_exists($status, Pesanan::STATUS),
                fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('kode_pesanan', 'like', "%{$q}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%");
            }))
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('pesanans.index', compact('pesanans', 'counts', 'status', 'q', 'bayar'));
    }

    public function create()
    {
        $menus = Menu::where('status_aktif', 1)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $data = compact('menus');

        $data['zonas'] = ZonaOngkir::where('aktif', 1)->orderBy('nama')->get();
        $data['gratisMinimal'] = (float) Pengaturan::ambil('gratis_ongkir_minimal', 0);
        $data['ongkirDefault'] = (float) Pengaturan::ambil('ongkir_default', 0);

        $data['kuota'] = Kuota::peta();

        return view('pesanans.create', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'alamat' => ['required_if:jenis_layanan,antar', 'nullable', 'string', 'max:500'],
            'jenis_layanan' => ['required', 'in:antar,ambil'],
            'id_zona' => ['nullable', 'integer'],
            'ongkir' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:menunggu_konfirmasi,dikonfirmasi'],
            'qty' => ['nullable', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:99'],
            'bayar_awal' => ['nullable', 'in:belum,dp,lunas'],
            'bayar_jumlah' => ['required_if:bayar_awal,dp', 'nullable', 'numeric', 'min:1', 'max:99999999'],
            'bayar_metode' => ['required_if:bayar_awal,dp', 'required_if:bayar_awal,lunas', 'nullable', 'in:cash,transfer,qris'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP tidak valid.',
            'alamat.required_if' => 'Alamat wajib diisi untuk pesanan antar.',
            'qty.*.integer' => 'Jumlah porsi harus berupa angka.',
            'bayar_jumlah.required_if' => 'Isi jumlah DP yang sudah dibayar.',
            'bayar_metode.required_if' => 'Pilih metode pembayaran.',
        ]);

        if (($data['jenis_layanan'] ?? 'antar') === 'ambil' && empty($data['alamat'])) {
            $data['alamat'] = 'Ambil sendiri';
        }

        // Kumpulkan menu yang qty-nya lebih dari 0 (id_menu => qty)
        $items = [];
        foreach ($request->input('qty', []) as $idMenu => $qty) {
            $idMenu = (int) $idMenu;
            $qty = (int) $qty;

            if ($idMenu > 0 && $qty > 0) {
                $items[$idMenu] = min($qty, 99);
            }
        }

        if (! $items) {
            return back()->withInput()->withErrors(['qty' => 'Pilih minimal satu menu.']);
        }

        try {
            $pesanan = Pesanan::buat($data, $items);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        AuditLogger::catat(
            'pesanan.dibuat_panel',
            'pesanan',
            $pesanan->id_pesanan,
            $pesanan->kode_pesanan,
            "Mencatat pesanan {$pesanan->kode_pesanan} untuk {$pesanan->nama_pelanggan} (Rp ".number_format($pesanan->total_harga, 0, ',', '.').')',
            [
                'status' => $pesanan->status,
                'jenis_layanan' => $pesanan->jenis_layanan,
                'total' => $pesanan->total_harga,
            ]
        );

        // Kalau dicentang, langsung buka struk dapur dan cetak otomatis
        if ($request->boolean('cetak_dapur')) {
            return redirect()->route('pesanans.dapur', ['pesanan' => $pesanan, 'cetak' => 1])
                ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dicatat.");
        }

        return redirect()->route('pesanans.show', $pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dicatat.");
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load([
            'details.menu',
            'penjualan',
            'pembayarans.user',
            'zona',
            'userKonfirmasi',
            'auditLogs',
        ]);

        return view('pesanans.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'aksi' => ['required', 'in:lanjut,batal'],
            'metode_bayar' => ['nullable', 'in:cash,transfer,qris'],
        ]);

        return DB::transaction(function () use ($request, $pesanan) {
            // Kunci baris supaya dua klik bersamaan tidak membuat penjualan ganda
            $p = Pesanan::whereKey($pesanan->getKey())->lockForUpdate()->firstOrFail();

            if (in_array($p->status, ['selesai', 'dibatalkan'], true)) {
                return back()->with('error',
                    'Pesanan ini sudah '.strtolower(Pesanan::STATUS[$p->status]).' dan tidak bisa diubah lagi.');
            }

            if ($request->input('aksi') === 'batal') {
                $statusLama = $p->status;
                $dibayar = $p->total_dibayar;
                $p->update(['status' => 'dibatalkan']);

                AuditLogger::catat(
                    'pesanan.status_diubah',
                    'pesanan',
                    $p->id_pesanan,
                    $p->kode_pesanan,
                    "Membatalkan pesanan {$p->kode_pesanan} ({$p->nama_pelanggan})",
                    ['status_lama' => $statusLama, 'status_baru' => 'dibatalkan']
                );

                $pesan = 'Pesanan dibatalkan.';
                if ($dibayar > 0) {
                    $pesan .= ' Sudah ada pembayaran Rp '.number_format($dibayar, 0, ',', '.')
                        .' yang perlu dikembalikan ke pelanggan.';
                }

                return back()->with('success', $pesan);
            }

            $next = $p->status_berikutnya;

            if ($next === null) {
                return back()->with('error', 'Status pesanan tidak bisa dilanjutkan.');
            }

            $metodePenjualan = $request->input('metode_bayar');

            if ($next === 'selesai') {
                $sisa = $p->sisa_bayar;

                if ($sisa > 0.0) {
                    if (! $request->filled('metode_bayar')) {
                        return back()->withErrors(['metode_bayar' => 'Pilih metode untuk sisa pembayaran.']);
                    }

                    Pembayaran::create([
                        'id_pesanan' => $p->id_pesanan,
                        'jumlah' => $sisa,
                        'metode' => $request->input('metode_bayar'),
                        'catatan' => 'Pelunasan saat pesanan selesai',
                        'id_user' => PenggunaAktif::id(),
                    ]);
                }

                // Metode yang dicatat di penjualan
                $metodePenjualan = $p->pembayarans()->orderByDesc('jumlah')->value('metode') ?? $metodePenjualan;
            }

            $statusLama = $p->status;
            $data = ['status' => $next];

            if ($next === 'dikonfirmasi') {
                $data['id_user_konfirmasi'] = PenggunaAktif::id();
            }

            $p->update($data);

            AuditLogger::catat(
                'pesanan.status_diubah',
                'pesanan',
                $p->id_pesanan,
                $p->kode_pesanan,
                'Mengubah status pesanan '.$p->kode_pesanan.' ('.$p->nama_pelanggan.') dari "'
                    .(Pesanan::STATUS[$statusLama] ?? $statusLama).'" menjadi "'.(Pesanan::STATUS[$next] ?? $next).'"',
                ['status_lama' => $statusLama, 'status_baru' => $next]
            );

            
            if ($next === 'selesai') {
                Penjualan::firstOrCreate(
                    ['id_pesanan' => $p->id_pesanan],
                    [
                        'total' => $p->total_harga,
                        'metode_bayar' => $metodePenjualan,
                        'id_user' => PenggunaAktif::id(),
                    ]
                );
            }

            return back()->with('success',
                'Status pesanan diperbarui menjadi "'.Pesanan::STATUS[$next].'".');
        });
    }
}
