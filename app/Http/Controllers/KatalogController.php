<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\ZonaOngkir;
use App\Services\Kuota;
use App\Services\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class KatalogController extends Controller
{
    // Halaman katalog publik
    public function index()
    {
        $menus = Menu::where('status_aktif', 1)->orderBy('kategori')->orderBy('nama_menu')->get();
        $kuota = Kuota::peta();

        $resolveFoto = function ($m) {
            $withVersion = function (string $relPath): string {
                $abs = public_path($relPath);

                return asset($relPath).(file_exists($abs) ? '?v='.filemtime($abs) : '');
            };

            if (! empty($m->gambar)) {
                if (file_exists(public_path($m->gambar))) {
                    return $withVersion($m->gambar);
                }
                if (file_exists(public_path('storage/'.$m->gambar))) {
                    return $withVersion('storage/'.$m->gambar);
                }
            }

            $nama = strtolower($m->nama_menu);
            if (str_contains($nama, 'lada') || str_contains($nama, 'blackpepper')) {
                return $withVersion('images/menu/menu-lada-hitam.webp');
            }
            if (str_contains($nama, 'teriaki') || str_contains($nama, 'teriyaki')) {
                return $withVersion('images/menu/menu-teriyaki.webp');
            }
            if (str_contains($nama, 'ijo') || str_contains($nama, 'hijau')) {
                return $withVersion('images/menu/menu-sambal-ijo.webp');
            }
            if (str_contains($nama, 'rica') || str_contains($nama, 'merah') || str_contains($nama, 'pedas') || str_contains($nama, 'nampol')) {
                return $withVersion('images/menu/menu-rica-rica.webp');
            }
            if (str_contains($nama, 'original')) {
                return $withVersion('images/menu/menu-original.webp');
            }
            if (str_contains($nama, 'sambal') || str_contains($nama, 'korek') || str_contains($nama, 'ekstra')) {
                return $withVersion('images/menu/menu-ekstra-sambal.webp');
            }
            if (str_contains($nama, 'komplit') || str_contains($nama, 'telur') || str_contains($nama, 'paket')) {
                return $withVersion('images/menu/menu-paket-komplit.webp');
            }
            if (str_contains($nama, 'cumi') || str_contains($nama, 'rendang') || str_contains($nama, 'hitam')) {
                return $withVersion('images/menu/menu-rendang.webp');
            }
            if (str_contains($nama, 'teh') || str_contains($nama, 'es') || str_contains($nama, 'minum')) {
                return $withVersion('images/menu/menu-es-teh.webp');
            }
            if (str_contains($nama, 'kerupuk') || str_contains($nama, 'krupuk')) {
                return $withVersion('images/menu/menu-kerupuk.webp');
            }

            return $withVersion('images/menu/menu-original.webp');
        };

        $item = $menus->map(fn ($m) => [
            'id' => $m->id_menu,
            'nama' => $m->nama_menu,
            'deskripsi' => $m->deskripsi,
            'harga' => (float) $m->harga,
            'kategori' => $m->kategori ?: 'Lainnya',
            'foto' => $resolveFoto($m),
            'sisa' => isset($kuota[$m->id_menu]) ? $kuota[$m->id_menu]['sisa'] : null,
        ])->values();

        return view('katalog.index', [
            'item' => $item,
            'kategori' => $item->pluck('kategori')->unique()->values(),
            'toko' => Toko::status(),
            'jadwal' => Toko::jadwal(),
            'zonas' => ZonaOngkir::where('aktif', 1)->orderBy('nama')->get(),
            'minimum' => Toko::minimumOrder(),
            'gratisMin' => (float) Pengaturan::ambil('gratis_ongkir_minimal', 0),
            'ongkirDefault' => (float) Pengaturan::ambil('ongkir_default', 0),
            'usaha' => $this->usaha(),
            'wa' => $this->nomorWa(),
        ]);
    }

    // Pelanggan mengirim pesanan dari keranjang
    public function store(Request $request)
    {
        // Kolom jebakan untuk bot: manusia tidak melihat dan tidak mengisinya
        if ($request->filled('website')) {
            return redirect()->route('katalog.index');
        }

        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'jenis_layanan' => ['required', 'in:antar,ambil'],
            'id_zona' => ['nullable', 'integer'],
            'alamat' => ['required_if:jenis_layanan,antar', 'nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ], [
            'nama_pelanggan.required' => 'Nama wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP tidak valid.',
            'alamat.required_if' => 'Alamat wajib diisi untuk pesanan antar.',
            'qty.required' => 'Keranjang masih kosong.',
        ]);

        $items = [];
        foreach ((array) $request->input('qty', []) as $idMenu => $qty) {
            $idMenu = (int) $idMenu;
            $qty = (int) $qty;

            if ($idMenu > 0 && $qty > 0) {
                $items[$idMenu] = min($qty, 99);
            }
        }

        if (! $items) {
            return back()->withInput()->with('error', 'Keranjang masih kosong.');
        }

        if ($data['jenis_layanan'] === 'ambil' && empty($data['alamat'])) {
            $data['alamat'] = 'Ambil sendiri';
        }

        // Harga, ongkir, jam buka, minimum order, dan kuota semua dihitung ulang di server
        $data['status'] = 'menunggu_konfirmasi';

        try {
            $pesanan = Pesanan::buat($data, $items, ['publik' => true]);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Tautan bertanda tangan: hanya pemilik pesanan yang punya tautannya
        return redirect(URL::signedRoute('katalog.sukses', ['pesanan' => $pesanan->id_pesanan]));
    }

    // Halaman setelah pesanan tersimpan, dengan tombol kirim ke WhatsApp
    public function sukses(Pesanan $pesanan)
    {
        $pesanan->load(['details.menu', 'zona']);

        $wa = $this->nomorWa();
        $ongkir = (float) ($pesanan->ongkir ?? 0);
        $antar = ($pesanan->jenis_layanan ?? 'antar') !== 'ambil';
        $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');

        $baris = ['Halo, saya mau konfirmasi pesanan:', 'Kode: '.$pesanan->kode_pesanan, ''];
        foreach ($pesanan->details as $d) {
            $baris[] = '- '.($d->menu?->nama_menu ?? 'Menu').' x'.$d->qty.' = '.$rp($d->subtotal);
        }
        $baris[] = '';
        if ($ongkir > 0) {
            $baris[] = 'Ongkir: '.$rp($ongkir);
        }
        $baris[] = 'Total: '.$rp($pesanan->total_harga);
        $baris[] = 'Nama: '.$pesanan->nama_pelanggan;
        $baris[] = $antar ? 'Antar ke: '.$pesanan->alamat : 'Ambil sendiri';
        if ($pesanan->catatan) {
            $baris[] = 'Catatan: '.$pesanan->catatan;
        }

        return view('katalog.sukses', [
            'pesanan' => $pesanan,
            'usaha' => $this->usaha(),
            'antar' => $antar,
            'ongkir' => $ongkir,
            'linkWa' => $wa !== '' ? 'https://wa.me/'.$wa.'?text='.rawurlencode(implode("\n", $baris)) : null,
        ]);
    }

    // Halaman form lacak pesanan publik
    public function lacak(Request $request)
    {
        return view('katalog.lacak', [
            'usaha' => $this->usaha(),
            'toko' => Toko::status(),
            'wa' => $this->nomorWa(),
            'kode' => trim((string) $request->query('kode', '')),
            'noHp' => '',
            'pesanan' => null,
            'dicari' => false,
        ]);
    }

    // Cek status pesanan berdasarkan kode pesanan dan nomor telepon
    public function lacakCari(Request $request)
    {
        $data = $request->validate([
            'kode_pesanan' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'max:25'],
        ], [
            'kode_pesanan.required' => 'Kode pesanan wajib diisi.',
            'no_hp.required' => 'Nomor telepon wajib diisi.',
        ]);

        $kode = strtoupper(trim($data['kode_pesanan']));
        $hpInput = $this->normalisasiNomorHp($data['no_hp']);

        $pesanan = Pesanan::with(['details.menu', 'zona', 'pembayarans'])
            ->whereRaw('UPPER(TRIM(kode_pesanan)) = ?', [$kode])
            ->first();

        $cocok = $pesanan !== null
            && $hpInput !== ''
            && $this->normalisasiNomorHp((string) $pesanan->no_hp) === $hpInput;

        return view('katalog.lacak', [
            'usaha' => $this->usaha(),
            'toko' => Toko::status(),
            'wa' => $this->nomorWa(),
            'kode' => $kode,
            'noHp' => trim($data['no_hp']),
            'pesanan' => $cocok ? $pesanan : null,
            'dicari' => true,
        ]);
    }

    private function normalisasiNomorHp(string $nomor): string
    {
        $digit = preg_replace('/\D+/', '', $nomor) ?? '';

        if ($digit === '') {
            return '';
        }

        if (str_starts_with($digit, '62')) {
            return '0'.substr($digit, 2);
        }

        if (str_starts_with($digit, '8')) {
            return '0'.$digit;
        }

        return $digit;
    }

    private function usaha(): array
    {
        $ambil = fn (string $k, string $b = '') => trim((string) Pengaturan::ambil($k, $b));

        return [
            'nama' => $ambil('usaha_nama') !== '' ? $ambil('usaha_nama') : 'Nasi Cekot',
            'alamat' => $ambil('usaha_alamat'),
            'telepon' => $ambil('usaha_telepon'),
        ];
    }

    // Nomor WhatsApp usaha (dari Info Nota) dalam format 62xxxxxxxxxx
    private function nomorWa(): string
    {
        $raw = (string) Pengaturan::ambil('usaha_telepon', '');
        $nomor = preg_replace('/\D+/', '', $raw !== '' ? $raw : '081360393271') ?? '';

        if ($nomor === '') {
            return '6281360393271';
        }

        if (str_starts_with($nomor, '0')) {
            return '62'.substr($nomor, 1);
        }

        return str_starts_with($nomor, '8') ? '62'.$nomor : $nomor;
    }
}
