<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumLike extends Model
{
    protected $fillable = [
        'forum_id',
        'id_siswa',
        'id_pendidik' // 🔥 tambahkan ini
    ];

    public function siswa()
    {
        return $this->belongsTo(\App\Models\Siswa::class, 'id_siswa');
    }

    public function pendidik()
    {
        return $this->belongsTo(\App\Models\DataPendidik::class, 'id_pendidik');
    }
}