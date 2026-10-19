<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TahunAjaranFactory extends Factory
{
    public function definition(): array
    {
        $awal = (int) fake()->unique()->year();
        $semester = fake()->randomElement(['Ganjil', 'Genap']);

        return [
            'tahun_awal' => (string) $awal,
            'tahun_akhir' => (string) ($awal + 1),
            'semester' => $semester,
            'is_active' => false,
        ];
    }

    public function aktif(): static
    {
        return $this->state(fn () => ['is_active' => true]);
    }
}
