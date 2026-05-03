<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AbsensiMeetingController extends Controller
{
    public function join(Request $request)
    {
        $request->validate([
            'meeting_id' => 'required'
        ]);
    
        $siswa = \App\Models\Siswa::where('user_id', auth()->id())->first();
    
        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
        }
    
        $meeting = \App\Models\Meeting::findOrFail($request->meeting_id);
    
        // 🔥 tentukan status (hadir / terlambat)
        $status = now()->gt($meeting->start_time) ? 'terlambat' : 'hadir';
    
        // 🔥 simpan / update
        \App\Models\AbsensiMeeting::updateOrCreate(
            [
                'meeting_id' => $meeting->id,
                'id_siswa' => $siswa->id
            ],
            [
                'waktu_masuk' => now(),
                'status' => $status
            ]
        );
    
        return response()->json(['message' => 'Absensi masuk berhasil']);
    }


    public function leave(Request $request)
{
    $request->validate([
        'meeting_id' => 'required'
    ]);

    $siswa = \App\Models\Siswa::where('user_id', auth()->id())->first();

    $absen = \App\Models\AbsensiMeeting::where('meeting_id', $request->meeting_id)
        ->where('id_siswa', $siswa->id)
        ->first();

    if (!$absen) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    $waktuKeluar = now();

    // 🔥 hitung durasi (menit)
    $durasi = $absen->waktu_masuk
        ? $waktuKeluar->diffInMinutes($absen->waktu_masuk)
        : 0;

    $absen->update([
        'waktu_keluar' => $waktuKeluar,
        'durasi' => $durasi
    ]);

    return response()->json(['message' => 'Absensi keluar berhasil']);
}

}
