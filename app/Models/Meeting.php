<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $table = 'meetings';
    
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    protected $fillable = [
        'id_pendidik',
        'id_kelas',
        'id_mapel',
        'judul',
        'deskripsi',
        'start_time',
        'end_time',
        'room_name',
        'status',
    ];

    // 🔵 RELASI GURU (DataPendidik)
    public function pendidik()
    {
        return $this->belongsTo(DataPendidik::class, 'id_pendidik');
    }

    // 🔵 RELASI KELAS
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    // 🔵 RELASI MAPEL
    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }
}