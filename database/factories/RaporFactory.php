<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RaporFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'semester' => fake()->randomElement(['Ganjil', 'Genap']),
            'kelas' => fake()->randomElement(['I (Satu)', 'II (Dua)', 'III (Tiga)', 'IV (Empat)', 'V (Lima)', 'VI (Enam)']),
            'tahun_ajaran' => '2025/2026',
            'rata_rata_nilai' => fake()->randomFloat(2, 50, 100),
            'rapor_path' => 'rapor/test.pdf',
        ];
    }
}
