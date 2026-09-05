<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends ApiController
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial yang diberikan tidak cocok dengan data kami.'],
            ]);
        }

        $deviceName = $credentials['device_name'] ?? ($request->userAgent() ?: 'mobile');
        $token = $user->createToken($deviceName)->plainTextToken;

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->userPayload($user),
        ], 'Login berhasil.', 200);
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success($this->userPayload($request->user()), 'Data pengguna berhasil diambil.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'Logout berhasil.');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return $this->success(null, 'Semua sesi berhasil ditutup.');
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password saat ini tidak sesuai.'],
            ]);
        }

        $user->update(['password' => Hash::make($validated['new_password'])]);

        $user->tokens()->delete();

        return $this->success(null, 'Password berhasil diubah. Silakan login kembali.', 200);
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'nomor_identitas' => $user->nomor_identitas,
            'nama' => $user->nama,
            'email' => $user->email,
            'tempat_lahir' => $user->tempat_lahir,
            'tanggal_lahir' => $user->tanggal_lahir?->format('Y-m-d'),
            'agama' => $user->agama,
            'jenis_kelamin' => $user->jenis_kelamin,
            'kelas' => $user->kelas,
            'no_telepon' => $user->no_telepon,
            'alamat' => $user->alamat,
            'role' => $user->role,
        ];
    }
}
