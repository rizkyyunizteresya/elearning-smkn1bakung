<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';
    protected $primaryKey = 'id_materi';

    protected $fillable = [
        'id_pendidik',
        'id_kelas',
        'id_mapel',
        'judul',
        'deskripsi',
        'file',
        'nama_file',
        'tanggal_upload'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    public function pendidik()
    {
        return $this->belongsTo(DataPendidik::class, 'id_pendidik', 'id');
    }
}