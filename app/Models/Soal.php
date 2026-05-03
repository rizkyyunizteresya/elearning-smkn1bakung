<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';
    protected $primaryKey = 'id_soal';

    protected $fillable = [
        'id_tugas',
        'urutan',
        'pertanyaan',
        'gambar',
        'tipe_soal'
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'id_tugas');
    }

    public function pilihanJawaban()
{
    return $this->hasMany(PilihanJawaban::class, 'id_soal')
                ->orderBy('id'); // 🔥 penting biar urut
}
}