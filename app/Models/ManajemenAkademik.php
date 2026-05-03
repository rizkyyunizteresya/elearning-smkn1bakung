<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\LogObserver; 

class ManajemenAkademik extends Model
{
 // ✅ TAMBAH METHOD INI
 protected static function booted(): void
 {
     static::observe(LogObserver::class);
 }
 

    protected $table = 'manajemen_akademik';
    protected $primaryKey = 'id_manajemen';

    protected $fillable = [
        'id_pendidik',
        'id_mapel',
        'id_kelas',
        'jadwal',
        'tahun_ajaran',
        'semester'
    ];

    // RELASI
    public function pendidik()
    {
        return $this->belongsTo(DataPendidik::class, 'id_pendidik', 'id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}