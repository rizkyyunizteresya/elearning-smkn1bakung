<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\ManajemenAkademik;
use App\Models\Jawaban; 
use App\Models\Soal;
use App\Models\PilihanJawaban;
use Illuminate\Support\Facades\DB;

class TugasGuruController extends Controller
{
    public function index(Request $request)
{
    $guru = auth()->user()->guru;

    // 🔥 relasi kelas & mapel
    $manajemen = ManajemenAkademik::with(['kelas','mapel'])
        ->where('id_pendidik', $guru->id)
        ->get();

    $kelasDiampu = $manajemen->pluck('kelas')->unique('id_kelas');

    $query = Tugas::with(['kelas.siswa','mapel'])
    ->withCount([
        'JawabanSiswa as jumlah_kumpul' => function ($q) {
            $q->select(DB::raw('count(distinct id_siswa)'));
        }
    ])
    ->where('id_pendidik', $guru->id);

    // 🔍 FILTER KELAS
    if ($request->kelas) {
        $query->where('id_kelas', $request->kelas);
    }

    $tugas = $query->latest()->get();

    return view('guru.tugas.index', compact(
        'kelasDiampu',
        'manajemen',
        'tugas' // 🔥 INI WAJIB
    ));

    
    // 🔥 QUERY TUGAS + HITUNG SISWA YANG MENGUMPULKAN
    $tugas = Tugas::with(['kelas.siswa','mapel'])
        ->withCount([
            'JawabanSiswa as jumlah_kumpul' => function ($q) {
                $q->select(DB::raw('count(distinct id_siswa)'));
            }
        ])
        ->where('id_pendidik', $guru->id)
        ->when($request->kelas, function($q) use ($request){
            $q->where('id_kelas', $request->kelas);
        })
        ->latest()
        ->get();

}

public function getMapelByKelas($id_kelas)
{
    $guru = auth()->user()->guru;

    $mapel = \App\Models\ManajemenAkademik::with('mapel')
        ->where('id_pendidik', $guru->id)
        ->where('id_kelas', $id_kelas)
        ->get()
        ->pluck('mapel')
        ->unique('id_mapel')
        ->values();

    return response()->json($mapel);
}

    // 🔥 SIMPAN TUGAS step 1 sampai 3
    // 🔥 setelah store redirect ke halaman membuat soal
    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required',
            'jenis_soal' => 'required',
            'judul' => 'required',
            'id_mapel' => 'required',
            'tanggal_upload' => 'required|date',
            'deadline_tanggal' => 'required|date',
            'deadline_jam' => 'required',
            'jumlah_soal' => 'required|integer',
            'nilai_per_soal' => 'required|integer',
    
            // 🔥 WAJIB kalau PG
            'jumlah_pilihan' => 'nullable|integer'
        ]);
    
        // 🔥 gabungkan deadline tanggal dengan jam waktuu
        $deadline = \Carbon\Carbon::parse(
            $request->deadline_tanggal . ' ' . $request->deadline_jam
        )->format('Y-m-d H:i:s');
    
        // 🔥 kalau bukan PG, kosongkan pilihan
        $jumlahPilihan = $request->jenis_soal == 'pg'
            ? $request->jumlah_pilihan
            : null;
    
        $tugas = Tugas::create([
            'id_pendidik' => auth()->user()->guru->id,
            'id_kelas' => $request->id_kelas,
            'id_mapel' => $request->id_mapel,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'jenis_soal' => $request->jenis_soal,
            'tanggal_upload' => $request->tanggal_upload,
            'deadline' => $deadline,
            'jumlah_soal' => $request->jumlah_soal,
            'jumlah_pilihan' => $jumlahPilihan, // 🔥 FIX
            'nilai_per_soal' => $request->nilai_per_soal,
            'status' => 'draft' // 🔥 tetap draft
        ]);
    
        // 🔥 redirect ke halaman buat soal
        return redirect()->route('guru.tugas.soal', $tugas->id_tugas);
    }

    

//FUNCTION EDIT DAN UPDATE BERDASARKAN STATUS
public function edit($id)
{
    $tugas = Tugas::with(['soal.pilihanJawaban'])->findOrFail($id);

    $guru = auth()->user()->guru;

    // 🔥 ambil manajemen
    $manajemen = \App\Models\ManajemenAkademik::with(['kelas','mapel'])
        ->where('id_pendidik', $guru->id)
        ->get();

    $kelasDiampu = $manajemen->pluck('kelas')->unique('id_kelas');

    return view('guru.tugas.edit', compact(
        'tugas',
        'kelasDiampu',
        'manajemen'
    ));
}

