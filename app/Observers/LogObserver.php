<?php

namespace App\Observers;

use App\Models\AktivitasAdmin;

class LogObserver
{
    public function created($model)
    {
        // Cegah infinite loop
        if ($model instanceof AktivitasAdmin) return;

        AktivitasAdmin::create([
            'aksi'       => 'Tambah',
            'keterangan' => 'Menambahkan data ' . class_basename($model),
        ]);
    }

    public function updated($model)
    {
        if ($model instanceof AktivitasAdmin) return;

        AktivitasAdmin::create([
            'aksi'       => 'Update',
            'keterangan' => 'Mengubah data ' . class_basename($model),
        ]);
    }

    public function deleted($model)
    {
        if ($model instanceof AktivitasAdmin) return;

        AktivitasAdmin::create([
            'aksi'       => 'Hapus',
            'keterangan' => 'Menghapus data ' . class_basename($model),
        ]);
    }
}