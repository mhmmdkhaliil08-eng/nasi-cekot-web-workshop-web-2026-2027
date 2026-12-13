<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahans';
    protected $primaryKey = 'id_bahan';

    protected $fillable = ['nama', 'satuan', 'harga_satuan'];

    protected $casts = [
        'harga_satuan' => 'float',
    ];

    // Resep yang memakai bahan ini
    public function resep()
    {
        return $this->hasMany(ResepMenu::class, 'id_bahan', 'id_bahan');
    }
}
