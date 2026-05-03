<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasAdmin extends Model
{
    protected $table = 'aktivitas_admin';

    protected $fillable = [
        'aksi',
        'keterangan'
    ];
}