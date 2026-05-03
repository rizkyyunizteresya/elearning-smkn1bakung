<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Observers\LogObserver; 


class DataPendidik extends Model
{
    use HasFactory;

     // ✅ TAMBAH METHOD INI
     protected static function booted(): void
     {
         static::observe(LogObserver::class);
     }


    protected $table = 'data_pendidiks';

    protected $fillable = [
        'user_id', // 🔥 TAMBAHAN WAJIB
        'nip',
        'nama_guru',
        'jenis_kelamin',
        'email', 
        'no_telp',
        'foto'
    ];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}