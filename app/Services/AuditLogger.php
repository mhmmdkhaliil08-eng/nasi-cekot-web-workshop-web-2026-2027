<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Catat aktivitas pengguna di panel untuk audit log.
     *
     * @param  array<string, mixed>  $dataTambahan
     */
    public static function catat(
        string $aksi,
        string $entitas,
        ?int $idEntitas,
        ?string $kodeReferensi,
        string $keterangan,
        array $dataTambahan = [],
        ?User $actor = null
    ): void {
        try {
            $user = $actor ?? Auth::user();
            $req = app()->bound('request') ? request() : null;

            AuditLog::create([
                'id_user' => $user?->getKey(),
                'nama_user' => $user?->nama ?? 'Sistem',
                'role_user' => $user?->role ?? 'sistem',
                'aksi' => $aksi,
                'entitas' => $entitas,
                'id_entitas' => $idEntitas,
                'kode_referensi' => $kodeReferensi,
                'keterangan' => $keterangan,
                'data_tambahan' => $dataTambahan !== [] ? $dataTambahan : null,
                'ip_address' => $req?->ip(),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan transaksi utama hanya karena log gagal menulis
        }
    }
}
