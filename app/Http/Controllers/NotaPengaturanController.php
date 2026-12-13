<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class NotaPengaturanController extends Controller
{
    public function index()
    {
        return view('cetak.pengaturan', [
            'nilai' => [
                'usaha_nama' => Pengaturan::ambil('usaha_nama', 'Nasi Cekot'),
                'usaha_alamat' => Pengaturan::ambil('usaha_alamat', ''),
                'usaha_telepon' => Pengaturan::ambil('usaha_telepon', ''),
                'nota_catatan_kaki' => Pengaturan::ambil('nota_catatan_kaki', 'Terima kasih sudah memesan!'),
                'nota_lebar' => Pengaturan::ambil('nota_lebar', '80'),
                'dapur_lebar' => Pengaturan::ambil('dapur_lebar', '80'),
            ],
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'usaha_nama' => ['nullable', 'string', 'max:100'],
            'usaha_alamat' => ['nullable', 'string', 'max:255'],
            'usaha_telepon' => ['nullable', 'string', 'max:30'],
            'nota_catatan_kaki' => ['nullable', 'string', 'max:255'],
            'nota_lebar' => ['required', 'in:58,80,a5'],
            'dapur_lebar' => ['required', 'in:58,80,a5'],
        ], [
            'nota_lebar.required' => 'Pilih ukuran kertas nota.',
            'dapur_lebar.required' => 'Pilih ukuran kertas struk dapur.',
        ]);

        Pengaturan::simpan([
            'usaha_nama' => trim((string) ($data['usaha_nama'] ?? '')),
            'usaha_alamat' => trim((string) ($data['usaha_alamat'] ?? '')),
            'usaha_telepon' => trim((string) ($data['usaha_telepon'] ?? '')),
            'nota_catatan_kaki' => trim((string) ($data['nota_catatan_kaki'] ?? '')),
            'nota_lebar' => $data['nota_lebar'],
            'dapur_lebar' => $data['dapur_lebar'],
        ]);

        AuditLogger::catat('nota_pengaturan.diubah', 'pengaturan', null, null, 'Memperbarui informasi usaha dan ukuran kertas nota');

        return redirect()->route('nota.pengaturan')->with('success', 'Info nota disimpan.');
    }
}
