<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $table = 'menus';

    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'kode_menu',
        'nama_menu',
        'deskripsi',
        'harga',
        'kategori',
        'gambar',
        'status_aktif',
    ];

    /**
     * URL publik foto menu (mendukung path langsung di public/ maupun storage/).
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->gambar)) {
            return null;
        }

        foreach ([$this->gambar, 'storage/'.ltrim($this->gambar, '/')] as $relPath) {
            $abs = public_path($relPath);
            if (is_file($abs)) {
                return asset($relPath).'?v='.filemtime($abs);
            }
        }

        return null;
    }
}
