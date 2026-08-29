<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrestasiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_prestasi' => fake()->sentence(3),
            'tingkat' => fake()->randomElement(['Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional']),
            'kategori' => fake()->randomElement(['Akademik', 'Non-Akademik']),
            'tanggal_diperoleh' => fake()->date('Y-m-d', 'now'),
            'tahun_ajaran' => '2025/2026',
            'file_path' => 'prestasi/test.jpg',
        ];
    }
}
