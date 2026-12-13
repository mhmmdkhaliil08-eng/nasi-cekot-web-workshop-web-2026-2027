<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepMenu extends Model
{
    protected $table = 'resep_menus';
    protected $primaryKey = 'id_resep';

    protected $fillable = ['id_menu', 'id_bahan', 'jumlah'];

    protected $casts = [
        'jumlah' => 'float',
    ];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}
