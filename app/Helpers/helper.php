<?php
use App\Models\AktivitasAdmin;

function logAktivitas($aksi, $keterangan)
{
    AktivitasAdmin::create([
        'aksi' => $aksi,
        'keterangan' => $keterangan
    ]);
}