<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;

class SiswaMateriController extends Controller
{
    // 🔥 LIST MATERI SESUAI KELAS SISWA
    public function index(Request $request)
    {
        $user = auth()->user();
        $siswa = $user->siswa;
    
        $query = Materi::with(['kelas','mapel','pendidik'])
            ->where('id_kelas', $siswa->id_kelas);
    
        // 🔍 FILTER SEARCH
        if ($request->search) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhereHas('mapel', function ($m) use ($search) {
                      $m->where('nama_mapel', 'like', '%' . $search . '%');
                  });
            });
        }
    
        $materi = $query->latest()->get();
    
        return view('siswa.materisiswa.index', compact('materi'));
    }


    // 👁️ DETAIL
    public function show($id)
    {
        $materi = Materi::with(['kelas','mapel','pendidik'])
            ->findOrFail($id);

        return view('siswa.materisiswa.show', compact('materi'));
    }

    public function preview($id)
{
    $materi = Materi::findOrFail($id);

    $path = storage_path('app/public/' . $materi->file);

    if (!file_exists($path)) {
        abort(404, 'File tidak ditemukan');
    }

    return response()->file($path);
}


    // ⬇️ DOWNLOAD
    public function download($id)
    {
        $materi = Materi::findOrFail($id);

        $path = storage_path('app/public/' . $materi->file);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->download($path, $materi->nama_file);
    }
}