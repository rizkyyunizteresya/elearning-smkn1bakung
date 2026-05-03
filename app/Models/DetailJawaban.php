<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailJawaban extends Model
{
    protected $table = 'detail_jawaban';

    protected $fillable = [
        'id_jawaban',
        'id_soal',
        'id_pilihan',
        'jawaban_siswa',
        'is_benar'
    ];

    public function jawaban()
    {
        return $this->belongsTo(JawabanSiswa::class, 'id_jawaban');
    }


    public function soal()
{
    return $this->belongsTo(Soal::class, 'id_soal');
}


public function pilihan()
{
    return $this->belongsTo(PilihanJawaban::class, 'id_pilihan');
}

}
