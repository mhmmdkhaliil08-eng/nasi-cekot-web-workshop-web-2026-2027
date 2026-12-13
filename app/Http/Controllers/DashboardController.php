<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    public function index()
    {
        $sekarang  = now(self::TZ)->locale('id');
        $awalHari  = $sekarang->copy()->startOfDay();
        $akhirHari = $sekarang->copy()->endOfDay();
        $awalBulan = $sekarang->copy()->startOfMonth();

        // Pembanding: periode yang sama (tanggal 1 s.d. hari ini) di bulan lalu
        $awalBulanLalu  = $sekarang->copy()->subMonthNoOverflow()->startOfMonth();
        $akhirBulanLalu = $awalBulanLalu->copy()
            ->addDays(min($sekarang->day, $awalBulanLalu->daysInMonth) - 1)
            ->endOfDay();

        // ---------- HARI INI ----------
        $hariIni = [
            'penjualan'   => (float) $this->penjualan($awalHari, $akhirHari)->sum('total'),
            'transaksi'   => $this->penjualan($awalHari, $akhirHari)->count(),
            'pesanan'     => $this->pesanan($awalHari, $akhirHari)->count(),
            'pengeluaran' => (float) $this->pengeluaran($awalHari, $akhirHari)->sum('jumlah'),
        ];

        // ---------- BULAN INI vs BULAN LALU ----------
        $bulanIni  = $this->ringkasan($awalBulan, $akhirHari);
        $bulanLalu = $this->ringkasan($awalBulanLalu, $akhirBulanLalu);

        $delta = [
            'penjualan'   => $this->persen($bulanIni['penjualan'], $bulanLalu['penjualan']),
            'pengeluaran' => $this->persen($bulanIni['pengeluaran'], $bulanLalu['pengeluaran']),
            'laba'        => $this->persen($bulanIni['laba'], $bulanLalu['laba']),
        ];

        $margin = $bulanIni['penjualan'] > 0
            ? $bulanIni['laba'] / $bulanIni['penjualan'] * 100
            : null;

        $rataTransaksi = $bulanIni['transaksi'] > 0
            ? $bulanIni['penjualan'] / $bulanIni['transaksi']
            : 0;

        $pesananBulan      = $this->pesanan($awalBulan, $akhirHari);
        $totalPesananBulan = (clone $pesananBulan)->count();
        $batalBulan        = (clone $pesananBulan)->where('status', 'dibatalkan')->count();
        $pelangganUnik     = (clone $pesananBulan)->where('status', '!=', 'dibatalkan')->distinct()->count('no_hp');
        $tingkatBatal      = $totalPesananBulan > 0 ? $batalBulan / $totalPesananBulan * 100 : null;

        // ---------- ANTREAN & PESANAN TERBARU ----------
        $antrean = Pesanan::query()
            ->whereIn('status', ['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'diantar'])
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $pesananTerbaru = Pesanan::query()->orderByDesc('id_pesanan')->limit(6)->get();

        // ---------- MENU TERLARIS (pesanan selesai bulan ini) ----------
        $terlaris = $this->menuTerlaris($awalBulan, $akhirHari);

        // ---------- RINCIAN PER METODE & KATEGORI (bulan ini) ----------
        $perMetode = $this->penjualan($awalBulan, $akhirHari)
            ->selectRaw('metode_bayar, COUNT(*) as banyak, SUM(total) as total')
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        $perKategori = $this->pengeluaran($awalBulan, $akhirHari)
            ->selectRaw('kategori, COUNT(*) as banyak, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->get()
            ->keyBy('kategori');

        // ---------- 7 HARI TERAKHIR ----------
        $perHari   = $this->perHari($sekarang, 30);
        $tujuhHari = array_slice($perHari, -7);

        // ---------- SOROTAN ----------
        $sorotan = $this->sorotan($delta, $bulanIni, $terlaris, $tujuhHari, $perKategori);

        // ---------- DATA GRAFIK ----------
        $donutMetode = $this->donut(
            Penjualan::METODE, $perMetode,
            ['cash' => '#c2570c', 'transfer' => '#5b8bb0', 'qris' => '#e0a458']
        );
        $donutKategori = $this->donut(
            Pengeluaran::KATEGORI, $perKategori,
            ['bahan_baku' => '#c2570c', 'operasional' => '#5b8bb0', 'gaji' => '#8b6bb5', 'lainnya' => '#a8a29e']
        );

        $perBulan = $this->perBulan($sekarang, 6);

        $dataGrafik = [
            'harian' => [
                'labels'      => array_map(fn ($h) => $h['tanggal']->translatedFormat('d M'), $perHari),
                'penjualan'   => array_column($perHari, 'penjualan'),
                'pengeluaran' => array_column($perHari, 'pengeluaran'),
            ],
            'bulanan' => [
                'labels'      => array_column($perBulan, 'label'),
                'penjualan'   => array_column($perBulan, 'penjualan'),
                'pengeluaran' => array_column($perBulan, 'pengeluaran'),
                'laba'        => array_column($perBulan, 'laba'),
            ],
            'jam'      => $this->perJam($sekarang),
            'metode'   => $donutMetode,
            'kategori' => $donutKategori,
        ];

        // ---------- SALAM ----------
        $jam   = (int) $sekarang->format('G');
        $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
        $nama  = auth()->user()?->nama;
        $tanggalLabel = $sekarang->translatedFormat('l, d F Y');

        return view('dashboard.index', compact(
            'salam', 'nama', 'tanggalLabel',
            'hariIni', 'bulanIni', 'bulanLalu', 'delta', 'margin',
            'rataTransaksi', 'pelangganUnik', 'tingkatBatal', 'batalBulan', 'totalPesananBulan',
            'antrean', 'pesananTerbaru', 'terlaris', 'perMetode', 'perKategori',
            'tujuhHari', 'sorotan', 'donutMetode', 'donutKategori', 'dataGrafik'
        ));
    }

    // ===================== QUERY HELPER =====================

    // Batas waktu WIB diubah ke zona waktu aplikasi, karena data disimpan memakai zona itu
    private function zonaApp(Carbon $a, Carbon $b): array
    {
        $tz = config('app.timezone');

        return [$a->copy()->setTimezone($tz), $b->copy()->setTimezone($tz)];
    }

    private function penjualan(Carbon $a, Carbon $b)
    {
        return Penjualan::query()
            ->whereBetween((new Penjualan)->getCreatedAtColumn(), $this->zonaApp($a, $b));
    }

    private function pesanan(Carbon $a, Carbon $b)
    {
        return Pesanan::query()
            ->whereBetween((new Pesanan)->getCreatedAtColumn(), $this->zonaApp($a, $b));
    }

    // Kolom 'tanggal' pengeluaran adalah tanggal pilihan pengguna, jadi dibandingkan per tanggal
    private function pengeluaran(Carbon $a, Carbon $b)
    {
        return Pengeluaran::query()
            ->whereDate('tanggal', '>=', $a->toDateString())
            ->whereDate('tanggal', '<=', $b->toDateString());
    }

    private function ringkasan(Carbon $a, Carbon $b): array
    {
        $penjualan   = (float) $this->penjualan($a, $b)->sum('total');
        $pengeluaran = (float) $this->pengeluaran($a, $b)->sum('jumlah');

        return [
            'penjualan'   => $penjualan,
            'transaksi'   => $this->penjualan($a, $b)->count(),
            'pengeluaran' => $pengeluaran,
            'laba'        => $penjualan - $pengeluaran,
        ];
    }

    private function persen(float $sekarang, float $lalu): ?float
    {
        if ($lalu == 0.0) {
            return null;
        }

        return ($sekarang - $lalu) / abs($lalu) * 100;
    }

    private function menuTerlaris(Carbon $a, Carbon $b)
    {
        [$dari, $sampai] = $this->zonaApp($a, $b);

        $tP = (new Pesanan)->getTable();
        $tD = (new DetailPesanan)->getTable();
        $tM = (new Menu)->getTable();
        $kM = (new Menu)->getKeyName();
        $kolomTanggal = (new Pesanan)->getCreatedAtColumn();

        return DetailPesanan::query()
            ->join($tP, "$tP.id_pesanan", '=', "$tD.id_pesanan")
            ->join($tM, "$tM.$kM", '=', "$tD.id_menu")
            ->where("$tP.status", 'selesai')
            ->whereBetween("$tP.$kolomTanggal", [$dari, $sampai])
            ->selectRaw("$tM.nama_menu as nama, SUM($tD.qty) as qty, SUM($tD.subtotal) as omzet")
            ->groupBy("$tM.$kM", "$tM.nama_menu")
            ->orderByDesc('qty')
            ->limit(5)
            ->get();
    }

    // Penjualan & pengeluaran per hari untuk $jumlah hari terakhir (termasuk hari ini)
    private function perHari(Carbon $sekarang, int $jumlah): array
    {
        $awal  = $sekarang->copy()->subDays($jumlah - 1)->startOfDay();
        $akhir = $sekarang->copy()->endOfDay();

        // Dikelompokkan per tanggal WIB di PHP supaya tidak bergantung zona waktu database
        $penjualanPerHari = $this->penjualan($awal, $akhir)
            ->get(['total', (new Penjualan)->getCreatedAtColumn()])
            ->groupBy(fn ($r) => $r->tanggal->copy()->timezone(self::TZ)->toDateString());

        $pengeluaranPerHari = $this->pengeluaran($awal, $akhir)
            ->selectRaw('DATE(tanggal) as tgl, SUM(jumlah) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $hasil = [];
        for ($i = $jumlah - 1; $i >= 0; $i--) {
            $tgl   = $sekarang->copy()->subDays($i);
            $kunci = $tgl->toDateString();
            $baris = $penjualanPerHari->get($kunci);

            $p = $baris ? (float) $baris->sum('total') : 0.0;
            $e = (float) ($pengeluaranPerHari[$kunci] ?? 0);

            $hasil[] = [
                'tanggal'     => $tgl,
                'hari_ini'    => $i === 0,
                'transaksi'   => $baris ? $baris->count() : 0,
                'penjualan'   => $p,
                'pengeluaran' => $e,
                'selisih'     => $p - $e,
            ];
        }

        return $hasil;
    }

    // Penjualan, pengeluaran, dan laba per bulan untuk $jumlah bulan terakhir
    private function perBulan(Carbon $sekarang, int $jumlah): array
    {
        $awal  = $sekarang->copy()->startOfMonth()->subMonthsNoOverflow($jumlah - 1);
        $akhir = $sekarang->copy()->endOfDay();

        $penjualan = $this->penjualan($awal, $akhir)
            ->get(['total', (new Penjualan)->getCreatedAtColumn()])
            ->groupBy(fn ($r) => $r->tanggal->copy()->timezone(self::TZ)->format('Y-m'))
            ->map(fn ($g) => (float) $g->sum('total'));

        $pengeluaran = $this->pengeluaran($awal, $akhir)
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan, SUM(jumlah) as total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $hasil = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $bulan = $awal->copy()->addMonthsNoOverflow($i);
            $kunci = $bulan->format('Y-m');

            $p = (float) ($penjualan[$kunci] ?? 0);
            $e = (float) ($pengeluaran[$kunci] ?? 0);

            $hasil[] = [
                'label'       => $bulan->translatedFormat('M Y'),
                'penjualan'   => $p,
                'pengeluaran' => $e,
                'laba'        => $p - $e,
            ];
        }

        return $hasil;
    }

    // Jumlah pesanan (tidak dibatalkan) per jam dalam 30 hari terakhir
    private function perJam(Carbon $sekarang): array
    {
        $awal  = $sekarang->copy()->subDays(29)->startOfDay();
        $akhir = $sekarang->copy()->endOfDay();

        $baris = $this->pesanan($awal, $akhir)
            ->where('status', '!=', 'dibatalkan')
            ->get([(new Pesanan)->getCreatedAtColumn()]);

        $hitung = array_fill(0, 24, 0);
        foreach ($baris as $r) {
            $hitung[(int) $r->tanggal->copy()->timezone(self::TZ)->format('G')]++;
        }

        // Tampilkan hanya rentang jam yang ada datanya (plus satu jam di kiri-kanan)
        $ada    = array_keys(array_filter($hitung));
        $dari   = $ada ? max(0, min($ada) - 1) : 8;
        $sampai = $ada ? min(23, max($ada) + 1) : 20;

        $labels = [];
        $data   = [];
        for ($j = $dari; $j <= $sampai; $j++) {
            $labels[] = sprintf('%02d:00', $j);
            $data[]   = $hitung[$j];
        }

        return ['labels' => $labels, 'data' => $data, 'total' => array_sum($hitung)];
    }

    private function donut(array $daftar, $hasil, array $warna): array
    {
        $out = [];
        foreach ($daftar as $kode => $label) {
            $row = $hasil->get($kode);

            $out[] = [
                'label'  => $label,
                'nilai'  => (float) ($row?->total ?? 0),
                'banyak' => (int) ($row?->banyak ?? 0),
                'warna'  => $warna[$kode] ?? '#a8a29e',
            ];
        }

        return $out;
    }

    private function sorotan(array $delta, array $bulanIni, $terlaris, array $tujuhHari, $perKategori): array
    {
        $daftar = [];

        if ($delta['penjualan'] !== null) {
            $daftar[] = sprintf(
                'Penjualan bulan ini %s %s%% dibanding periode yang sama bulan lalu.',
                $delta['penjualan'] >= 0 ? 'naik' : 'turun',
                number_format(abs($delta['penjualan']), 1, ',', '.')
            );
        }

        if ($bulanIni['laba'] < 0) {
            $daftar[] = 'Pengeluaran bulan ini sudah melebihi penjualan. Cek rincian pengeluaran.';
        }

        if ($terlaris->isNotEmpty()) {
            $t = $terlaris->first();
            $daftar[] = "Menu terlaris bulan ini: {$t->nama} ({$t->qty} porsi).";
        }

        $terbaik = collect($tujuhHari)->sortByDesc('penjualan')->first();
        if ($terbaik && $terbaik['penjualan'] > 0) {
            $daftar[] = sprintf(
                'Penjualan tertinggi 7 hari terakhir: %s (Rp %s).',
                $terbaik['tanggal']->translatedFormat('l, d F'),
                number_format($terbaik['penjualan'], 0, ',', '.')
            );
        }

        $terbesar = $perKategori->sortByDesc('total')->first();
        if ($terbesar) {
            $label = Pengeluaran::KATEGORI[$terbesar->kategori] ?? $terbesar->kategori;
            $daftar[] = sprintf(
                'Pengeluaran terbesar bulan ini: %s (Rp %s).',
                $label,
                number_format($terbesar->total, 0, ',', '.')
            );
        }

        return $daftar;
    }
}
