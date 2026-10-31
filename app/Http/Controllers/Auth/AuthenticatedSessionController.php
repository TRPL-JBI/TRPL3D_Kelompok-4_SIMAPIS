<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $request->authenticate();
        $request->session()->regenerate();
        $user = Auth::user();

        // Redireksi sesuai role pengujian SIMAPIS
        return match ($user->role) {
            'admin'          => redirect()->intended('/admin/dashboard'),
            'guru'           => redirect()->intended('/guru/dashboard'),
            'kepala sekolah' => redirect()->intended('/kepala-sekolah/dashboard'),
            'siswa'          => redirect()->intended('/siswa/dashboard'),
            default          => redirect()->intended('/dashboard'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectByRole(): string
    {
        return match (Auth::user()->role) {
            'admin'          => route('admin.dashboard'),
            'guru'           => route('guru.dashboard'),
            'siswa'          => route('siswa.dashboard'),
            'kepala sekolah' => route('kepsek.dashboard'),
            default          => route('login'),
        };
    }
}