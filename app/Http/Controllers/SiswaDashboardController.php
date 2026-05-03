<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\ManajemenAkademik;
use Carbon\Carbon;
use App\Models\JawabanSiswa;
class SiswaDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 🔥 CEK RELASI SISWA
        if (!$user->siswa) {
            return view('siswa.dashboard', [
                'jadwal' => collect(),
                'tugas' => collect(),
                'jadwalSemua' => collect(), // ✅ TAMBAHAN
                'rataNilai' => 0,           // ✅ TAMBAHAN
                'siswa' => null             // ✅ TAMBAHAN
            ]);
        }

        $siswa = $user->siswa;
        $kelasId = $siswa->id_kelas;

        // 🔥 Mapping hari Indonesia
        $hariIni = match(now()->format('l')) {
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        };

        // 🔥 JADWAL HARI INI
        $jadwal = ManajemenAkademik::with(['mapel', 'pendidik'])
            ->where('id_kelas', $kelasId)
            ->where('jadwal', 'like', $hariIni . '%')
            ->get()
            ->map(function ($item) {

                $pecah = explode(' - ', $item->jadwal);

                // 🔥 ANTI ERROR kalau format rusak
                $mulai = isset($pecah[1]) ? Carbon::createFromFormat('H:i', $pecah[1]) : now();
                $selesai = isset($pecah[2]) ? Carbon::createFromFormat('H:i', $pecah[2]) : now();
                $now = now();

                if ($now->lt($mulai)) {
                    $status = 'Akan datang';
                } elseif ($now->between($mulai, $selesai)) {
                    $status = 'Berlangsung';
                } else {
                    $status = 'Selesai';
                }

                $item->jam_mulai = $pecah[1] ?? '-';
                $item->jam_selesai = $pecah[2] ?? '-';
                $item->status_waktu = $status;

                return $item;
            })
            // 🔥 TAMBAHKAN INI
    ->sortBy('jam_mulai')
    ->values();
        

        // 🔥 TUGAS
        $jawabanSiswa = JawabanSiswa::where('id_siswa', $siswa->id)
        ->pluck('id_tugas'); // ambil id tugas yang sudah dikerjakan
    
        $tugas = Tugas::with(['mapel'])
        ->where('id_kelas', $kelasId)
        ->where('status', 'publish') // 🔥 TAMBAHKAN INI
        ->whereNotIn('id_tugas', $jawabanSiswa)
        ->orderBy('deadline', 'asc')
        ->get();

    //jadwal semua
        $hariUrutan = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];
        
        $jadwalSemua = ManajemenAkademik::with(['mapel', 'pendidik'])
            ->where('id_kelas', $kelasId)
            ->get()
            ->map(function ($item) {
        
                $pecah = explode(' - ', $item->jadwal);
        
                $item->hari = strtolower(trim($pecah[0] ?? ''));
                $item->jam_mulai = trim($pecah[1] ?? '');
                $item->jam_selesai = trim($pecah[2] ?? '');
        
                return $item;
            })
            ->sortBy(function ($item) use ($hariUrutan) {
                return $hariUrutan[$item->hari] ?? 99;
            })
            ->groupBy('hari'); // 🔥 INI KUNCINYA


// 🔥 TAMBAHKAN INI
$jadwalSemua = $jadwalSemua->map(function ($items) {
    return collect($items)->sortBy(function ($item) {
        return $item->jam_mulai;
    })->values();
});


        // 🔥 RATA-RATA NILAI SISWA
        $rataNilai = JawabanSiswa::where('id_siswa', $siswa->id)
        ->whereNotNull('nilai')
        ->avg('nilai');
    
    $rataNilai = round($rataNilai ?? 0, 0);
    return view('siswa.dashboard', compact('jadwal', 'tugas', 'siswa', 'jadwalSemua', 'rataNilai'));
    }
}