<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\ZonaOngkir;
use App\Services\AuditLogger;
use App\Services\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PengaturanController extends Controller
{
    private const FORMAT_JAM = '/^([01]\d|2[0-3]):[0-5]\d$/';

    public function index()
    {
        return view('pengaturan.index', [
            'status' => Toko::status(),
            'jadwal' => Toko::jadwal(),
            'zonas' => ZonaOngkir::orderBy('nama')->get(),
            'tutupManual' => Pengaturan::ambil('toko_tutup_manual', '0') === '1',
            'pesanTutup' => Pengaturan::ambil('toko_pesan_tutup', ''),
            'minimumOrder' => (float) Pengaturan::ambil('minimum_order', 0),
            'gratisMinimal' => (float) Pengaturan::ambil('gratis_ongkir_minimal', 0),
            'ongkirDefault' => (float) Pengaturan::ambil('ongkir_default', 0),
        ]);
    }

    public function simpan(Request $request)
    {
        $hari = array_keys(Toko::HARI);

        $validator = Validator::make($request->all(), [
            'pesan_tutup' => ['nullable', 'string', 'max:255'],
            'minimum_order' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'gratis_ongkir_minimal' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'ongkir_default' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'zona' => ['nullable', 'array'],
            'zona.*.nama' => ['nullable', 'string', 'max:100'],
            'zona.*.tarif' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'zona_baru' => ['nullable', 'array'],
            'zona_baru.*.nama' => ['nullable', 'string', 'max:100'],
            'zona_baru.*.tarif' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
        ], [
            'minimum_order.numeric' => 'Minimum order harus berupa angka.',
            'gratis_ongkir_minimal.numeric' => 'Batas gratis ongkir harus berupa angka.',
            'ongkir_default.numeric' => 'Ongkir standar harus berupa angka.',
            'zona.*.tarif.numeric' => 'Tarif zona harus berupa angka.',
            'zona_baru.*.tarif.numeric' => 'Tarif zona baru harus berupa angka.',
        ]);

        $validator->after(function ($v) use ($request, $hari) {
            // Jam buka dan tutup untuk hari yang tidak libur
            foreach ($hari as $h) {
                if ($request->input("jam.$h.libur") === '1') {
                    continue;
                }

                $buka = (string) $request->input("jam.$h.buka");
                $tutup = (string) $request->input("jam.$h.tutup");

                if (! preg_match(self::FORMAT_JAM, $buka) || ! preg_match(self::FORMAT_JAM, $tutup)) {
                    $v->errors()->add("jam.$h", Toko::HARI[$h].': isi jam buka dan jam tutup (format 24 jam).');
                } elseif ($tutup <= $buka) {
                    $v->errors()->add("jam.$h", Toko::HARI[$h].': jam tutup harus setelah jam buka.');
                }
            }

            // Zona yang sudah ada: nama wajib diisi kecuali ditandai untuk dihapus
            foreach ((array) $request->input('zona', []) as $id => $z) {
                if (empty($z['hapus']) && trim((string) ($z['nama'] ?? '')) === '') {
                    $v->errors()->add("zona.$id.nama", 'Nama zona tidak boleh kosong. Centang "Hapus" kalau zona ini tidak dipakai.');
                }
                if (empty($z['hapus']) && ($z['tarif'] ?? '') === '') {
                    $v->errors()->add("zona.$id.tarif", 'Tarif zona "'.($z['nama'] ?? '').'" wajib diisi.');
                }
            }

            // Zona baru: kalau nama diisi, tarif wajib diisi
            foreach ((array) $request->input('zona_baru', []) as $z) {
                if (trim((string) ($z['nama'] ?? '')) !== '' && ($z['tarif'] ?? '') === '') {
                    $v->errors()->add('zona_baru', 'Tarif zona baru "'.$z['nama'].'" wajib diisi.');
                }
            }
        });

        $validator->validate();

        $dinonaktifkan = [];

        DB::transaction(function () use ($request, $hari, &$dinonaktifkan) {
            $nilai = [
                'toko_tutup_manual' => $request->input('toko_tutup_manual') === '1' ? '1' : '0',
                'toko_pesan_tutup' => trim((string) $request->input('pesan_tutup', '')),
                'minimum_order' => (float) $request->input('minimum_order', 0),
                'gratis_ongkir_minimal' => (float) $request->input('gratis_ongkir_minimal', 0),
                'ongkir_default' => (float) $request->input('ongkir_default', 0),
            ];

            foreach ($hari as $h) {
                $libur = $request->input("jam.$h.libur") === '1';
                $nilai["jam_{$h}_libur"] = $libur ? '1' : '0';

                // Jam hanya disimpan kalau formatnya benar (hari libur boleh dikosongkan)
                foreach (['buka', 'tutup'] as $jenis) {
                    $jam = (string) $request->input("jam.$h.$jenis");
                    if (preg_match(self::FORMAT_JAM, $jam)) {
                        $nilai["jam_{$h}_{$jenis}"] = $jam;
                    }
                }
            }

            Pengaturan::simpan($nilai);

            // Zona yang sudah ada
            foreach ((array) $request->input('zona', []) as $id => $z) {
                $zona = ZonaOngkir::find($id);
                if (! $zona) {
                    continue;
                }

                if (! empty($z['hapus'])) {
                    // Zona yang pernah dipakai pesanan hanya dinonaktifkan supaya riwayat tetap utuh
                    if (Pesanan::where('id_zona', $zona->id_zona)->exists()) {
                        $zona->update(['aktif' => false]);
                        $dinonaktifkan[] = $zona->nama;
                    } else {
                        $zona->delete();
                    }

                    continue;
                }

                $zona->update([
                    'nama' => trim((string) $z['nama']),
                    'tarif' => (float) $z['tarif'],
                    'aktif' => ($z['aktif'] ?? '0') === '1',
                ]);
            }

            // Zona baru
            foreach ((array) $request->input('zona_baru', []) as $z) {
                $nama = trim((string) ($z['nama'] ?? ''));
                if ($nama === '') {
                    continue;
                }

                ZonaOngkir::create([
                    'nama' => $nama,
                    'tarif' => (float) $z['tarif'],
                    'aktif' => true,
                ]);
            }
        });

        $pesan = 'Pengaturan disimpan.';
        if ($dinonaktifkan) {
            $pesan .= ' Zona '.implode(', ', $dinonaktifkan)
                .' sudah pernah dipakai pesanan, jadi hanya dinonaktifkan (tidak dihapus).';
        }

        AuditLogger::catat('pengaturan.diubah', 'pengaturan', null, null, 'Memperbarui pengaturan toko, jam buka, dan zona ongkir');

        return redirect()->route('pengaturan.index')->with('success', $pesan);
    }
}
