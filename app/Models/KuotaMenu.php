<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuotaMenu extends Model
{
    protected $table = 'kuota_menus';
    protected $primaryKey = 'id_kuota';

    protected $fillable = ['id_menu', 'kuota_harian'];
}
