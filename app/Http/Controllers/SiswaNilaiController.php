<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JawabanSiswa;
use Illuminate\Support\Facades\Auth;

class SiswaNilaiController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan');
        }

        $query = JawabanSiswa::with(['tugas.mapel','tugas.kelas'])
            ->where('id_siswa', $siswa->id);

        // 🔍 SEARCH MAPEL / JUDUL
        if ($request->search) {
            $search = $request->search;

            $query->whereHas('tugas', function ($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhereHas('mapel', function ($m) use ($search) {
                      $m->where('nama_mapel', 'like', "%$search%");
                  });
            });
        }

        $nilai = $query->latest()->get();

        // 🔥 LOGIKA STATUS
        foreach ($nilai as $n) {

            if ($n->tugas->jenis_soal == 'essay') {
                $n->status_nilai = $n->nilai > 0 ? 'sudah' : 'menunggu';
            } else {
                $n->status_nilai = 'sudah';
            }
        }

        return view('siswa.nilaisiswa.index', compact('nilai'));
    }
}