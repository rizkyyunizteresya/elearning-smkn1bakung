<?php

namespace App\Http\Controllers;

use App\Models\ManajemenAkademik;
use App\Models\Siswa;
use Carbon\Carbon;
use App\Models\JawabanSiswa;
class GuruController extends Controller
{
    public function dashboard()
    {
        
        $user = auth()->user();

        // 🔥 ambil data guru dari user login
        $guru = $user->guru;

        // jika tidak ada relasi guru
        if (!$guru) {
            return view('guru.dashboard', [
                'jumlahKelas' => 0,
                'jumlahMapel' => 0,
                'jumlahSiswa' => 0,
                'jadwalHariIni' => collect(),
            ]);
        }

        // 🔥 ambil data manajemen akademik
        $manajemen = ManajemenAkademik::with(['kelas', 'mapel'])
            ->where('id_pendidik', $guru->id)
            ->get();

        // =========================
        // 📊 CARD
        // =========================

        // 🔥 jadwal lengkap untuk modal
        // 🔥 jumlah jadwal mengajar
        $jumlahJadwal = $manajemen->count();
        
        $urutanHari = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];
        
        $jadwalGrouped = $manajemen->map(function ($item) {
            $parts = explode('-', $item->jadwal);
        
            if (count($parts) < 3) return null;
        
            return [
                'mapel' => $item->mapel->nama_mapel ?? '-',
                'kelas' => $item->kelas->nama_kelas ?? '-',
                'hari'  => strtolower(trim($parts[0])),
                'jam'   => trim($parts[1]) . ' - ' . trim($parts[2]),
            ];
        })
        ->filter()
        ->groupBy('hari')
        ->sortBy(function ($group, $hari) use ($urutanHari) {
            return $urutanHari[$hari] ?? 99;
        });

        $jadwalGrouped = $jadwalGrouped->map(function ($items) {
            return collect($items)->sortBy(function ($item) {
                $parts = explode(' - ', $item['jam']);
                return $parts[0] ?? '00:00'; // ambil jam mulai
            })->values();
        });



        $kelasIds = $manajemen->pluck('id_kelas')->unique();
        $jumlahKelas = $kelasIds->count();
        $kelasDiampu = $manajemen->load('kelas')
        ->pluck('kelas')
        ->filter() // buang null
        ->unique('id_kelas')
        ->values();

        $jumlahMapel = $manajemen->pluck('id_mapel')->unique()->count();
        $mapelDiampu = $manajemen->load('mapel')
        ->pluck('mapel')
        ->filter()
        ->unique('id_mapel')
        ->values();

        $jumlahSiswa = Siswa::whereIn('id_kelas', $kelasIds)->count();

        // =========================
        // 📅 JADWAL SESUAI HARI DAN JAM 
        // =========================
        $hariIni = strtolower(Carbon::now()->locale('id')->dayName);
        $sekarang = Carbon::now();
        
        $jadwalHariIni = $manajemen->map(function ($item) use ($hariIni, $sekarang) {
        
            $parts = explode('-', $item->jadwal);
        
            // ❗ validasi
            if (count($parts) < 3) return null;
        
            $hari = strtolower(trim($parts[0]));
            $jamMulai = trim($parts[1]);
            $jamSelesai = trim($parts[2]);
        
            // 🔥 hanya hari ini
            if ($hari !== $hariIni) return null;
        
            // 🔥 PARSING JAM (INI YANG DIPERBAIKI TOTAL)
            if (!str_contains($jamMulai, ':') || !str_contains($jamSelesai, ':')) {
                return null; // format salah, skip
            }
        
            [$jm, $mm] = explode(':', $jamMulai);
            [$js, $ms] = explode(':', $jamSelesai);
        
            $mulai = Carbon::today()->setTime((int)$jm, (int)$mm);
            $selesai = Carbon::today()->setTime((int)$js, (int)$ms);
        
            // 🔥 LOGIKA STATUS FINAL (ANTI SALAH)
            if ($sekarang->gte($mulai) && $sekarang->lte($selesai)) {
                $item->status = 'berlangsung';
            } elseif ($sekarang->gt($selesai)) {
                $item->status = 'selesai'; // 🔥 ini penting
            } else {
                $item->status = 'akan datang';
            }
        
            return $item;

            
        
        })->filter()->sortBy(function ($item) {
            $parts = explode('-', $item->jadwal);
            return trim($parts[1]) ?? '00:00';
        });

        //siswa yang mengumpulkan 

        $latestSubmit = JawabanSiswa::with(['siswa', 'tugas.kelas', 'tugas.mapel'])
    ->orderBy('waktu_submit', 'desc')
    ->limit(3)
    ->get();

        

        return view('guru.dashboard', compact(
            'jumlahKelas',
            'jumlahMapel',
            'jumlahSiswa',
            'jadwalHariIni',
            'kelasDiampu' ,
            'mapelDiampu',
            'jadwalGrouped',
            'jumlahJadwal',
            'latestSubmit'
        ));
}

public function siswaPerKelas($id_kelas)
{
    $kelas = \App\Models\Kelas::findOrFail($id_kelas);

    $siswa = \App\Models\Siswa::where('id_kelas', $id_kelas)->get();

    return view('guru.siswa.index', compact('kelas', 'siswa'));
}

}