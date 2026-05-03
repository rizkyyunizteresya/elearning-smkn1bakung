<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileSiswaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $siswa = auth()->user()->siswa;

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');
            $path = $file->store('foto_siswa', 'public');

            $siswa->update([
                'foto' => $path
            ]);
        }

        return back()->with('swal_success', 'Foto berhasil diupload');
    }
}