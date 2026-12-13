<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'metode' => ['nullable', 'in:cash,transfer,qris'],
        ]);

        // Default: dari awal bulan ini sampai hari ini
        $dari   = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->toDateString();
        $metode = $request->input('metode');

        $kolomTanggal = (new Penjualan)->getCreatedAtColumn();

        // Semua transaksi dalam rentang tanggal
        $dalamRentang = Penjualan::query()
            ->whereDate($kolomTanggal, '>=', $dari)
            ->whereDate($kolomTanggal, '<=', $sampai);

        // Rincian per metode bayar (tidak terpengaruh filter metode)
        $perMetode = (clone $dalamRentang)
            ->selectRaw('metode_bayar, COUNT(*) as jumlah, SUM(total) as total')
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        // Data tabel + ringkasan (ikut filter metode)
        $disaring = (clone $dalamRentang)
            ->when($metode, fn ($query) => $query->where('metode_bayar', $metode));

        $totalPenjualan  = (clone $disaring)->sum('total');
        $jumlahTransaksi = (clone $disaring)->count();
        $rataRata        = $jumlahTransaksi > 0 ? $totalPenjualan / $jumlahTransaksi : 0;

        $penjualans = $disaring
            ->with(['pesanan', 'user'])
            ->orderByDesc($kolomTanggal)
            ->orderByDesc('id_penjualan')
            ->paginate(15)
            ->withQueryString();

        return view('penjualans.index', compact(
            'penjualans', 'perMetode', 'dari', 'sampai', 'metode',
            'totalPenjualan', 'jumlahTransaksi', 'rataRata'
        ));
    }
}
