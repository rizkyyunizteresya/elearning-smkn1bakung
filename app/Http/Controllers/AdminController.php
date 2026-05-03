<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\DataPendidik;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\ManajemenAkademik;
use App\Models\AktivitasAdmin; 

class AdminController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalPendidik = DataPendidik::count();
        $totalMapel = MataPelajaran::count();
        $totalKelas = Kelas::count();

        $aktivitas = AktivitasAdmin::latest()->limit(5)->get();

        return view('admin.index', compact(
            'totalSiswa',
            'totalPendidik',
            'totalMapel',
            'totalKelas',
            'aktivitas'
        ));
    }
}