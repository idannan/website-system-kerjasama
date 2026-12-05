<?php

namespace Database\Factories;

use App\Enums\BeritaKategori;
use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Berita>
 */
class BeritaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->sentence(6);

        return [
            'user_id' => null,
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->randomNumber(4),
            'kategori' => fake()->randomElement(BeritaKategori::cases()),
            'ringkas' => fake()->paragraph(),
            'isi' => fake()->paragraphs(3, true),
            'poin' => [fake()->sentence(4), fake()->sentence(4)],
            'penulis' => fake()->name(),
            'foto' => null,
            'menit_baca' => fake()->numberBetween(2, 6),
            'is_published' => true,
            'published_at' => now(),
        ];
    }

    /**
     * Berita dalam status draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
