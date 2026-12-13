<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluarans';
    protected $primaryKey = 'id_pengeluaran';

    // Kolom 'tanggal' diisi dari form (tanggal kejadian), jadi timestamps otomatis dimatikan
    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'kategori',
        'keterangan',
        'jumlah',
        'id_user',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah'  => 'float',
    ];

    public const KATEGORI = [
        'bahan_baku'  => 'Bahan Baku',
        'operasional' => 'Operasional',
        'gaji'        => 'Gaji',
        'lainnya'     => 'Lainnya',
    ];
}
