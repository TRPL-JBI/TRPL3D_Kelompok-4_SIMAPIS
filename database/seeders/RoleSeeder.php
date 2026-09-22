<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed peran default SIMAPIS.
     */
    public function run(): void
    {
        $roles = [
            'admin'            => 'Administrator',
            'guru'             => 'Guru',
            'siswa'            => 'Siswa',
            'kepala sekolah'   => 'Kepala Sekolah',
        ];

        foreach ($roles as $kode => $label) {
            Role::updateOrCreate(['kode' => $kode], ['label' => $label]);
        }
    }
}