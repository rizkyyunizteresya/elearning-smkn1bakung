<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 🔐 TAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // 🔐 PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role' => 'required'
        ]);

        // 🔍 CARI USER
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan');
        }

        // 🔐 CEK PASSWORD
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // 🔒 CEK ROLE
        if ($user->role !== $request->role) {
            return back()->with('error', 'Role tidak sesuai');
        }

        // ✅ LOGINKAN USER
        Auth::login($user);

        // 🔥 REDIRECT SESUAI ROLE
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'guru':
                return redirect()->route('guru.dashboard'); // pastikan route ada

            case 'siswa':
                return redirect()->route('siswa.dashboard'); // pastikan route ada

            default:
                Auth::logout();
                return redirect('/login')->with('error', 'Role tidak dikenali');
        }
    }

    // 🔓 LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    // AuthController.php
public function showLoginForm()
{
    $adminWa = config('contact.admin_whatsapp'); 
    // atau langsung: env('ADMIN_WHATSAPP')
    
    return view('auth.login', compact('adminWa'));
}

}

