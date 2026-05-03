<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\LogObserver; 



class MataPelajaran extends Model
{

     // ✅ TAMBAH METHOD INI
     protected static function booted(): void
     {
         static::observe(LogObserver::class);
     }

     

    protected $table = 'mata_pelajaran';

    protected $primaryKey = 'id_mapel'; // WAJIB

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'deskripsi'
    ];
}
