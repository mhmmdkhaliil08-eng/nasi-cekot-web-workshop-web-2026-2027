<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';
    protected $primaryKey = 'id_penjualan';

    // Kalau migration-mu memakai $table->timestamps() biasa, ganti menjadi:
    // const CREATED_AT = 'created_at'; const UPDATED_AT = 'updated_at';
    const CREATED_AT = 'tanggal_transaksi';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_pesanan',
        'total',
        'metode_bayar',
        'id_user',
    ];

    protected $casts = [
        'total' => 'float',
    ];

    public const METODE = [
        'cash'     => 'Tunai',
        'transfer' => 'Transfer',
        'qris'     => 'QRIS',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    // Kunci pemilik otomatis mengikuti primary key model User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function getTanggalAttribute()
    {
        return $this->getAttribute($this->getCreatedAtColumn());
    }
}
