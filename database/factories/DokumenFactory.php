<?php

namespace Database\Factories;

use App\Models\Dokumen;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dokumen>
 */
class DokumenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dokumentable_type' => Perusahaan::class,
            'dokumentable_id' => Perusahaan::factory(),
            'nama_dokumen' => fake()->sentence(3),
            'file_path' => 'dokumen/'.fake()->uuid().'.pdf',
            'tipe_file' => 'pdf',
            'file_size' => fake()->numberBetween(20_000, 5_000_000),
            'uploaded_by' => User::factory()->staff(),
        ];
    }
}
