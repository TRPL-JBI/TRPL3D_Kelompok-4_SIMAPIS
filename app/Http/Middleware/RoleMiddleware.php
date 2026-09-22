<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Cek apakah user yang login memiliki role yang diizinkan.
     *
     * Cara pakai di route:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,guru')          ← multi-role dipisah koma
     *   ->middleware('role:admin,kepala sekolah') ← nama role dengan spasi juga didukung
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Cek apakah role user ada di daftar role yang diizinkan (via pivot role_user + fallback kolom legacy)
        if (! $user->hasRole($roles)) {
            // Sudah login tapi role tidak sesuai → 403 Forbidden
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}