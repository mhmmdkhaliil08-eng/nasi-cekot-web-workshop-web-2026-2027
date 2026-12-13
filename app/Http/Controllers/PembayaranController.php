<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\AuditLogger;
use App\Support\PenggunaAktif;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Catat pembayaran (DP atau pelunasan) untuk satu pesanan
    public function store(Request $request, Pesanan $pesanan)
    {
        if (in_array($pesanan->status, ['selesai', 'dibatalkan'], true)) {
            return back()->with('error',
                'Pesanan yang sudah '.strtolower(Pesanan::STATUS[$pesanan->status]).' tidak bisa menerima pembayaran lagi.');
        }

        $data = $request->validate([
            'jumlah' => ['required', 'numeric', 'min:1', 'max:99999999'],
            'metode' => ['required', 'in:cash,transfer,qris'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal Rp 1.',
            'metode.required' => 'Pilih metode pembayaran.',
        ]);

        $sisa = $pesanan->sisa_bayar;

        if ($sisa <= 0) {
            return back()->with('error', 'Pesanan ini sudah lunas.');
        }

        if ((float) $data['jumlah'] > $sisa + 0.001) {
            return back()->withInput()->withErrors([
                'jumlah' => 'Jumlah melebihi sisa tagihan (Rp '.number_format($sisa, 0, ',', '.').').',
            ]);
        }

        $pembayaran = Pembayaran::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'jumlah' => $data['jumlah'],
            'metode' => $data['metode'],
            'catatan' => $data['catatan'] ?? null,
            'id_user' => PenggunaAktif::id(),
        ]);

        AuditLogger::catat(
            'pembayaran.dicatat',
            'pesanan',
            $pesanan->id_pesanan,
            $pesanan->kode_pesanan,
            'Mencatat pembayaran Rp '.number_format((float) $data['jumlah'], 0, ',', '.')
                .' ('.strtoupper($data['metode']).") untuk pesanan {$pesanan->kode_pesanan}",
            ['id_pembayaran' => $pembayaran->id_pembayaran, 'jumlah' => (float) $data['jumlah'], 'metode' => $data['metode']]
        );

        return back()->with('success', 'Pembayaran Rp '.number_format($data['jumlah'], 0, ',', '.').' dicatat.');
    }

    // Hapus catatan pembayaran yang salah input (hanya selama pesanan belum selesai/dibatalkan)
    public function destroy(Pembayaran $pembayaran)
    {
        $pesanan = $pembayaran->pesanan;

        if ($pesanan && in_array($pesanan->status, ['selesai', 'dibatalkan'], true)) {
            return back()->with('error', 'Pembayaran pada pesanan yang sudah selesai atau dibatalkan tidak bisa dihapus.');
        }

        $jumlah = (float) $pembayaran->jumlah;
        $metode = $pembayaran->metode;
        $pembayaran->delete();

        AuditLogger::catat(
            'pembayaran.dihapus',
            'pesanan',
            $pesanan?->id_pesanan,
            $pesanan?->kode_pesanan,
            'Menghapus catatan pembayaran Rp '.number_format($jumlah, 0, ',', '.')
                .($pesanan ? " pada pesanan {$pesanan->kode_pesanan}" : ''),
            ['jumlah' => $jumlah, 'metode' => $metode]
        );

        return back()->with('success', 'Catatan pembayaran dihapus.');
    }
}
