<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPendidik;
use App\Models\User; // 🔥 TAMBAHAN
use Illuminate\Support\Facades\Hash; // 🔥 TAMBAHAN

class DataPendidikController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->search;

        if ($keyword) {
            $pendidik = DataPendidik::where('nip', 'like', "%{$keyword}%")
                ->orWhere('nama_guru', 'like', "%{$keyword}%")
                ->latest()
                ->get();
        } else {
            $pendidik = DataPendidik::latest()->get();
        }

        return view('admin.datapendidik.index', compact('pendidik'));
    }

    public function create()
    {
        return view('admin.datapendidik.create');
    }

    public function store(Request $request)
    {
        // 🔥 BUAT USER
        $user = User::firstOrCreate(
            ['username' => $request->nip],
            [
                'password' => Hash::make('guruku'),
                'role' => 'guru'
            ]
        );

        DataPendidik::create([
            'user_id'       => $user->id,
            'nip'           => $request->nip,
            'nama_guru'     => $request->nama_guru,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email'         => $request->email,
            'no_telp'       => $request->no_telp,
        ]);

        return redirect()->route('datapendidik.index')
            ->with('swal_success', "Data {$request->nama_guru} berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $data = DataPendidik::findOrFail($id);

        // 🔥 UPDATE USER
        if ($data->user_id) {
            $user = User::find($data->user_id);
            if ($user) {
                $user->update([
                    'username' => $request->nip
                ]);
            }
        }

        $data->update([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email' => $request->email,
            'no_telp' => $request->no_telp
        ]);

        return redirect()->back()->with('swal_success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = DataPendidik::findOrFail($id);

        // 🔥 HAPUS USER
        if ($data->user_id) {
            User::where('id', $data->user_id)->delete();
        }

        $data->delete();

        return redirect()->back()->with('swal_success','Data berhasil dihapus');
    }
}