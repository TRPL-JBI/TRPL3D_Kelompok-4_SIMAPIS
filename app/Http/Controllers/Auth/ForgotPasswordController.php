<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Menampilkan halaman form input email (forgot password).
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Memproses validasi email dan mengirimkan tautan reset password.
     */
    public function sendResetLinkEmail(Request $request)
    {
        // 1. Validasi input: wajib diisi dan harus berformat email
        $request->validate(
            [
                'email' => 'required|email',
            ],
            [
                'email.required' => 'Kolom email wajib diisi.',
                'email.email' => 'Format email yang Anda masukkan tidak valid.',
            ]
        );

        // 2. Mengirimkan tautan reset ke email menggunakan fitur Broker bawaan Laravel
        // Laravel otomatis memeriksa tabel 'users' untuk mencocokkan email ini.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // 3. Jika email terdaftar dan token berhasil dikirim ke inbox
        if ($status === Password::RESET_LINK_SENT) {
            // Langsung alihkan user ke halaman verify-email sesuai alur tokomu
            return redirect()->route('password.verify_notice')
                ->with('status', __($status));
        }

        // 4. Jika email tidak ditemukan di database atau gagal mengirim
        return back()->withErrors(
            ['email' => 'Email yang Anda masukkan tidak terdaftar dalam sistem kami.']
        )->withInput($request->only('email'));
    }
}