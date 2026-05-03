<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\JawabanSiswa;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\DetailJawaban;
use App\Models\PilihanJawaban;

class SiswaTugasController extends Controller
{
    // ===============================
    // 📋 LIST TUGAS SISWA
    // ===============================
    public function index(Request $request)
    {
        $user = auth()->user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return back()->with('error', 'Akun ini belum terhubung ke data siswa!');
        }
    
        // 🔥 QUERY
        $query = Tugas::with(['mapel','kelas'])
    ->where('id_kelas', $siswa->id_kelas)
    ->where('status', 'publish'); // 🔥 filter hanya publish
    
        // 🔍 SEARCH
        if ($request->search) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhereHas('mapel', function ($m) use ($search) {
                      $m->where('nama_mapel', 'like', "%$search%");
                  });
            });
        }
    
        // 🔥 AMBIL DATA
        $tugas = $query->orderBy('deadline', 'asc')->get();
    
        // 🔥 AMBIL JAWABAN SISWA
        $jawaban = JawabanSiswa::where('id_siswa', $siswa->id)
                        ->get()
                        ->keyBy('id_tugas');
    
        // 🔥 STATUS LOGIC
        foreach ($tugas as $t) {
    
            $status = 'belum';
    
            if (isset($jawaban[$t->id_tugas])) {
                $status = 'selesai';
            }
    
            if (now()->gt($t->deadline)) {
                $status = 'lewat';
            }
    
            // prioritas selesai
            if (isset($jawaban[$t->id_tugas])) {
                $status = 'selesai';
            }
    
            $t->status_siswa = $status;
        }
    
        return view('siswa.tugassiswa.index', compact('tugas'));
    }

    // ===============================
    // 📝 HALAMAN KERJAKAN
    // ===============================
    public function show($id)
    {
        $tugas = Tugas::with('soal.pilihanJawaban')
            ->findOrFail($id);

        return view('siswa.tugassiswa.kerjakan', compact('tugas'));
    }

    // ===============================
    // 🚀 SUBMIT JAWABAN SISWA DAN MENGHITUNG NILAI PG
    // ===============================
    public function submit(Request $request, $id)
    {
        $user = auth()->user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan!');
        }

        $tugas = Tugas::with('soal')->findOrFail($id);

        DB::beginTransaction();

        try {

            // ❌ CEK SUDAH MENGERJAKAN
            $cek = JawabanSiswa::where('id_siswa', $siswa->id)
                ->where('id_tugas', $id)
                ->first();

            if ($cek) {
                return redirect()->route('siswa.tugas.index')
                    ->with('error', 'Tugas sudah dikerjakan!');
            }

            // ✅ SIMPAN HEADER
            $jawaban = JawabanSiswa::create([
                'id_siswa' => $siswa->id,
                'id_tugas' => $id,
                'nilai' => 0,
                'status' => 'selesai',
                'waktu_submit' => now()
            ]);

            $totalNilai = 0;

            // 🔁 LOOP SOAL
            foreach ($tugas->soal as $soal) {

                // ======================
                // PILIHAN GANDA
                // ======================
                if ($soal->tipe_soal == 'pg') {

                    $jawabanSiswa = $request->input("jawaban.$soal->id_soal");

                    $isBenar = 0;

                    if ($jawabanSiswa) {

                        $pilihan = PilihanJawaban::find($jawabanSiswa);

                        if ($pilihan && $pilihan->is_benar == 1) {
                            $isBenar = 1;
                            $totalNilai += ($tugas->nilai_per_soal ?? 0);
                        }
                    }

                    DetailJawaban::create([
                        'id_jawaban' => $jawaban->id_jawaban,
                        'id_soal' => $soal->id_soal,
                        'jawaban_siswa' => $jawabanSiswa,
                        'is_benar' => $isBenar
                    ]);
                }

                // ======================
                // ESSAY
                // ======================
                else {

                    $essay = $request->input("essay.$soal->id_soal");

                    DetailJawaban::create([
                        'id_jawaban' => $jawaban->id_jawaban,
                        'id_soal' => $soal->id_soal,
                        'jawaban_siswa' => $essay,
                        'is_benar' => null
                    ]);
                }
            }

            // 🔥 UPDATE NILAI
            $jawaban->update([
                'nilai' => $totalNilai
            ]);

            DB::commit();

            return redirect()->route('siswa.tugas.index')
                ->with('swal_success', 'Tugas berhasil dikumpulkan!');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    //FUNCTION DETAIL JAWABAN SISWA DILIHAT SISWA
    public function detail($id)
{
    $user = auth()->user();
    $siswa = $user->siswa;

    // 🔥 ambil jawaban siswa + detail
    $jawaban = JawabanSiswa::with([
        'detail.soal.pilihanJawaban',
        'detail.soal'
    ])
    ->where('id_tugas', $id)
    ->where('id_siswa', $siswa->id)
    ->firstOrFail();

    $tugas = Tugas::findOrFail($id);

    return view('siswa.tugassiswa.detail', compact('jawaban','tugas'));
}


}