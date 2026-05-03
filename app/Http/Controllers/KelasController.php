<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User; // 🔥 TAMBAHAN
use Illuminate\Support\Facades\Hash; // 🔥 TAMBAHAN
use Maatwebsite\Excel\Facades\Excel;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $kelas = Kelas::when($search, function ($q) use ($search) {
            $q->where('nama_kelas', 'like', "%$search%")
              ->orWhere('jurusan', 'like', "%$search%");
        })->get();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $kelas = Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'tingkat' => $request->tingkat,
        ]);

        // ✅ IMPORT EXCEL
        if ($request->hasFile('file_siswa')) {

            $file = $request->file('file_siswa');
            $data = Excel::toArray([], $file);

            foreach ($data[0] as $row) {

                if ($row[0] == 'nama') continue;

                // 🔥 BUAT USER
                $user = User::firstOrCreate(
                    ['username' => $row[0]],
                    [
                        'password' => Hash::make('smktrisula'),
                        'role' => 'siswa'
                    ]
                );

                // 🔥 SIMPAN SISWA
                Siswa::create([
                    'user_id' => $user->id,
                    'id_kelas' => $kelas->id_kelas,
                    'nis' => $row[0],
                    'nama' => $row[1],
                    'jenis_kelamin' => $row[2] ?? null,
                    'nisn' => $row[3] ?? null, // ✅ TAMBAHAN
                ]);
            }
        }

        return redirect()->route('kelas.index')
            ->with('swal_success', 'Kelas & siswa berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::where('id_kelas', $id)->firstOrFail();

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'tingkat' => $request->tingkat,
        ]);

        if ($request->hasFile('file_siswa')) {

            Siswa::where('id_kelas', $kelas->id_kelas)->delete();

            $file = $request->file('file_siswa');
            $data = Excel::toArray([], $file);

            foreach ($data[0] as $row) {

                if ($row[0] == 'nama') continue;

                // 🔥 BUAT USER
                $user = User::firstOrCreate(
                    ['username' => $row[1]],
                    [
                        'password' => Hash::make('smktrisula'),
                        'role' => 'siswa'
                    ]
                );

                // 🔥 SIMPAN SISWA
                Siswa::create([
                    'user_id' => $user->id,
                    'id_kelas' => $kelas->id_kelas,
                    'nis' => $row[0],
                    'nama' => $row[1],
                    'jenis_kelamin' => $row[2] ?? null,
                    'nisn' => $row[3] ?? null, // ✅ TAMBAHAN
                ]);
            }
        }

        return back()->with('swal_success','Data kelas & siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        Kelas::findOrFail($id)->delete();
        return back()->with('swal_success','Data berhasil dihapus');
    }

    public function siswa($id)
    {
        $kelas = Kelas::with('siswa')->where('id_kelas', $id)->first();

        if (!$kelas) {
            return back()->with('swal_error', 'Kelas tidak ditemukan');
        }

        $siswa = $kelas->siswa;

        return view('admin.kelas.siswa', compact('kelas', 'siswa'));
    }
}