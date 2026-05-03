<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa; // ✅ WAJIB IMPORT
use App\Observers\LogObserver; 

class Kelas extends Model
{
     // ✅ TAMBAH METHOD INI
     protected static function booted(): void
     {
         static::observe(LogObserver::class);
     }


     
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'jurusan',
        'tingkat',
        'file_siswa'
    ];

    // ✅ INI YANG PENTING BANGET
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas');
    }
}