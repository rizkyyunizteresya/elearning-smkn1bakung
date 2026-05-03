<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManajemenAkademik;
use App\Models\DataPendidik;
use App\Models\MataPelajaran;
use App\Models\Kelas;

class ManajemenAkademikController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $data = ManajemenAkademik::with(['pendidik','mapel','kelas'])
    ->when($search, function ($q) use ($search) {
        $q->whereHas('pendidik', function ($q2) use ($search) {
            $q2->where('nama_guru','like',"%$search%");
        })
        ->orWhereHas('mapel', function ($q2) use ($search) {
            $q2->where('nama_mapel','like',"%$search%");
        })
        ->orWhereHas('kelas', function ($q2) use ($search) {
            $q2->where('nama_kelas','like',"%$search%");
        });
    })
    ->get();

    $pendidik = DataPendidik::all();
    $mapel = MataPelajaran::all();
    $kelas = Kelas::all();

    return view('admin.manajemen.index', compact('data','pendidik','mapel','kelas'));
}
    public function store(Request $request)
    {
        ManajemenAkademik::create($request->all());

        return back()->with('swal_success','Data berhasil ditambahkan');
    }

    // ✅ EDIT (AMBIL DATA)
    public function edit($id)
    {
        $data = ManajemenAkademik::findOrFail($id);
        return response()->json($data);
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $data = ManajemenAkademik::where('id_manajemen', $id)->firstOrFail();

        $data->update([
            'id_pendidik' => $request->id_pendidik,
            'id_mapel' => $request->id_mapel,
            'id_kelas' => $request->id_kelas,
            'jadwal' => $request->jadwal,
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
        ]);

        return back()->with('swal_success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        ManajemenAkademik::where('id_manajemen',$id)->delete();

        return back()->with('swal_success','Data berhasil dihapus');
    }
}