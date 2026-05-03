<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $mapel = MataPelajaran::when($search, function ($q) use ($search) {
            $q->where('kode_mapel', 'like', "%$search%")
              ->orWhere('nama_mapel', 'like', "%$search%");
        })->latest()->get();

        return view('admin.matapelajaran.index', compact('mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required',
            'nama_mapel' => 'required'
        ]);

        MataPelajaran::create($request->all());

        return redirect()->back()->with('swal_success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $mapel->update($request->all());

        return redirect()->back()->with('swal_success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();

        return redirect()->back()->with('swal_success', 'Data berhasil dihapus');
    }
}