<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\HppMenu;
use App\Models\ResepMenu;

class Hpp
{
    // Batas margin: di bawah ini dianggap "tipis" (persen dari harga jual)
    public const MARGIN_SEHAT = 25;

    /**
     * HPP per porsi untuk menu yang sudah punya resep atau biaya lain.
     * Hasil: [id_menu => ['hpp', 'bahan', 'lain', 'porsi', 'banyak_bahan']]
     * Menu yang belum diisi tidak ada di hasil. $idMenu = null berarti semua menu.
     *
     * HPP per porsi = (total biaya bahan satu kali masak / jumlah porsi yang dihasilkan) + biaya lain per porsi
     */
    public static function peta(?array $idMenu = null): array
    {
        if ($idMenu !== null && $idMenu === []) {
            return [];
        }

        $tR = (new ResepMenu)->getTable();
        $tB = (new Bahan)->getTable();

        $resep = ResepMenu::query()
            ->join($tB, "$tB.id_bahan", '=', "$tR.id_bahan")
            ->when($idMenu, fn ($q) => $q->whereIn("$tR.id_menu", $idMenu))
            ->selectRaw("$tR.id_menu as id_menu, SUM($tR.jumlah * $tB.harga_satuan) as biaya, COUNT(*) as banyak")
            ->groupBy("$tR.id_menu")
            ->get()
            ->keyBy('id_menu');

        $atur = HppMenu::query()
            ->when($idMenu, fn ($q) => $q->whereIn('id_menu', $idMenu))
            ->get()
            ->keyBy('id_menu');

        $hasil = [];

        foreach ($resep->keys()->merge($atur->keys())->unique() as $id) {
            $r = $resep->get($id);
            $a = $atur->get($id);

            $biayaBatch = (float) ($r->biaya ?? 0);
            $banyak     = (int) ($r->banyak ?? 0);
            $porsi      = max(1, (int) ($a->hasil_porsi ?? 1));
            $lain       = (float) ($a->biaya_lain ?? 0);

            // Tanpa bahan dan tanpa biaya lain berarti belum diisi
            if ($banyak === 0 && $lain <= 0) {
                continue;
            }

            $perPorsi = $biayaBatch / $porsi;

            $hasil[(int) $id] = [
                'hpp'          => $perPorsi + $lain,
                'bahan'        => $perPorsi,
                'lain'         => $lain,
                'porsi'        => $porsi,
                'banyak_bahan' => $banyak,
            ];
        }

        return $hasil;
    }

    // Status margin: belum, rugi, tipis, sehat
    public static function status(?float $hpp, float $hargaJual): string
    {
        if ($hpp === null) {
            return 'belum';
        }

        $laba = $hargaJual - $hpp;

        if ($laba < 0) {
            return 'rugi';
        }

        $margin = $hargaJual > 0 ? $laba / $hargaJual * 100 : 0;

        return $margin < self::MARGIN_SEHAT ? 'tipis' : 'sehat';
    }
}
