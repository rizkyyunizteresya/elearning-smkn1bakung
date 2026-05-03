<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';
    protected $primaryKey = 'id_jawaban';

    protected $fillable = [
        'id_siswa',
        'id_tugas',
        'nilai',
        'waktu_submit',
        'status'
        
    ];

    public function detail()
    {
        return $this->hasMany(DetailJawaban::class, 'id_jawaban');
    }
    public function tugas()
{
    return $this->belongsTo(\App\Models\Tugas::class, 'id_tugas');
}

public function siswa()
{
    return $this->belongsTo(\App\Models\Siswa::class, 'id_siswa');
}

}