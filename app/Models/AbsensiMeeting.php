<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiMeeting extends Model
{
    protected $table = 'absensi_meetings';

    protected $fillable = [
        'meeting_id',
        'id_siswa',
        'waktu_masuk',
        'waktu_keluar',
        'durasi',
        'status'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id');
    }

    public function meeting()
    {
        return $this->belongsTo(Meeting::class, 'meeting_id');
    }
}