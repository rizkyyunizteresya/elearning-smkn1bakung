<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\ManajemenAkademik;
use Illuminate\Http\Request;

class MateriGuruController extends Controller
{
    public function index(Request $request)
    {
        $guru = auth()->user()->guru;

        $manajemen = ManajemenAkademik::with(['kelas','mapel'])
            ->where('id_pendidik', $guru->id)
            ->get();

        $kelasIds = $manajemen->pluck('id_kelas')->unique();

        // FILTER
        $query = Materi::with(['kelas','mapel'])
            ->where('id_pendidik', $guru->id);

        if ($request->kelas) {
            $query->where('id_kelas', $request->kelas);
        }

        $materi = $query->latest()->get();

        $kelasDiampu = $manajemen->pluck('kelas')->unique('id_kelas');

        return view('guru.materi.index', compact('materi','kelasDiampu'));
    }

    //menambahkan materi
    public function create(Request $request)
{
    $guru = auth()->user()->guru;

    // 🔥 ambil kelas dari modal
    $kelasDipilih = $request->id_kelas;

    // 🔥 ambil manajemen sesuai guru + kelas
    $manajemen = ManajemenAkademik::with(['kelas','mapel'])
        ->where('id_pendidik', $guru->id)
        ->where('id_kelas', $kelasDipilih)
        ->get();

    // 🔥 ambil mapel unik
    $mapelDiampu = $manajemen->pluck('mapel')->unique('id_mapel');

    return view('guru.materi.create', compact(
        'kelasDipilih',
        'mapelDiampu'
    ));
}

//method mengirimkan data upload materi
public function store(Request $request)
{
    $request->validate([
        'id_kelas' => 'required',
        'id_mapel' => 'required',
        'judul' => 'required',
        'tanggal_upload' => 'required|date',
        'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,jpg,png|max:2048'
    ]);

    $file = null;
    $namaAsli = null; // 🔥 TAMBAHAN

    if ($request->hasFile('file')) {

        $fileUpload = $request->file('file');

        // 🔥 ambil nama asli file
        $namaAsli = $fileUpload->getClientOriginalName();

        // 🔥 simpan ke storage
        $file = $fileUpload->store('materi', 'public');
    }

    Materi::create([
        'id_pendidik' => auth()->user()->guru->id,
        'id_kelas' => $request->id_kelas,
        'id_mapel' => $request->id_mapel,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'file' => $file,
        'nama_file' => $namaAsli, // 🔥 TAMBAHAN PENTING
        'tanggal_upload' => $request->tanggal_upload
    ]);

    return redirect()->route('guru.materi.index')
        ->with('swal_success','Materi berhasil ditambahkan');
}


public function edit($id)
{
    $materi = \App\Models\Materi::findOrFail($id);

    $guru = auth()->user()->guru;

    // 🔥 ambil manajemen sesuai guru + kelas materi ini
    $manajemen = \App\Models\ManajemenAkademik::with(['kelas','mapel'])
        ->where('id_pendidik', $guru->id)
        ->where('id_kelas', $materi->id_kelas) // 🔥 penting
        ->get();

    // 🔥 ambil mapel yang diampu di kelas tersebut
    $mapelDiampu = $manajemen->pluck('mapel')->unique('id_mapel');

    return view('guru.materi.edit', compact(
        'materi',
        'mapelDiampu'
    ));
}
public function update(Request $request, $id)
{
    $materi = \App\Models\Materi::findOrFail($id);

    $request->validate([
        'id_kelas' => 'required',
        'id_mapel' => 'required',
        'judul' => 'required',
        'tanggal_upload' => 'required|date',
        'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,jpg,png|max:2048'
    ]);

    $file = $materi->file;
    $namaAsli = $materi->nama_file;

    // 🔥 kalau upload file baru
    if ($request->hasFile('file')) {

        // hapus file lama
        if ($materi->file && file_exists(storage_path('app/public/'.$materi->file))) {
            unlink(storage_path('app/public/'.$materi->file));
        }

        $fileUpload = $request->file('file');

        $namaAsli = $fileUpload->getClientOriginalName();

        $file = $fileUpload->store('materi', 'public');
    }

    $materi->update([
        'id_kelas' => $request->id_kelas,
        'id_mapel' => $request->id_mapel,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'file' => $file,
        'nama_file' => $namaAsli,
        'tanggal_upload' => $request->tanggal_upload
    ]);

    return redirect()->route('guru.materi.index')
        ->with('swal_success','Materi berhasil diupdate');
}


//function menampilkan materi detail
    public function show($id)
{
    $materi = \App\Models\Materi::with(['kelas','mapel'])
        ->findOrFail($id);

    return view('guru.materi.show', compact('materi'));
}

//function download materi
public function download($id)
{
    $materi = \App\Models\Materi::findOrFail($id);

    $path = storage_path('app/public/' . $materi->file);

    if (!file_exists($path)) {
        abort(404, 'File tidak ditemukan');
    }

    return response()->download($path);
} 

//function hapusss
public function destroy($id)
{
    $materi = \App\Models\Materi::findOrFail($id);

    // 🔥 hapus file dari storage
    if ($materi->file && file_exists(storage_path('app/public/'.$materi->file))) {
        unlink(storage_path('app/public/'.$materi->file));
    }

    $materi->delete();

    return redirect()->route('guru.materi.index')
        ->with('swal_success','Materi berhasil dihapus');
}

}
