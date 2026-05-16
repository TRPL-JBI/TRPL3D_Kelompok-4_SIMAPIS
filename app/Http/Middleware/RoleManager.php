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

        $authUserRole = Auth::user()->role;

        // Cek apakah role user saat ini sama dengan role yang dibutuhkan route
        if ($authUserRole == $role) {
            return $next($request);
        }

        // Jika tidak sesuai, arahkan ke dashboard masing-masing atau abort
        return match ($authUserRole) {
            'admin' => redirect()->route('admin.beranda'),
            'guru' => redirect()->route('guru.beranda'),
            'kepsek' => redirect()->route('kepsek.beranda'),
            'siswa' => redirect()->route('siswa.beranda'),
            default => redirect()->route('login'),
        };
    }
}