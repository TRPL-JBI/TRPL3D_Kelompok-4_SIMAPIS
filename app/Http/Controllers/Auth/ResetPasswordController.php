<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    /**
     * Menampilkan halaman form input password baru.
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * Memproses update password baru ke database.
     */
    public function reset(Request $request)
    {
        // Validasi input form
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Proses reset password melalui fitur bawaan Laravel
        $response = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();
            }
        );

        // Jika berhasil diubah di database
        if ($response == Password::PASSWORD_RESET) {
            // Alihkan ke halaman login dengan notifikasi sukses
            return redirect()->route('login')->with('status', 'Password berhasil di-reset. Silakan login dengan password baru Anda.');
        }

        // Jika gagal (misal token kadaluwarsa atau password tidak cocok)
        return back()->withErrors(['email' => 'Gagal mereset password. Pastikan konfirmasi password sama dengan password baru dan link masih berlaku.']);
    }
}
