<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\KuotaMenu;
use App\Models\Pesanan;
use Carbon\Carbon;

class Kuota
{
    private const TZ = 'Asia/Jakarta';

    // Porsi terjual hari ini per menu: [id_menu => jumlah]. Pesanan dibatalkan tidak dihitung,
    // jadi kuota otomatis kembali kalau pesanan dibatalkan. Kuota juga otomatis "penuh lagi" tiap hari baru.
    public static function terjual(?Carbon $sekarang = null): array
    {
        $now = $sekarang ?? now(self::TZ);
        $tz  = config('app.timezone');

        $awal  = $now->copy()->startOfDay()->setTimezone($tz);
        $akhir = $now->copy()->endOfDay()->setTimezone($tz);

        $tP = (new Pesanan)->getTable();
        $tD = (new DetailPesanan)->getTable();
        $kolomTanggal = (new Pesanan)->getCreatedAtColumn();

        return DetailPesanan::query()
            ->join($tP, "$tP.id_pesanan", '=', "$tD.id_pesanan")
            ->where("$tP.status", '!=', 'dibatalkan')
            ->whereBetween("$tP.$kolomTanggal", [$awal, $akhir])
            ->selectRaw("$tD.id_menu as id_menu, SUM($tD.qty) as qty")
            ->groupBy("$tD.id_menu")
            ->pluck('qty', 'id_menu')
            ->map(fn ($q) => (int) $q)
            ->all();
    }

    // Peta kuota menu yang dibatasi: [id_menu => ['kuota', 'terjual', 'sisa', 'habis']]
    // Menu tanpa batas tidak ada di peta ini.
    public static function peta(): array
    {
        $kuota = KuotaMenu::query()->whereNotNull('kuota_harian')->pluck('kuota_harian', 'id_menu');

        if ($kuota->isEmpty()) {
            return [];
        }

        $terjual = self::terjual();
        $hasil = [];

        foreach ($kuota as $idMenu => $batas) {
            $batas = (int) $batas;
            $t     = (int) ($terjual[$idMenu] ?? 0);

            $hasil[(int) $idMenu] = [
                'kuota'   => $batas,
                'terjual' => $t,
                'sisa'    => max(0, $batas - $t),
                'habis'   => $t >= $batas,
            ];
        }

        return $hasil;
    }

    // Periksa apakah pesanan masih muat dalam kuota. Dipanggil di dalam transaction.
    // $items = [id_menu => qty], $menus = koleksi menu (keyBy id_menu) untuk nama pada pesan error.
    public static function periksa(array $items, $menus): void
    {
        // Baris kuota dikunci supaya dua pesanan bersamaan tidak sama-sama lolos
        $batas = KuotaMenu::query()
            ->whereIn('id_menu', array_keys($items))
            ->whereNotNull('kuota_harian')
            ->lockForUpdate()
            ->get()
            ->keyBy('id_menu');

        if ($batas->isEmpty()) {
            return;
        }

        $terjual = self::terjual();
        $masalah = [];

        foreach ($batas as $idMenu => $k) {
            $sisa  = max(0, (int) $k->kuota_harian - (int) ($terjual[$idMenu] ?? 0));
            $minta = (int) ($items[$idMenu] ?? 0);

            if ($minta > $sisa) {
                $nama = $menus[$idMenu]->nama_menu ?? ('Menu #' . $idMenu);
                $masalah[] = $sisa > 0 ? "$nama (sisa $sisa porsi)" : "$nama (habis)";
            }
        }

        if ($masalah) {
            throw new \RuntimeException('Kuota hari ini tidak cukup untuk: ' . implode(', ', $masalah) . '.');
        }
    }
}
