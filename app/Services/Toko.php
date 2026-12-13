<?php

namespace App\Services;

use App\Models\Pengaturan;
use App\Models\ZonaOngkir;
use Carbon\Carbon;

class Toko
{
    private const TZ = 'Asia/Jakarta';

    // Nomor hari mengikuti ISO: 1 = Senin ... 7 = Minggu
    public const HARI = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    // Jadwal buka per hari: ['libur' => bool, 'buka' => 'HH:MM', 'tutup' => 'HH:MM']
    public static function jadwal(): array
    {
        $hasil = [];

        foreach (array_keys(self::HARI) as $h) {
            $hasil[$h] = [
                'libur' => Pengaturan::ambil("jam_{$h}_libur", '0') === '1',
                'buka'  => Pengaturan::ambil("jam_{$h}_buka", '07:00'),
                'tutup' => Pengaturan::ambil("jam_{$h}_tutup", '21:00'),
            ];
        }

        return $hasil;
    }

    // Status toko saat ini (WIB): ['buka' => bool, 'info' => teks singkat, 'pesan' => teks untuk pelanggan]
    public static function status(?Carbon $sekarang = null): array
    {
        $now = $sekarang ?? now(self::TZ);

        if (Pengaturan::ambil('toko_tutup_manual', '0') === '1') {
            $pesan = trim((string) Pengaturan::ambil('toko_pesan_tutup', ''));

            return [
                'buka'  => false,
                'info'  => 'Tutup sementara',
                'pesan' => $pesan !== '' ? $pesan : 'Toko sedang tutup sementara. Silakan pesan lagi nanti.',
            ];
        }

        $j = self::jadwal()[$now->dayOfWeekIso];

        if ($j['libur']) {
            return ['buka' => false, 'info' => 'Libur hari ini', 'pesan' => 'Hari ini toko libur. Silakan pesan lagi besok.'];
        }

        $jam = $now->format('H:i');

        if ($jam < $j['buka']) {
            return [
                'buka'  => false,
                'info'  => 'Tutup, buka ' . $j['buka'],
                'pesan' => 'Toko belum buka. Jam buka hari ini pukul ' . $j['buka'] . ' sampai ' . $j['tutup'] . '.',
            ];
        }

        if ($jam >= $j['tutup']) {
            return [
                'buka'  => false,
                'info'  => 'Sudah tutup',
                'pesan' => 'Toko sudah tutup. Jam buka hari ini pukul ' . $j['buka'] . ' sampai ' . $j['tutup'] . '.',
            ];
        }

        return ['buka' => true, 'info' => 'Buka, tutup ' . $j['tutup'], 'pesan' => ''];
    }

    public static function minimumOrder(): float
    {
        return (float) Pengaturan::ambil('minimum_order', 0);
    }

    // Hitung ongkir: ['ongkir' => float, 'id_zona' => ?int]
    public static function ongkir(string $jenis, $idZona, float $subtotal): array
    {
        if ($jenis === 'ambil') {
            return ['ongkir' => 0.0, 'id_zona' => null];
        }

        $tarif = null;
        $zonaDipakai = null;

        if ($idZona) {
            $zona = ZonaOngkir::where('aktif', 1)->find($idZona);

            if ($zona) {
                $tarif = (float) $zona->tarif;
                $zonaDipakai = (int) $zona->id_zona;
            }
        }

        if ($tarif === null) {
            $tarif = (float) Pengaturan::ambil('ongkir_default', 0);
        }

        // Gratis ongkir kalau belanja mencapai batas
        $gratisMinimal = (float) Pengaturan::ambil('gratis_ongkir_minimal', 0);
        if ($gratisMinimal > 0 && $subtotal >= $gratisMinimal) {
            $tarif = 0.0;
        }

        return ['ongkir' => $tarif, 'id_zona' => $zonaDipakai];
    }
}
