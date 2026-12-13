<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\DetailPesanan;
use App\Models\HppMenu;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\ResepMenu;
use App\Services\Hpp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HppController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    // ===================== DAFTAR HPP PER MENU =====================

    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $urut   = $request->query('urut', 'nama');

        $menus = Menu::query()
            ->where('status_aktif', 1)
            ->when($q !== '', fn ($query) => $query->where('nama_menu', 'like', "%{$q}%"))
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $peta = Hpp::peta();

        $semua = $menus->map(function ($m) use ($peta) {
            $h     = $peta[$m->id_menu] ?? null;
            $harga = (float) $m->harga;
            $hpp   = $h['hpp'] ?? null;
            $laba  = $hpp === null ? null : $harga - $hpp;

            return [
                'menu'      => $m,
                'harga'     => $harga,
                'hpp'       => $hpp,
                'bahan'     => $h['bahan'] ?? null,
                'lain'      => $h['lain'] ?? null,
                'laba'      => $laba,
                'margin'    => ($laba !== null && $harga > 0) ? $laba / $harga * 100 : null,
                'status'    => Hpp::status($hpp, $harga),
            ];
        });

        // Ringkasan dihitung dari semua menu (sebelum filter status)
        $hitung = $semua->countBy('status');
        $marginRata = $semua->whereNotNull('margin')->avg('margin');

        $baris = $semua
            ->when(in_array($status, ['belum', 'rugi', 'tipis', 'sehat'], true),
                fn ($c) => $c->where('status', $status));

        $baris = match ($urut) {
            'margin_rendah' => $baris->sortBy(fn ($b) => $b['margin'] ?? PHP_INT_MAX),
            'margin_tinggi' => $baris->sortByDesc(fn ($b) => $b['margin'] ?? -PHP_INT_MAX),
            default         => $baris,
        };

        return view('hpp.index', [
            'baris'      => $baris->values(),
            'hitung'     => $hitung,
            'marginRata' => $marginRata,
            'q'          => $q,
            'status'     => $status,
            'urut'       => $urut,
            'adaBahan'   => Bahan::exists(),
        ]);
    }

    // ===================== RESEP SATU MENU =====================

    public function edit(Menu $menu)
    {
        $bahans = Bahan::orderBy('nama')->get();
        $atur   = HppMenu::where('id_menu', $menu->id_menu)->first();

        // Baris resep: dari input sebelumnya (kalau gagal simpan) atau dari database
        $barisResep = [];
        $idBahan = old('bahan');
        $jumlah  = old('jumlah');

        if (is_array($idBahan)) {
            foreach ($idBahan as $i => $id) {
                $barisResep[] = ['bahan' => $id, 'jumlah' => $jumlah[$i] ?? ''];
            }
        } else {
            $barisResep = ResepMenu::where('id_menu', $menu->id_menu)
                ->orderBy('id_resep')
                ->get()
                ->map(fn ($r) => ['bahan' => $r->id_bahan, 'jumlah' => $r->jumlah])
                ->all();
        }

        return view('hpp.edit', [
            'menu'        => $menu,
            'daftarBahan' => $bahans->map(fn ($b) => [
                'id' => $b->id_bahan, 'nama' => $b->nama, 'satuan' => $b->satuan, 'harga' => (float) $b->harga_satuan,
            ])->values(),
            'barisResep'  => $barisResep,
            'hasilPorsi'  => $atur->hasil_porsi ?? 1,
            'biayaLain'   => (int) ($atur->biaya_lain ?? 0),
        ]);
    }

    public function simpan(Request $request, Menu $menu)
    {
        $request->validate([
            'hasil_porsi' => ['required', 'integer', 'min:1', 'max:9999'],
            'biaya_lain'  => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'bahan'       => ['nullable', 'array'],
            'bahan.*'     => ['nullable', 'integer'],
            'jumlah'      => ['nullable', 'array'],
            'jumlah.*'    => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ], [
            'hasil_porsi.required' => 'Isi satu kali masak menghasilkan berapa porsi.',
            'hasil_porsi.min'      => 'Jumlah porsi minimal 1.',
            'jumlah.*.numeric'     => 'Jumlah bahan harus berupa angka.',
        ]);

        // Gabungkan baris resep (bahan yang sama dijumlahkan, baris kosong dilewati)
        $resep = [];
        foreach ((array) $request->input('bahan', []) as $i => $id) {
            if ($id === null || $id === '') {
                continue;
            }

            $jumlah = (float) ($request->input("jumlah.$i") ?? 0);

            if ($jumlah <= 0) {
                return back()->withInput()->withErrors(['jumlah' => 'Jumlah tiap bahan harus lebih dari 0.']);
            }

            $resep[(int) $id] = ($resep[(int) $id] ?? 0) + $jumlah;
        }

        if ($resep) {
            $ada = Bahan::whereIn('id_bahan', array_keys($resep))->count();

            if ($ada !== count($resep)) {
                return back()->withInput()->withErrors(['bahan' => 'Ada bahan yang tidak ditemukan. Muat ulang halaman.']);
            }
        }

        $biayaLain = (float) $request->input('biaya_lain', 0);

        DB::transaction(function () use ($menu, $request, $resep, $biayaLain) {
            ResepMenu::where('id_menu', $menu->id_menu)->delete();

            foreach ($resep as $idBahan => $jumlah) {
                ResepMenu::create([
                    'id_menu'  => $menu->id_menu,
                    'id_bahan' => $idBahan,
                    'jumlah'   => $jumlah,
                ]);
            }

            if (! $resep && $biayaLain <= 0) {
                HppMenu::where('id_menu', $menu->id_menu)->delete();
            } else {
                HppMenu::updateOrCreate(
                    ['id_menu' => $menu->id_menu],
                    ['hasil_porsi' => (int) $request->input('hasil_porsi'), 'biaya_lain' => $biayaLain]
                );
            }
        });

        $hpp = Hpp::peta([$menu->id_menu])[$menu->id_menu]['hpp'] ?? null;
        $pesan = $hpp === null
            ? "Resep {$menu->nama_menu} dikosongkan."
            : "Resep {$menu->nama_menu} disimpan. HPP per porsi: Rp " . number_format($hpp, 0, ',', '.') . '.';

        return redirect()->route('hpp.index')->with('success', $pesan);
    }

    // ===================== LABA PER MENU (satu bulan) =====================

    public function laba(Request $request)
    {
        $sekarang = now(self::TZ)->locale('id');

        $tahun = (int) $request->query('tahun');
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = $sekarang->year;
        }

        $bulan = (int) $request->query('bulan');
        if ($bulan < 1 || $bulan > 12) {
            $bulan = $tahun === $sekarang->year ? $sekarang->month : 1;
        }

        $awal  = Carbon::create($tahun, $bulan, 1, 0, 0, 0, self::TZ)->locale('id');
        $akhir = $awal->copy()->endOfMonth();

        $tz = config('app.timezone');
        $dari   = $awal->copy()->setTimezone($tz);
        $sampai = $akhir->copy()->setTimezone($tz);

        $tP = (new Pesanan)->getTable();
        $tD = (new DetailPesanan)->getTable();
        $tM = (new Menu)->getTable();
        $kM = (new Menu)->getKeyName();
        $kolomTanggal = (new Pesanan)->getCreatedAtColumn();

        $terjual = DetailPesanan::query()
            ->join($tP, "$tP.id_pesanan", '=', "$tD.id_pesanan")
            ->join($tM, "$tM.$kM", '=', "$tD.id_menu")
            ->where("$tP.status", 'selesai')
            ->whereBetween("$tP.$kolomTanggal", [$dari, $sampai])
            ->selectRaw(
                "$tM.$kM as id_menu, $tM.nama_menu as nama, SUM($tD.qty) as qty, SUM($tD.subtotal) as omzet, "
                . "SUM(CASE WHEN $tD.hpp_satuan IS NOT NULL THEN $tD.hpp_satuan * $tD.qty ELSE 0 END) as hpp_tercatat, "
                . "SUM(CASE WHEN $tD.hpp_satuan IS NULL THEN $tD.qty ELSE 0 END) as qty_tanpa_catatan"
            )
            ->groupBy("$tM.$kM", "$tM.nama_menu")
            ->get();

        $peta = Hpp::peta();

        $baris = $terjual->map(function ($t) use ($peta) {
            $qty   = (int) $t->qty;
            $omzet = (float) $t->omzet;

            // Item tanpa catatan HPP (pesanan lama) dihitung dengan HPP menu saat ini sebagai perkiraan
            $hppSekarang = $peta[$t->id_menu]['hpp'] ?? null;
            $qtyTanpa    = (int) $t->qty_tanpa_catatan;

            $lengkap = $qtyTanpa === 0 || $hppSekarang !== null;
            $adaHpp  = ((float) $t->hpp_tercatat > 0) || $hppSekarang !== null;

            $hppTotal = null;
            $laba = null;
            $margin = null;

            if ($adaHpp && $lengkap) {
                $hppTotal = (float) $t->hpp_tercatat + ($hppSekarang ?? 0) * $qtyTanpa;
                $laba     = $omzet - $hppTotal;
                $margin   = $omzet > 0 ? $laba / $omzet * 100 : null;
            }

            return [
                'nama'      => $t->nama,
                'qty'       => $qty,
                'omzet'     => $omzet,
                'hpp_total' => $hppTotal,
                'laba'      => $laba,
                'margin'    => $margin,
                'perkiraan' => $qtyTanpa > 0 && $hppSekarang !== null,
            ];
        })->sortByDesc(fn ($b) => $b['laba'] ?? -INF)->values();

        $denganHpp = $baris->whereNotNull('laba');

        $total = [
            'omzet' => (float) $denganHpp->sum('omzet'),
            'hpp'   => (float) $denganHpp->sum('hpp_total'),
            'laba'  => (float) $denganHpp->sum('laba'),
        ];
        $total['margin'] = $total['omzet'] > 0 ? $total['laba'] / $total['omzet'] * 100 : null;

        // Pilihan tahun: dari tahun pesanan pertama sampai tahun ini
        $minTanggal = Pesanan::min($kolomTanggal);
        $tahunAwal  = $minTanggal ? Carbon::parse($minTanggal, $tz)->timezone(self::TZ)->year : $sekarang->year;
        $daftarTahun = range($sekarang->year, min($tahunAwal, $sekarang->year));

        return view('hpp.laba', [
            'baris'       => $baris,
            'total'       => $total,
            'tanpaHpp'    => $baris->whereNull('laba')->count(),
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'namaBulan'   => $awal->translatedFormat('F Y'),
            'daftarTahun' => $daftarTahun,
        ]);
    }
}
