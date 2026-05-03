<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\DataPendidik;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\ManajemenAkademik;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class GuruMeetingController extends Controller
{
    // =========================
    // 🔵 INDEX MEETING GURU
    // =========================
    public function index(Request $request)
    {
        $guru = auth()->user()->guru;
    
        if (!$guru) {
            return back()->with('error', 'Data guru tidak ditemukan');
        }
    
        // 🔥 AMBIL MANAJEMEN (SAMA PERSIS DENGAN MATERI)
        $manajemen = ManajemenAkademik::with(['kelas'])
            ->where('id_pendidik', $guru->id)
            ->get();
    
        // 🔥 KELAS YANG DIAMPU
        $kelasDiampu = $manajemen->pluck('kelas')->unique('id_kelas');
    
    
    
        // 🔥 MAPEL (TETAP PUNYA KAMU)
        $mapel = collect();
    
        if ($request->kelas) {
            $manajemen = ManajemenAkademik::with(['mapel'])
                ->where('id_pendidik', $guru->id)
                ->where('id_kelas', $request->kelas)
                ->get();
    
            $mapel = $manajemen->pluck('mapel')->unique('id_mapel');
        }
    
    
    
        // 🔥 MEETING
        $meetings = Meeting::with(['kelas', 'mapel'])
            ->where('id_pendidik', $guru->id)
            ->when($request->kelas, function ($q) use ($request) {
                $q->where('id_kelas', $request->kelas);
            })
            ->latest()
            ->get();

        
// =========================
// 🔥 TAMBAHAN FORUM (HYBRID)
// =========================
$forums = \App\Models\Forum::with(['kelas','mapel','siswa','pendidik'])
->where(function($q) use ($guru) {

    // forum buatan guru
    $q->where('id_pendidik', $guru->id)
      ->where('type','guru')

    // forum dari siswa ke guru ini
    ->orWhere(function($qq) use ($guru){
        $qq->where('type','siswa')
           ->where('id_pendidik', $guru->id);
    });

})
->when($request->kelas, function ($q) use ($request) {
    $q->where('id_kelas', $request->kelas);
})
->latest()
->get();
    
return view('guru.meeting.index', compact('meetings', 'kelasDiampu', 'mapel','forums'));
    }

    // =========================
    // 🔵 STORE MEETING (MODAL)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required',
            'id_mapel' => 'required',
            'judul' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $pendidik = DataPendidik::where('user_id', Auth::id())->first();

if (!$pendidik) {
    return back()->with('error', 'Data pendidik tidak ditemukan');
}

        // generate room jitsi
        $room = Str::slug($request->judul) . '-' . time();

        Meeting::create([
            'id_pendidik' => $pendidik->id, // 🔥 INI KUNCI
            'id_kelas' => $request->id_kelas,
            'id_mapel' => $request->id_mapel,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'room_name' => $room,
            'status' => 'scheduled',
        ]);

        return redirect()->route('guru.meeting.index')
            ->with('swal_success', 'Meeting berhasil dibuat');
    }

    // =========================
    // 🔵 JOIN MEETING (JITSI)
    // =========================
    public function join($id)
    {
        $meeting = \App\Models\Meeting::findOrFail($id);
    
        $user = auth()->user();
    
        // 🔥 ambil data pendidik
        $pendidik = \App\Models\DataPendidik::where('user_id', $user->id)->first();
    
        // 🔥 pakai nama guru
        $displayName = $pendidik->nama_guru ?? 'Guru';
    
        return view('guru.meeting.join', compact('meeting', 'displayName'));
    }


    // =========================
    // 🔵 UPDATE STATUS MEETING
    // =========================
    public function updateStatus($id)
{
    $meeting = Meeting::findOrFail($id);

    $now = now();

    $start = \Carbon\Carbon::parse($meeting->start_time);
    $end = \Carbon\Carbon::parse($meeting->end_time);

    if ($now < $start) {
        $meeting->status = 'scheduled';
    } elseif ($now->between($start, $end)) {
        $meeting->status = 'ongoing';
    } else {
        $meeting->status = 'finished';
    }
    $meeting->save();

    return back();
}



    public function getMapel($id_kelas)
{
    $guru = auth()->user()->guru;

    $manajemen = ManajemenAkademik::with(['mapel'])
        ->where('id_pendidik', $guru->id)
        ->where('id_kelas', $id_kelas)
        ->get();

    $mapel = $manajemen->pluck('mapel')
        ->filter()
        ->unique('id_mapel')
        ->values();

    return response()->json($mapel);
}


public function destroy($id)
{
    $pendidik = DataPendidik::where('user_id', Auth::id())->first();

    $meeting = Meeting::where('id', $id)
        ->where('id_pendidik', $pendidik->id)
        ->firstOrFail();

    $meeting->delete();

    return redirect()->route('guru.meeting.index')
        ->with('swal_success', 'Meeting berhasil dihapus');
}


public function absensi($id)
{
    $meeting = \App\Models\Meeting::with(['kelas'])->findOrFail($id);

    // 🔥 ambil semua siswa di kelas
    $siswa = \App\Models\Siswa::where('id_kelas', $meeting->id_kelas)->get();

    // 🔥 ambil data absensi
    $absensi = \App\Models\AbsensiMeeting::where('meeting_id', $meeting->id)
        ->get()
        ->keyBy('id_siswa');

    return view('guru.meeting.absensi', compact('meeting','siswa','absensi'));
}


}