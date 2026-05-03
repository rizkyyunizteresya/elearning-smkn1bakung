<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // ❌ belum login
        if (!Auth::check()) { 
            return redirect('/login');
        }

        // 🔒 cek role
        if (!in_array(Auth::user()->role, $roles)) {
            return redirect('/login')->with('error', 'Akses ditolak!');
        }

        return $next($request); 
    }
}