<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\JawabanSiswa;
use App\Models\ManajemenAkademik;
use App\Models\Siswa;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiExport;
use Barryvdh\DomPDF\Facade\Pdf;


class GuruNilaiController extends Controller
{
    public function index(Request $request)
    {
        $guru = auth()->user()->guru;

        // 🔥 AMBIL KELAS DARI MANAJEMEN AKADEMIK (SAMA SEPERTI TUGAS)
        $manajemen = ManajemenAkademik::with(['kelas','mapel'])
            ->where('id_pendidik', $guru->id)
            ->get();

        $kelasDiampu = $manajemen->pluck('kelas')->unique('id_kelas');

        // 🔥 QUERY TUGAS
        $query = Tugas::with(['kelas','mapel','soal'])
    ->where('id_pendidik', $guru->id)
    ->where('status', 'publish'); // 🔥 hanya tugas yang dikirim ke siswa

        // 🔍 FILTER KELAS
        if ($request->kelas) {
            $query->where('id_kelas', $request->kelas);
        }

        $tugas = $query->latest()->get();

        return view('guru.nilai.index', compact(
            'kelasDiampu',
            'manajemen',
            'tugas'
        ));
        
    }

    // ===============================
    // LIST SISWA (HALAMAN INPUT NILAI)
    // ===============================
    public function show($id)
    {
        $tugas = Tugas::with(['kelas','mapel','soal'])->findOrFail($id);

        $jawaban = JawabanSiswa::with(['siswa','detail'])
            ->where('id_tugas', $id)
            ->get();

            $totalSiswa = \App\Models\Siswa::where('id_kelas', $tugas->id_kelas)->count();

            return view('guru.nilai.show', compact('tugas','jawaban','totalSiswa'));
    }

    // ===============================
    // FORM INPUT NILAI ESSAY
    // ===============================
    public function formNilai($id)
    {
        $jawaban = JawabanSiswa::with('detail.soal.pilihanJawaban','siswa')
            ->findOrFail($id);

        return view('guru.nilai.input', compact('jawaban'));
    }

    // ===============================
    // SIMPAN NILAI
    // ===============================
    public function simpanNilai(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        $jawaban = JawabanSiswa::findOrFail($id);

        $jawaban->update([
            'nilai' => $request->nilai,
            'status' => 'selesai'
        ]);

        return redirect()->route('guru.nilai.show', $jawaban->id_tugas)
            ->with('swal_success','Nilai berhasil disimpan');
    }

    // ===============================
    // DETAIL JAWABAN (GURU)
    // ===============================
    public function detail($id)
{
    $jawaban = JawabanSiswa::with([
        'detail.soal.pilihanJawaban',
        'detail.soal',
        'siswa'
    ])->findOrFail($id);

    return view('guru.nilai.detail', compact('jawaban'));
}

public function rekap($id_tugas)
{
    $tugas = Tugas::with('kelas')->findOrFail($id_tugas);

    // 🔥 semua siswa di kelas
    $siswa = Siswa::where('id_kelas', $tugas->id_kelas)->get();

    // 🔥 semua jawaban untuk tugas ini
    $jawaban = JawabanSiswa::where('id_tugas', $id_tugas)->get();

    // 🔥 gabungkan
    $data = $siswa->map(function ($s) use ($jawaban) {
        $j = $jawaban->firstWhere('id_siswa', $s->id);
    
        return [
            'nama' => $s->nama,
            'nilai' => $j->nilai ?? null
        ];
    });
    return view('guru.nilai.rekap', compact('tugas','data','jawaban','siswa'));
}

public function exportExcel($id_tugas)
{
    return Excel::download(new NilaiExport($id_tugas), 'nilai_siswa.xlsx');
}


//export pdf data siswa pada menu nilai  
public function exportPdf($id_tugas)
{
    $tugas = \App\Models\Tugas::with('kelas','mapel')->findOrFail($id_tugas);

    $siswa = \App\Models\Siswa::where('id_kelas', $tugas->id_kelas)->get();

    $jawaban = \App\Models\JawabanSiswa::where('id_tugas', $id_tugas)->get();

    // mapping data
    $data = $siswa->map(function($s) use ($jawaban){
        $j = $jawaban->where('id_siswa', $s->id)->first();

        return [
            'nama' => $s->nama,
            'nilai' => $j->nilai ?? null
        ];
    });

    $pdf = Pdf::loadView('guru.nilai.export_pdf', compact('data','tugas'));

    return $pdf->download('nilai_siswa.pdf');
}


}