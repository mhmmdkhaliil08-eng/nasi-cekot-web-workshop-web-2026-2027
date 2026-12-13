<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HppMenu extends Model
{
    protected $table = 'hpp_menus';
    protected $primaryKey = 'id_hpp';

    protected $fillable = ['id_menu', 'hasil_porsi', 'biaya_lain'];

    protected $casts = [
        'hasil_porsi' => 'integer',
        'biaya_lain'  => 'float',
    ];
}
