<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

// Cek apakah user memiliki role yang dibutuhkan route (via pivot role_user)
        if (Auth::user()->hasRole($role)) {
            return $next($request);
        }
        // Jika tidak sesuai, arahkan ke dashboard masing-masing atau abort
        $authUserRole = Auth::user()->role;
        return match ($authUserRole) {
            'admin' => redirect()->route('admin.beranda'),
            'guru' => redirect()->route('guru.beranda'),
            'kepsek' => redirect()->route('kepsek.beranda'),
            'siswa' => redirect()->route('siswa.beranda'),
            default => redirect()->route('login'),
        };
    }
}