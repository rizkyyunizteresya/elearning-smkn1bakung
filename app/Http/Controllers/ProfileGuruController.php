<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileGuruController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 🔥 SESUAIKAN RELASI (guru)
        $guru = auth()->user()->guru;

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');
            $path = $file->store('foto_guru', 'public');

            $guru->update([
                'foto' => $path
            ]);
        }

        return back()->with('swal_success', 'Foto berhasil diupload');
    }
}