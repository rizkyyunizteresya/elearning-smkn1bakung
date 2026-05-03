<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'username',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    // 🔐 pakai username untuk login
    public function username()
    {
        return 'username';
    }

    // 🔗 relasi ke siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id');
    }

    // 🔗 relasi ke guru
    public function guru()
{
    return $this->hasOne(\App\Models\DataPendidik::class, 'user_id', 'id');
}
   
}