public function update(Request $request, $id)
{
    $tugas = Tugas::with('soal')->findOrFail($id);

    // 🔥 FORMAT DEADLINE
    $deadline = \Carbon\Carbon::parse(
        $request->deadline_tanggal . ' ' . $request->deadline_jam
    )->format('Y-m-d H:i:s');

    // =========================
    // 🟢 JIKA PUBLISH
    // =========================
    if ($tugas->status == 'publish') {

        $tugas->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $deadline
        ]);

        return redirect()->route('guru.tugas.index')
            ->with('swal_success', 'Tugas berhasil diupdate');
    }

    // =========================
    // 🟡 JIKA DRAFT (FULL EDIT)
    // =========================

    $tugas->update([
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'id_mapel' => $request->id_mapel,
        'jenis_soal' => $request->jenis_soal,
        'jumlah_soal' => $request->jumlah_soal,
        'jumlah_pilihan' => $request->jenis_soal == 'pg' ? $request->jumlah_pilihan : null,
        'deadline' => $deadline
    ]);

    // 🔥 UPDATE SOAL
    foreach ($request->soal as $i => $soal) {

        $dataSoal = \App\Models\Soal::updateOrCreate(
            [
                'id_tugas' => $tugas->id_tugas,
                'urutan' => $i
            ],
            [
                'pertanyaan' => $soal['pertanyaan'] ?? null,
                'tipe_soal' => $tugas->jenis_soal
            ]
        );

        // 🔥 HAPUS PILIHAN LAMA
        $dataSoal->pilihanJawaban()->delete();

        // 🔥 SIMPAN PILIHAN BARU
        if ($tugas->jenis_soal == 'pg' && isset($soal['pilihan'])) {
            foreach ($soal['pilihan'] as $key => $pil) {

                if(empty($pil)) continue;

                \App\Models\PilihanJawaban::create([
                    'id_soal' => $dataSoal->id_soal,
                    'pilihan' => $pil,
                    'jawaban' => $pil, // 🔥 TAMBAHKAN INI
                    'is_benar' => isset($soal['jawaban']) && $soal['jawaban'] == $key ? 1 : 0
                ]);
            }
        }
    }

    return redirect()->route('guru.tugas.index')
        ->with('swal_success', 'Tugas berhasil diupdate');
}
    public function show($id)
{
    $tugas = Tugas::with(['kelas','mapel'])->findOrFail($id);
    return view('guru.tugas.show', compact('tugas'));
}


    public function destroy($id)
{
    $tugas = Tugas::findOrFail($id);
    $tugas->delete();

    return back()->with('swal_success', 'Tugas berhasil dihapus');
}

//function untuk halaman soal
public function soal($id)
{
    $tugas = Tugas::with(['soal.pilihanJawaban'])->findOrFail($id);

    return view('guru.tugas.soal', compact('tugas'));
}

//FUNCTION UNTUK MENYIMPAN SOAL YANG DIBUAT GURU
public function simpanSoal(Request $request, $id)
{
    $tugas = Tugas::findOrFail($id);

    foreach ($request->soal as $i => $soal) {

        // 🔥 skip kalau benar-benar kosong (biar draft fleksibel)
        if(empty($soal['pertanyaan']) && empty($soal['pilihan'] ?? [])){
            continue;
        }

        // 🔥 UPDATE atau CREATE (tidak dobel)
        $dataSoal = Soal::updateOrCreate(
            [
                'id_tugas' => $tugas->id_tugas,
                'urutan' => $i // 🔥 penting
            ],
            [
                'pertanyaan' => $soal['pertanyaan'] ?? null,
                'tipe_soal' => $tugas->jenis_soal,
                'poin' => $tugas->nilai_per_soal
            ]
        );

        // 🔥 hapus pilihan lama biar tidak numpuk
        if(isset($soal['pilihan'])){
            $dataSoal->pilihanJawaban()->delete();
        }

        // 🔥 kalau pilihan ganda
        if ($tugas->jenis_soal == 'pg' && isset($soal['pilihan'])) {

            foreach ($soal['pilihan'] as $key => $pil) {

                PilihanJawaban::create([
                    'id_soal' => $dataSoal->id_soal,
                    'pilihan' => $pil ?? '',
                    'jawaban' => $pil ?? '', // 🔥 INI YANG KAMU MAU
                    'is_benar' => isset($soal['jawaban']) && $soal['jawaban'] == $key ? 1 : 0
                ]);
            }
        }
    }

    // 🔥 STATUS
    if($request->action === 'publish'){
        $tugas->update(['status' => 'publish']);
        $msg = 'Tugas berhasil dipublish';
    } else {
        $tugas->update(['status' => 'draft']);
        $msg = 'Draft berhasil disimpan';
    }

    return redirect()->route('guru.tugas.index')
        ->with('swal_success', $msg);
}



//FUNCTION UNTUK SOAL PUBLISH ATAU DRAFT
public function publish($id)
{
    $tugas = Tugas::findOrFail($id);

    $tugas->status = 'publish'; // 🔥 ubah status
    $tugas->save(); // 🔥 simpan ke database

    return redirect()->route('guru.tugas.index')
        ->with('swal_success','Tugas berhasil dikirim ke siswa');
}

public function uploadImage(Request $request)
{
    if ($request->hasFile('upload')) {

        $file = $request->file('upload');
        $nama = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('uploadsoal'), $nama);

        return response()->json([
            'url' => asset('uploadsoal/'.$nama)
        ]);
    }
}


}