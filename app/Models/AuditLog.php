<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $primaryKey = 'id_audit_log';

    public const UPDATED_AT = null;

    protected $fillable = [
        'id_user',
        'nama_user',
        'role_user',
        'aksi',
        'entitas',
        'id_entitas',
        'kode_referensi',
        'keterangan',
        'data_tambahan',
        'ip_address',
    ];

    protected $casts = [
        'data_tambahan' => 'array',
        'created_at' => 'datetime',
    ];

    public const AKSI_LABEL = [
        'auth.login' => 'Login Panel',
        'auth.logout' => 'Logout Panel',
        'pesanan.dibuat_panel' => 'Catat Pesanan',
        'pesanan.status_diubah' => 'Ubah Status Pesanan',
        'pembayaran.dicatat' => 'Catat Pembayaran',
        'pembayaran.dihapus' => 'Hapus Pembayaran',
        'menu.dibuat' => 'Tambah Menu',
        'menu.diubah' => 'Ubah Menu',
        'menu.dihapus' => 'Hapus Menu',
        'menu.toggle' => 'Ubah Tampil Menu',
        'kuota.diubah' => 'Ubah Kuota Harian',
        'pengaturan.diubah' => 'Ubah Pengaturan Toko',
        'nota_pengaturan.diubah' => 'Ubah Pengaturan Nota',
        'user.dibuat' => 'Tambah Pengguna',
        'user.diubah' => 'Ubah Pengguna',
        'user.toggle' => 'Ubah Status Pengguna',
        'user.dihapus' => 'Hapus Pengguna',
    ];

    public const ENTITAS_LABEL = [
        'pesanan' => 'Pesanan',
        'pembayaran' => 'Pembayaran',
        'menu' => 'Menu',
        'kuota' => 'Kuota',
        'pengaturan' => 'Pengaturan',
        'user' => 'Pengguna',
        'auth' => 'Autentikasi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
