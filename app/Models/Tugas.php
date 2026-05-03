<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $primaryKey = 'id_tugas';

    protected $fillable = [
        'id_pendidik',
        'id_kelas',
        'id_mapel',
        'judul',
        'deskripsi',
        'jenis_soal',
        'jumlah_soal',
        'jumlah_pilihan',
        'nilai_per_soal',
        'tanggal_upload',
        'deadline',
        'status'
    ];

    public function soal()
    {
        return $this->hasMany(Soal::class, 'id_tugas');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }
    public function JawabanSiswa()
{
    return $this->hasMany(JawabanSiswa::class, 'id_tugas');
}
}