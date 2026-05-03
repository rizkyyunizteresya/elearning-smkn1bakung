<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\LogObserver; 


class Siswa extends Model
{

     // ✅ TAMBAH METHOD INI
     protected static function booted(): void
     {
         static::observe(LogObserver::class);
     }
    
    protected $table = 'siswa';

    protected $fillable = [
        'user_id', // 🔥 TAMBAHAN WAJIB
        'id_kelas',
        'nis',
        'nisn',
        'nama',
        'jenis_kelamin',
        'foto'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
}

