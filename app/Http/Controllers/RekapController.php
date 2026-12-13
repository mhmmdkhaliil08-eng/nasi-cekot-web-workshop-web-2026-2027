<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pengeluaran;
use App\Models\Penjualan;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    // =====================================================================
    //  REKAP TAHUNAN (12 bulan)
    // =====================================================================

    public function index(Request $request)
    {
        $tahun       = $this->tahun($request->query('tahun'));
        $sekarang    = now(self::TZ)->locale('id');
        $baris       = $this->barisTahun($tahun, $sekarang);
        $total       = $this->totalBaris($baris);
        $daftarTahun = $this->daftarTahun($sekarang);

        $bulanBerjalan = $this->bulanBerjalan($tahun, $sekarang);
        $terbaik  = collect($baris)->where('ada', true)->where('penjualan', '>', 0)->sortByDesc('penjualan')->first();
        $rataLaba = $bulanBerjalan > 0 ? $total['laba'] / $bulanBerjalan : 0;

        return view('rekap.index', compact(
            'tahun', 'baris', 'total', 'daftarTahun', 'sekarang', 'terbaik', 'rataLaba', 'bulanBerjalan'
        ));
    }

    public function exportTahun(Request $request)
    {
        $tahun = $this->tahun($request->query('tahun'));
        $baris = $this->barisTahun($tahun, now(self::TZ)->locale('id'));
        $total = $this->totalBaris($baris);

        $isi = [];
        foreach ($baris as $r) {
            $isi[] = [
                $r['nama'], $r['transaksi'], (int) $r['penjualan'], (int) $r['pengeluaran'],
                (int) $r['laba'], $this->csvPersen($r['margin']),
            ];
        }
        $isi[] = [
            'TOTAL', $total['transaksi'], (int) $total['penjualan'], (int) $total['pengeluaran'],
            (int) $total['laba'], $this->csvPersen($total['margin']),
        ];

        return $this->unduh(
            "rekap-tahunan-nasi-cekot-{$tahun}.csv",
            ['Bulan', 'Transaksi', 'Penjualan', 'Pengeluaran', 'Laba Kotor', 'Margin (%)'],
            $isi
        );
    }

    // =====================================================================
    //  RINGKASAN SATU BULAN (penjualan + pengeluaran per hari)
    // =====================================================================

    public function ringkasan(Request $request)
    {
        [$tahun, $bulan] = $this->periode($request);

        return view('rekap.ringkasan', $this->dataRingkasan($tahun, $bulan));
    }

    public function exportRingkasan(Request $request)
    {
        [$tahun, $bulan] = $this->periode($request);
        $d = $this->dataRingkasan($tahun, $bulan);

        $isi = [];
        foreach ($d['harian'] as $h) {
            $isi[] = [
                $h['tanggal']->format('d/m/Y'), $h['transaksi'],
                (int) $h['penjualan'], (int) $h['pengeluaran'], (int) $h['selisih'],
            ];
        }
        $r = $d['ringkasan'];
        $isi[] = ['TOTAL', $r['transaksi'], (int) $r['penjualan'], (int) $r['pengeluaran'], (int) $r['laba']];

        return $this->unduh(
            sprintf('rekap-ringkasan-nasi-cekot-%d-%02d.csv', $tahun, $bulan),
            ['Tanggal', 'Transaksi', 'Penjualan', 'Pengeluaran', 'Selisih'],
            $isi
        );
    }

    // =====================================================================
    //  REKAP PENJUALAN SATU BULAN
    // =====================================================================

    public function penjualan(Request $request)
    {
        [$tahun, $bulan] = $this->periode($request);

        return view('rekap.penjualan', $this->dataPenjualan($tahun, $bulan));
    }

    public function exportPenjualan(Request $request)
    {
        [$tahun, $bulan] = $this->periode($request);
        $d = $this->dataPenjualan($tahun, $bulan);

        $isi = [];
        foreach ($d['harian'] as $h) {
            $baris = [$h['tanggal']->format('d/m/Y'), $h['transaksi']];
            foreach (array_keys(Penjualan::METODE) as $kode) {
                $baris[] = (int) $h['metode'][$kode];
            }
            $baris[] = (int) $h['total'];
            $isi[] = $baris;
        }

        $baris = ['TOTAL', $d['ringkasan']['transaksi']];
        foreach (array_keys(Penjualan::METODE) as $kode) {
            $baris[] = (int) $d['totalMetode'][$kode];
        }
        $baris[] = (int) $d['ringkasan']['penjualan'];
        $isi[] = $baris;

        return $this->unduh(
            sprintf('rekap-penjualan-nasi-cekot-%d-%02d.csv', $tahun, $bulan),
            array_merge(['Tanggal', 'Transaksi'], array_values(Penjualan::METODE), ['Total']),
            $isi
        );
    }

    // =====================================================================
    //  REKAP PENGELUARAN SATU BULAN
    // =====================================================================

    public function pengeluaran(Request $request)
    {
        [$tahun, $bulan] = $this->periode($request);

        return view('rekap.pengeluaran', $this->dataPengeluaran($tahun, $bulan));
    }

    public function exportPengeluaran(Request $request)
    {
        [$tahun, $bulan] = $this->periode($request);
        $d = $this->dataPengeluaran($tahun, $bulan);

        $isi = [];
        foreach ($d['harian'] as $h) {
            $baris = [$h['tanggal']->format('d/m/Y'), $h['banyak']];
            foreach (array_keys(Pengeluaran::KATEGORI) as $kode) {
                $baris[] = (int) $h['kategori'][$kode];
            }
            $baris[] = (int) $h['total'];
            $isi[] = $baris;
        }

        $baris = ['TOTAL', $d['banyak']];
        foreach (array_keys(Pengeluaran::KATEGORI) as $kode) {
            $baris[] = (int) $d['totalKategori'][$kode];
        }
        $baris[] = (int) $d['total'];
        $isi[] = $baris;

        return $this->unduh(
            sprintf('rekap-pengeluaran-nasi-cekot-%d-%02d.csv', $tahun, $bulan),
            array_merge(['Tanggal', 'Catatan'], array_values(Pengeluaran::KATEGORI), ['Total']),
            $isi
        );
    }

    // =====================================================================
    //  DATA PER HALAMAN
    // =====================================================================

    private function dataRingkasan(int $tahun, int $bulan): array
    {
        $k = $this->konteks($tahun, $bulan);

        $ringkasan  = $this->ringkasanBulan($tahun, $bulan);
        $pembanding = $this->pembanding($k);

        $delta = [
            'penjualan'   => $this->persen($ringkasan['penjualan'], $pembanding['penjualan']),
            'pengeluaran' => $this->persen($ringkasan['pengeluaran'], $pembanding['pengeluaran']),
            'laba'        => $this->persen($ringkasan['laba'], $pembanding['laba']),
        ];

        // Penjualan dikelompokkan per tanggal WIB di PHP supaya tidak bergantung zona waktu database
        $jual = $this->penjualanAntara($k['awal'], $k['akhir'])
            ->get(['total', (new Penjualan)->getCreatedAtColumn()])
            ->groupBy(fn ($r) => $r->tanggal->copy()->timezone(self::TZ)->toDateString());

        $keluar = $this->pengeluaranAntara($k['awal'], $k['akhir'])
            ->selectRaw('DATE(tanggal) as tgl, SUM(jumlah) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $harian = [];
        for ($h = 1; $h <= $k['awal']->daysInMonth; $h++) {
            $tgl   = $k['awal']->copy()->day($h);
            $kunci = $tgl->toDateString();
            $grup  = $jual->get($kunci);
            $p = $grup ? (float) $grup->sum('total') : 0.0;
            $e = (float) ($keluar[$kunci] ?? 0);

            $harian[] = [
                'tanggal'     => $tgl,
                'transaksi'   => $grup ? $grup->count() : 0,
                'penjualan'   => $p,
                'pengeluaran' => $e,
                'selisih'     => $p - $e,
            ];
        }

        return array_merge($k, compact('ringkasan', 'pembanding', 'delta', 'harian'));
    }

    private function dataPenjualan(int $tahun, int $bulan): array
    {
        $k = $this->konteks($tahun, $bulan);

        $ringkasan  = $this->ringkasanBulan($tahun, $bulan);
        $pembanding = $this->pembanding($k);
        $deltaPenjualan = $this->persen($ringkasan['penjualan'], $pembanding['penjualan']);

        $transaksi = $this->penjualanAntara($k['awal'], $k['akhir'])
            ->with('pesanan')
            ->orderBy((new Penjualan)->getCreatedAtColumn())
            ->orderBy('id_penjualan')
            ->get();

        $perTanggal = $transaksi->groupBy(fn ($r) => $r->tanggal->copy()->timezone(self::TZ)->toDateString());

        $kosongMetode = array_fill_keys(array_keys(Penjualan::METODE), 0.0);
        $totalMetode  = $kosongMetode;
        $harian = [];

        for ($h = 1; $h <= $k['awal']->daysInMonth; $h++) {
            $tgl   = $k['awal']->copy()->day($h);
            $grup  = $perTanggal->get($tgl->toDateString());
            $metode = $kosongMetode;
            $total = 0.0;

            if ($grup) {
                foreach ($grup as $t) {
                    if (array_key_exists($t->metode_bayar, $metode)) {
                        $metode[$t->metode_bayar] += (float) $t->total;
                        $totalMetode[$t->metode_bayar] += (float) $t->total;
                    }
                    $total += (float) $t->total;
                }
            }

            $harian[] = [
                'tanggal'   => $tgl,
                'transaksi' => $grup ? $grup->count() : 0,
                'metode'    => $metode,
                'total'     => $total,
            ];
        }

        $hariTerbaik = collect($harian)->sortByDesc('total')->first();
        if ($hariTerbaik && $hariTerbaik['total'] <= 0) {
            $hariTerbaik = null;
        }

        $hariAdaPenjualan = collect($harian)->where('transaksi', '>', 0)->count();
        $perMenu = $this->menuTerjual($k['awal'], $k['akhir']);

        return array_merge($k, compact(
            'ringkasan', 'pembanding', 'deltaPenjualan', 'harian', 'totalMetode',
            'hariTerbaik', 'hariAdaPenjualan', 'perMenu', 'transaksi'
        ));
    }

    private function dataPengeluaran(int $tahun, int $bulan): array
    {
        $k = $this->konteks($tahun, $bulan);

        $total      = (float) $this->pengeluaranAntara($k['awal'], $k['akhir'])->sum('jumlah');
        $pembanding = $this->pembanding($k);
        $deltaPengeluaran = $this->persen($total, $pembanding['pengeluaran']);

        $rincian = $this->pengeluaranAntara($k['awal'], $k['akhir'])
            ->orderBy('tanggal')
            ->orderBy('id_pengeluaran')
            ->get();

        $banyak     = $rincian->count();
        $perTanggal = $rincian->groupBy(fn ($r) => $r->tanggal->format('Y-m-d'));

        $kosongKategori = array_fill_keys(array_keys(Pengeluaran::KATEGORI), 0.0);
        $totalKategori  = $kosongKategori;
        $banyakKategori = array_fill_keys(array_keys(Pengeluaran::KATEGORI), 0);
        $harian = [];

        for ($h = 1; $h <= $k['awal']->daysInMonth; $h++) {
            $tgl  = $k['awal']->copy()->day($h);
            $grup = $perTanggal->get($tgl->toDateString());
            $kategori = $kosongKategori;
            $jumlahHari = 0.0;

            if ($grup) {
                foreach ($grup as $p) {
                    if (array_key_exists($p->kategori, $kategori)) {
                        $kategori[$p->kategori] += (float) $p->jumlah;
                        $totalKategori[$p->kategori] += (float) $p->jumlah;
                        $banyakKategori[$p->kategori]++;
                    }
                    $jumlahHari += (float) $p->jumlah;
                }
            }

            $harian[] = [
                'tanggal'  => $tgl,
                'banyak'   => $grup ? $grup->count() : 0,
                'kategori' => $kategori,
                'total'    => $jumlahHari,
            ];
        }

        $hariTertinggi = collect($harian)->sortByDesc('total')->first();
        if ($hariTertinggi && $hariTertinggi['total'] <= 0) {
            $hariTertinggi = null;
        }

        $kategoriTerbesar = null;
        if ($total > 0) {
            $kode = array_search(max($totalKategori), $totalKategori, true);
            $kategoriTerbesar = ['label' => Pengeluaran::KATEGORI[$kode] ?? $kode, 'nilai' => $totalKategori[$kode]];
        }

        $hariDipakai = $k['berjalan'] ? $k['sekarang']->day : $k['awal']->daysInMonth;
        $rataPerHari = $hariDipakai > 0 ? $total / $hariDipakai : 0;

        return array_merge($k, compact(
            'total', 'banyak', 'pembanding', 'deltaPengeluaran', 'rincian', 'harian',
            'totalKategori', 'banyakKategori', 'hariTertinggi', 'kategoriTerbesar', 'rataPerHari'
        ));
    }

    // =====================================================================
    //  PERHITUNGAN & HELPER
    // =====================================================================

    private function tahun($input): int
    {
        $t = (int) $input;

        return ($t >= 2000 && $t <= 2100) ? $t : now(self::TZ)->year;
    }

    // Tahun dan bulan dari ?tahun=&bulan= (default: bulan berjalan)
    private function periode(Request $request): array
    {
        $sekarang = now(self::TZ);
        $tahun = $this->tahun($request->query('tahun'));
        $bulan = (int) $request->query('bulan');

        if ($bulan < 1 || $bulan > 12) {
            $bulan = $tahun === $sekarang->year ? $sekarang->month : 1;
        }

        return [$tahun, $bulan];
    }

    // Data umum yang dipakai semua halaman bulanan
    private function konteks(int $tahun, int $bulan): array
    {
        $sekarang = now(self::TZ)->locale('id');
        $awal     = Carbon::create($tahun, $bulan, 1, 0, 0, 0, self::TZ)->locale('id');
        $sebelum  = $awal->copy()->subMonthNoOverflow();
        $berikut  = $awal->copy()->addMonthNoOverflow();

        return [
            'tahun'       => $tahun,
            'bulan'       => $bulan,
            'awal'        => $awal,
            'akhir'       => $awal->copy()->endOfMonth(),
            'sekarang'    => $sekarang,
            'namaBulan'   => $awal->translatedFormat('F Y'),
            'berjalan'    => $tahun === $sekarang->year && $bulan === $sekarang->month,
            'daftarTahun' => $this->daftarTahun($sekarang),
            'sebelum'     => ['tahun' => $sebelum->year, 'bulan' => $sebelum->month, 'label' => $sebelum->translatedFormat('F Y')],
            'berikut'     => $berikut->gt($sekarang)
                ? null
                : ['tahun' => $berikut->year, 'bulan' => $berikut->month, 'label' => $berikut->translatedFormat('F Y')],
            'dicetak'     => $sekarang->translatedFormat('d F Y, H:i'),
        ];
    }

    // Pembanding: bulan sebelumnya. Kalau bulan ini masih berjalan, bandingkan jumlah hari yang sama.
    private function pembanding(array $k): array
    {
        $sebelum    = $k['awal']->copy()->subMonthNoOverflow();
        $sampaiHari = $k['berjalan'] ? min($k['sekarang']->day, $sebelum->daysInMonth) : null;

        return $this->ringkasanBulan($sebelum->year, $sebelum->month, $sampaiHari);
    }

    private function bulanBerjalan(int $tahun, Carbon $sekarang): int
    {
        if ($tahun < $sekarang->year) {
            return 12;
        }

        return $tahun === $sekarang->year ? $sekarang->month : 0;
    }

    // Pilihan tahun: dari tahun data paling awal sampai tahun ini
    private function daftarTahun(Carbon $sekarang): array
    {
        $tahunAwal = $sekarang->year;
        $tz = config('app.timezone');

        $minJual = Penjualan::min((new Penjualan)->getCreatedAtColumn());
        if ($minJual) {
            $tahunAwal = min($tahunAwal, Carbon::parse($minJual, $tz)->timezone(self::TZ)->year);
        }

        $minKeluar = Pengeluaran::min('tanggal');
        if ($minKeluar) {
            $tahunAwal = min($tahunAwal, Carbon::parse($minKeluar)->year);
        }

        return range($sekarang->year, $tahunAwal);
    }

    // Batas waktu WIB diubah ke zona waktu aplikasi, karena data disimpan memakai zona itu
    private function zonaApp(Carbon $a, Carbon $b): array
    {
        $tz = config('app.timezone');

        return [$a->copy()->setTimezone($tz), $b->copy()->setTimezone($tz)];
    }

    private function penjualanAntara(Carbon $a, Carbon $b)
    {
        return Penjualan::query()
            ->whereBetween((new Penjualan)->getCreatedAtColumn(), $this->zonaApp($a, $b));
    }

    private function pengeluaranAntara(Carbon $a, Carbon $b)
    {
        return Pengeluaran::query()
            ->whereDate('tanggal', '>=', $a->toDateString())
            ->whereDate('tanggal', '<=', $b->toDateString());
    }

    private function barisTahun(int $tahun, Carbon $sekarang): array
    {
        $awal  = Carbon::create($tahun, 1, 1, 0, 0, 0, self::TZ);
        $akhir = $awal->copy()->endOfYear();

        $penjualan = $this->penjualanAntara($awal, $akhir)
            ->get(['total', (new Penjualan)->getCreatedAtColumn()])
            ->groupBy(fn ($r) => (int) $r->tanggal->copy()->timezone(self::TZ)->format('n'));

        $pengeluaran = $this->pengeluaranAntara($awal, $akhir)
            ->selectRaw('MONTH(tanggal) as bln, SUM(jumlah) as total')
            ->groupBy('bln')
            ->pluck('total', 'bln');

        $berjalan = $this->bulanBerjalan($tahun, $sekarang);
        $hasil = [];

        for ($b = 1; $b <= 12; $b++) {
            $grup = $penjualan->get($b);
            $p = $grup ? (float) $grup->sum('total') : 0.0;
            $e = (float) ($pengeluaran[$b] ?? 0);

            $hasil[] = [
                'bulan'       => $b,
                'nama'        => Carbon::create($tahun, $b, 1, 0, 0, 0, self::TZ)->locale('id')->translatedFormat('F'),
                'ada'         => $b <= $berjalan,
                'transaksi'   => $grup ? $grup->count() : 0,
                'penjualan'   => $p,
                'pengeluaran' => $e,
                'laba'        => $p - $e,
                'margin'      => $p > 0 ? ($p - $e) / $p * 100 : null,
            ];
        }

        return $hasil;
    }

    private function totalBaris(array $baris): array
    {
        $p = array_sum(array_column($baris, 'penjualan'));
        $e = array_sum(array_column($baris, 'pengeluaran'));

        return [
            'transaksi'   => array_sum(array_column($baris, 'transaksi')),
            'penjualan'   => $p,
            'pengeluaran' => $e,
            'laba'        => $p - $e,
            'margin'      => $p > 0 ? ($p - $e) / $p * 100 : null,
        ];
    }

    private function ringkasanBulan(int $tahun, int $bulan, ?int $sampaiHari = null): array
    {
        $awal  = Carbon::create($tahun, $bulan, 1, 0, 0, 0, self::TZ);
        $akhir = $sampaiHari
            ? $awal->copy()->addDays($sampaiHari - 1)->endOfDay()
            : $awal->copy()->endOfMonth();

        $q = $this->penjualanAntara($awal, $akhir);

        $penjualan   = (float) (clone $q)->sum('total');
        $transaksi   = (clone $q)->count();
        $pengeluaran = (float) $this->pengeluaranAntara($awal, $akhir)->sum('jumlah');

        return [
            'penjualan'   => $penjualan,
            'transaksi'   => $transaksi,
            'pengeluaran' => $pengeluaran,
            'laba'        => $penjualan - $pengeluaran,
            'margin'      => $penjualan > 0 ? ($penjualan - $pengeluaran) / $penjualan * 100 : null,
            'rata'        => $transaksi > 0 ? $penjualan / $transaksi : 0,
        ];
    }

    private function persen(float $sekarang, float $lalu): ?float
    {
        if ($lalu == 0.0) {
            return null;
        }

        return ($sekarang - $lalu) / abs($lalu) * 100;
    }

    private function menuTerjual(Carbon $a, Carbon $b)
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
            ->get();
    }

    // ===================== EKSPOR CSV =====================

    private function csvPersen(?float $nilai): string
    {
        return $nilai === null ? '' : number_format($nilai, 1, ',', '');
    }

    // CSV memakai pemisah titik koma dan BOM UTF-8 supaya langsung rapi di Excel (pengaturan Indonesia)
    private function unduh(string $nama, array $header, array $baris)
    {
        return response()->streamDownload(function () use ($header, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header, ';', '"', '');
            foreach ($baris as $b) {
                fputcsv($out, $b, ';', '"', '');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
