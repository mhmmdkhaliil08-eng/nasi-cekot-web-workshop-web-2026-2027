<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Dipanggil JavaScript di sidebar setiap beberapa detik
    public function pesananBaru(Request $request)
    {
        $maksId   = (int) Pesanan::max('id_pesanan');
        $menunggu = Pesanan::where('status', 'menunggu_konfirmasi')->count();
        $setelah  = $request->query('setelah');

        $baru = [];

        // Tanpa parameter 'setelah' (pemeriksaan pertama), hanya posisi terakhir yang dikirim
        if ($setelah !== null && $setelah !== '' && is_numeric($setelah)) {
            $baru = Pesanan::query()
                ->where('id_pesanan', '>', (int) $setelah)
                ->where('status', 'menunggu_konfirmasi')
                ->orderBy('id_pesanan')
                ->limit(10)
                ->get()
                ->map(fn ($p) => [
                    'id'    => $p->id_pesanan,
                    'kode'  => $p->kode_pesanan,
                    'nama'  => $p->nama_pelanggan,
                    'total' => 'Rp ' . number_format($p->total_harga, 0, ',', '.'),
                    'url'   => route('pesanans.show', $p),
                ])
                ->values();
        }

        return response()->json([
            'maks_id'  => $maksId,
            'menunggu' => $menunggu,
            'baru'     => $baru,
        ]);
    }
}
