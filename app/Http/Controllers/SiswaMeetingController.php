<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class SiswaMeetingController extends Controller
{
    // 🔵 INDEX (LIST MEETING SISWA)
    public function index(Request $request)
{
    // 🔥 ambil siswa login
    $siswa = Siswa::where('user_id', auth()->id())->first();

    if (!$siswa) {
        return back()->with('error', 'Data siswa tidak ditemukan');
    }

    // 🔥 query dasar (WAJIB pakai query, bukan langsung get)
    $query = \App\Models\Meeting::with(['kelas','mapel','pendidik'])
        ->where('id_kelas', $siswa->id_kelas);

    // 🔍 SEARCH (JUDUL + MAPEL + KELAS)
    if ($request->search) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('judul', 'like', "%$search%")

              ->orWhereHas('mapel', function ($m) use ($search) {
                  $m->where('nama_mapel', 'like', "%$search%");
              })

              ->orWhereHas('kelas', function ($k) use ($search) {
                  $k->where('nama_kelas', 'like', "%$search%");
              });
        });
    }

    // 🔥 ambil data
    $meetings = $query->latest()->get();

    return view('siswa.meeting.index', compact('meetings'));
}

    // 🔵 JOIN MEETING (SISWA)
    public function join($id)
    {
        $meeting = Meeting::findOrFail($id);

        // 🔥 ambil siswa login
        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan');
        }

        // 🔥 nama siswa tampil di JITSI
        $displayName = $siswa->nama ?? 'Siswa';

        return view('siswa.meeting.join', compact('meeting','displayName'));
    }
}