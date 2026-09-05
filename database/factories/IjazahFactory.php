<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IjazahFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nis' => (string) fake()->unique()->numerify('#####'),
            'nomor_ijazah' => 'DN-'.fake()->unique()->numerify('####-###'),
            'npsn' => (string) fake()->numerify('#######'),
            'tahun_lulus' => (string) fake()->year(),
            'file_path' => 'ijazah/test.pdf',
        ];
    }
}
