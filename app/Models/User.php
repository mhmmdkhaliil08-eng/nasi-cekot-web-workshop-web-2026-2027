<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password'     => 'hashed',
        'status_aktif' => 'boolean',
    ];

    public const ROLE = [
        'admin' => 'Admin',
        'sales' => 'Sales',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
