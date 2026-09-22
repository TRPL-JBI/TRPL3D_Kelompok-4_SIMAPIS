<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar akun berdasarkan kelompok role (sub-menu)
     * URL Contoh: /users?role=guru atau /users?role=siswa
     */
    public function index(Request $request): View
    {
        // Ambil input parameter 'role' dari URL, default-nya ke 'admin' jika tidak diisi
        $role = $request->query('role', 'admin');

        // Validasi agar parameter role yang dimasukkan via URL tidak sembarangan
        if (!in_array($role, ['admin', 'guru', 'kepsek', 'siswa'])) {
            abort(404);
        }

        // Pemetaan parameter URL (kepsek) → nilai role DB (kepala sekolah)
        $dbRole = $role === 'kepsek' ? 'kepala sekolah' : $role;

        // Ambil data user yang memiliki role tersebut (via pivot role_user)
        $users = User::whereHas('roles', fn ($q) => $q->where('kode', $dbRole))
            ->orderBy('nama')
            ->get();

        // Mengembalikan view secara dinamis, contoh: akun.guru.index atau akun.siswa.index
        return view("akun.{$role}.index", compact('users', 'role'));
    }

    /**
     * Menampilkan form input akun baru berdasarkan role halaman yang sedang dibuka
     */
    public function create(Request $request): View
    {
        $role = $request->query('role', 'admin');

        if (!in_array($role, ['admin', 'guru', 'kepsek', 'siswa'])) {
            abort(404);
        }

        return view("akun.{$role}.create", compact('role'));
    }

    /**
     * Menyimpan data akun baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_identitas' => 'required|string|max:50|unique:users,nomor_identitas',
            'nama'            => 'required|string|max:255',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'agama'           => 'required|string|max:30',
            'jenis_kelamin'   => ['required', Rule::in(['L', 'P'])],
            'kelas'           => ['nullable', 'required_if:role,siswa', Rule::in(['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'])],
            'email'           => 'required|string|email|max:255|unique:users,email',
            'password'        => 'required|string|min:8',
            'role'            => ['required', Rule::in(['admin', 'siswa', 'guru', 'kepala sekolah'])],
            'roles'           => ['nullable', 'array'],
            'roles.*'         => ['nullable', Rule::in(['admin', 'siswa', 'guru', 'kepala sekolah'])],
        ]);

        $user = User::create(Arr::except($validated, ['roles']));

        // Peran = role utama + peran tambahan (deduplikasi)
        $roleCodes = array_values(array_unique(array_merge([$validated['role']], $validated['roles'] ?? [])));
        $user->assignRoles($roleCodes);

        // Cari tahu folder pasca redirect berdasarkan data role utama yang baru disimpan
        $targetRole = $validated['role'] === 'kepala sekolah' ? 'kepsek' : $validated['role'];

        return redirect()->route('users.index', ['role' => $targetRole])
            ->with('status', 'Akun baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit berdasarkan ID user
     */
    public function edit(string $id): View
    {
        $user = User::findOrFail($id);
        
        // Tentukan folder view berdasarkan role user tersebut
        $role = $user->role === 'kepala sekolah' ? 'kepsek' : $user->role;

        return view("akun.{$role}.edit", compact('user', 'role'));
    }

    /**
     * Menyimpan perubahan data edit
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nomor_identitas' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'nama'            => 'required|string|max:255',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'agama'           => 'required|string|max:30',
            'jenis_kelamin'   => ['required', Rule::in(['L', 'P'])],
            'kelas'           => ['nullable', 'required_if:role,siswa', Rule::in(['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)'])],
            'email'           => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password'        => 'nullable|string|min:8',
            'role'            => ['required', Rule::in(['admin', 'siswa', 'guru', 'kepala sekolah'])],
            'roles'           => ['nullable', 'array'],
            'roles.*'         => ['nullable', Rule::in(['admin', 'siswa', 'guru', 'kepala sekolah'])],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update(Arr::except($validated, ['roles']));

        // Peran = role utama + peran tambahan (deduplikasi)
        $roleCodes = array_values(array_unique(array_merge([$validated['role']], $validated['roles'] ?? [])));
        $user->assignRoles($roleCodes);
        
        $targetRole = $user->role === 'kepala sekolah' ? 'kepsek' : $user->role;

        return redirect()->route('users.index', ['role' => $targetRole])
            ->with('status', 'Data akun berhasil diperbarui!');
    }

    /**
     * Menghapus akun pengguna
     */
    public function destroy(string $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $targetRole = $user->role === 'kepala sekolah' ? 'kepsek' : $user->role;
        
        $user->delete();

        return redirect()->route('users.index', ['role' => $targetRole])
            ->with('status', 'Akun berhasil dihapus.');
    }
}