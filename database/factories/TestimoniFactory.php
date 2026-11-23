<?php

namespace Database\Factories;

use App\Enums\TestimoniStatus;
use App\Models\Testimoni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimoni>
 */
class TestimoniFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'jabatan' => fake()->jobTitle(),
            'perusahaan' => fake()->company(),
            'kategori' => fake()->randomElement(['Prakerin', 'Rekrutmen', 'Kelas Industri', 'Guru Tamu']),
            'bidang' => fake()->randomElement(['Teknik Kendaraan Ringan', 'Rekayasa Perangkat Lunak', 'Teknik Jaringan Komputer']),
            'isi' => fake()->paragraph(),
            'rating' => fake()->numberBetween(4, 5),
            'status' => TestimoniStatus::Approved,
            'is_highlight' => false,
        ];
    }

    /**
     * Status pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TestimoniStatus::Pending,
        ]);
    }

    /**
     * Status ditolak.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TestimoniStatus::Rejected,
        ]);
    }

    /**
     * Highlight sebagai testimoni utama.
     */
    public function highlight(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_highlight' => true,
            'status' => TestimoniStatus::Approved,
        ]);
    }
}
