<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PilihanJawaban extends Model
{
    protected $table = 'pilihan_jawaban';

    protected $fillable = [
        'id_soal',
        'jawaban',
        'is_benar'
    ];

    public function soal()
    {
        return $this->belongsTo(Soal::class, 'id_soal');
    }
}