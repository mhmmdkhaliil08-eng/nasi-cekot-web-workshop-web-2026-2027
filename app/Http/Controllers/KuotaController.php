<?php

namespace App\Http\Controllers;

use App\Models\KuotaMenu;
use App\Models\Menu;
use App\Services\AuditLogger;
use App\Services\Kuota;
use Illuminate\Http\Request;

class KuotaController extends Controller
{
    public function index()
    {
        $menus = Menu::where('status_aktif', 1)->orderBy('kategori')->orderBy('nama_menu')->get();
        $kuota = KuotaMenu::query()->pluck('kuota_harian', 'id_menu');
        $terjual = Kuota::terjual();

        $baris = $menus->map(function ($m) use ($kuota, $terjual) {
            $batas = $kuota->get($m->id_menu);
            $batas = $batas === null ? null : (int) $batas;
            $t = (int) ($terjual[$m->id_menu] ?? 0);

            return [
                'id' => $m->id_menu,
                'nama' => $m->nama_menu,
                'kategori' => $m->kategori ?: 'Lainnya',
                'kuota' => $batas,
                'terjual' => $t,
                'sisa' => $batas === null ? null : max(0, $batas - $t),
            ];
        });

        return view('kuota.index', [
            'baris' => $baris,
            'tanggal' => now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y'),
        ]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'kuota' => ['nullable', 'array'],
            'kuota.*' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'kuota.*.integer' => 'Kuota harus berupa angka bulat.',
            'kuota.*.min' => 'Kuota tidak boleh negatif.',
            'kuota.*.max' => 'Kuota maksimal 9999 porsi.',
        ]);

        $idMenu = array_map('intval', Menu::pluck('id_menu')->all());

        foreach ((array) $request->input('kuota', []) as $id => $nilai) {
            $id = (int) $id;

            if (! in_array($id, $idMenu, true)) {
                continue;
            }

            // Kosong = tanpa batas
            if ($nilai === null || $nilai === '') {
                KuotaMenu::where('id_menu', $id)->delete();

                continue;
            }

            KuotaMenu::updateOrCreate(['id_menu' => $id], ['kuota_harian' => (int) $nilai]);
        }

        AuditLogger::catat('kuota.diubah', 'kuota', null, null, 'Memperbarui pengaturan kuota harian menu');

        return redirect()->route('kuota.index')->with('success', 'Kuota harian disimpan.');
    }
}
