<?php

namespace App\Exports;

use App\Models\Siswa;
use App\Models\JawabanSiswa;
use App\Models\Tugas;
use Maatwebsite\Excel\Concerns\FromCollection;

class NilaiExport implements FromCollection
{
    protected $id_tugas;

    public function __construct($id_tugas)
    {
        $this->id_tugas = $id_tugas;
    }

    public function collection()
    {
        $tugas = Tugas::find($this->id_tugas);

        $siswa = Siswa::where('id_kelas', $tugas->id_kelas)->get();

        $jawaban = JawabanSiswa::where('id_tugas', $this->id_tugas)->get();

        return $siswa->map(function($s, $i) use ($jawaban){
            $j = $jawaban->where('id_siswa', $s->id)->first();

            return [
                'No' => $i + 1,
                'Nama Siswa' => $s->nama,
                'Nilai' => $j->nilai ?? 'Belum mengerjakan'
            ];
        });
    }
}