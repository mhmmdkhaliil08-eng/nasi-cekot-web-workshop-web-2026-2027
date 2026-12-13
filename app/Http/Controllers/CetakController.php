<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class CetakController extends Controller
{
    private const LEBAR = ['58', '80', 'a5'];

    // Nota untuk pelanggan
    public function nota(Request $request, Pesanan $pesanan)
    {
        $pesanan->load(['details.menu', 'pembayarans', 'zona']);

        return view('cetak.nota', [
            'pesanan'       => $pesanan,
            'lebar'         => $this->lebar($request, 'nota_lebar'),
            'cetakOtomatis' => $request->boolean('cetak'),
            'usaha'         => $this->usaha(),
        ]);
    }

    // Struk untuk dapur (tanpa harga, tulisan besar)
    public function dapur(Request $request, Pesanan $pesanan)
    {
        $pesanan->load(['details.menu', 'zona']);

        return view('cetak.dapur', [
            'pesanan'       => $pesanan,
            'lebar'         => $this->lebar($request, 'dapur_lebar'),
            'cetakOtomatis' => $request->boolean('cetak'),
            'usaha'         => $this->usaha(),
        ]);
    }

    // Lebar kertas: dari ?lebar= kalau ada, kalau tidak dari pengaturan, bawaan 80 mm
    private function lebar(Request $request, string $kunci): string
    {
        $dipilih = (string) $request->query('lebar');

        if (in_array($dipilih, self::LEBAR, true)) {
            return $dipilih;
        }

        $simpan = (string) Pengaturan::ambil($kunci, '80');

        return in_array($simpan, self::LEBAR, true) ? $simpan : '80';
    }

    private function usaha(): array
    {
        $ambil = fn (string $kunci, string $bawaan = '') => trim((string) Pengaturan::ambil($kunci, $bawaan));

        return [
            'nama'    => $ambil('usaha_nama') !== '' ? $ambil('usaha_nama') : 'Nasi Cekot',
            'alamat'  => $ambil('usaha_alamat'),
            'telepon' => $ambil('usaha_telepon'),
            'kaki'    => $ambil('nota_catatan_kaki', 'Terima kasih sudah memesan!'),
        ];
    }
}
