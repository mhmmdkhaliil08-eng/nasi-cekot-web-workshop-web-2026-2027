<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZonaOngkir extends Model
{
    protected $table = 'zona_ongkirs';
    protected $primaryKey = 'id_zona';

    protected $fillable = ['nama', 'tarif', 'aktif'];

    protected $casts = [
        'tarif' => 'float',
        'aktif' => 'boolean',
    ];
}
