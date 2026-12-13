<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';
    protected $primaryKey = 'id_pengaturan';

    protected $fillable = ['kunci', 'nilai'];

    protected static ?array $cache = null;

    public static function semua(): array
    {
        if (static::$cache === null) {
            static::$cache = static::query()->pluck('nilai', 'kunci')->all();
        }

        return static::$cache;
    }

    public static function ambil(string $kunci, $default = null)
    {
        $semua = static::semua();

        return (array_key_exists($kunci, $semua) && $semua[$kunci] !== null) ? $semua[$kunci] : $default;
    }

    public static function simpan(array $nilai): void
    {
        foreach ($nilai as $kunci => $isi) {
            static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $isi]);
        }

        static::$cache = null;
    }
}
