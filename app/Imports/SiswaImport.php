<?php

namespace App\Imports;

use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class SiswaImport implements ToCollection
{
    protected $id_kelas;
    public function __construct($id_kelas)
    {
        $this->id_kelas = $id_kelas;
    }
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            // skip header
            if ($index == 0) continue;
            Siswa::create([
                'id_kelas'       => $this->id_kelas,
                'nis'            => $row[0],
                'nama'           => $row[1],
                'jenis_kelamin'  => $row[2],
            ]);
        }
    }
}