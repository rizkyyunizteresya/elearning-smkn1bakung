<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumMessage extends Model
{
    protected $table = 'forum_messages';

    protected $fillable = [
        'forum_id',
        'id_pendidik',
        'id_siswa',
        'message',
        'reply_to',
        'file',
        'image'
    ];

    // 🔗 FORUM
    public function forum()
    {
        return $this->belongsTo(Forum::class, 'forum_id');
    }

    // 🔗 GURU
    public function pendidik()
    {
        return $this->belongsTo(DataPendidik::class, 'id_pendidik');
    }

    // 🔗 SISWA
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    // 🔁 REPLY KE PESAN
    public function reply()
    {
        return $this->belongsTo(ForumMessage::class, 'reply_to');
    }

    // 🔁 YANG MEMBALAS
    public function replies()
    {
        return $this->hasMany(ForumMessage::class, 'reply_to');
    }

    
}