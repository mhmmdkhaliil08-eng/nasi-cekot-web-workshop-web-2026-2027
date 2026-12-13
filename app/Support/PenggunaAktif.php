<?php

namespace App\Support;

use App\Models\User;

class PenggunaAktif
{
    // Id user yang sedang login. Selama halaman login belum dibuat, dipakai user pertama di tabel users.
    // Setelah login dibuat, auth()->id() otomatis dipakai duluan.
    public static function id()
    {
        $id = auth()->id();

        if ($id !== null) {
            return $id;
        }

        $kunci = (new User)->getKeyName();

        return User::query()->orderBy($kunci)->value($kunci);
    }
}
