<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Forum extends Model
{
    protected $table = 'forums';

    protected $fillable = [
        'judul',
        'deskripsi',
        'type',
        'id_kelas',
        'id_pendidik',
        'id_mapel',
        'id_siswa'

    ];

    // 🔗 KELAS
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    // 🔗 GURU
    public function pendidik()
    {
        return $this->belongsTo(DataPendidik::class, 'id_pendidik');
    }

    // 🔗 MAPEL
    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    // 🔗 CHAT
    public function messages()
    {
        return $this->hasMany(ForumMessage::class, 'forum_id');
    }

    public function siswa()
{
    return $this->belongsTo(\App\Models\Siswa::class, 'id_siswa');
}
public function likes()
{
    return $this->hasMany(ForumLike::class, 'forum_id');
}
}
