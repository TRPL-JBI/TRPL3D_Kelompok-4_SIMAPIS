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

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // Redirect langsung ke beranda role — TIDAK pakai intended()
        // intended() bisa menyebabkan redirect ke URL lama yang salah
        return redirect()->to($this->redirectByRole());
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