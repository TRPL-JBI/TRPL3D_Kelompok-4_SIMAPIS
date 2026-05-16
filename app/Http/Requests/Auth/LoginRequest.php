<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Field 'email' di form login kita, nilainya bisa berupa
            // nomor_identitas (NISN/NIP) atau email — disesuaikan dengan
            // kolom 'email' di tabel users yang sudah ada.
            // Jika Anda ingin login via nomor_identitas, ganti ke 'nomor_identitas'.
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];
    }

    /**
     * Proses autentikasi.
     * Mencoba login via kolom 'email' terlebih dahulu.
     * Jika gagal, coba via kolom 'nomor_identitas'.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = [
            'email'    => $this->string('email'),
            'password' => $this->string('password'),
        ];

        // Coba login via email
        $authenticated = Auth::attempt($credentials, $this->boolean('remember'));

        // Jika gagal, coba login via nomor_identitas (NISN/NIP)
        if (!$authenticated) {
            $authenticated = Auth::attempt([
                'nomor_identitas' => $this->string('email'),
                'password'        => $this->string('password'),
            ], $this->boolean('remember'));
        }

        if (!$authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('Username/email atau password yang Anda masukkan salah.'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }
}