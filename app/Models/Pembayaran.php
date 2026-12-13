<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $primaryKey = 'id_pembayaran';

    // Hanya ada kolom created_at (waktu pembayaran dicatat)
    const UPDATED_AT = null;

    protected $fillable = [
        'id_pesanan',
        'jumlah',
        'metode',
        'catatan',
        'id_user',
    ];

    protected $casts = [
        'jumlah' => 'float',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
