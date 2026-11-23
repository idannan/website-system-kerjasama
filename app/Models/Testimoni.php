<?php

namespace App\Models;

use App\Enums\TestimoniStatus;
use Database\Factories\TestimoniFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama',
    'jabatan',
    'perusahaan',
    'kategori',
    'bidang',
    'isi',
    'rating',
    'status',
    'is_highlight',
])]
class Testimoni extends Model
{
    /** @use HasFactory<TestimoniFactory> */
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'testimoni';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'status' => TestimoniStatus::class,
            'is_highlight' => 'boolean',
        ];
    }
}
