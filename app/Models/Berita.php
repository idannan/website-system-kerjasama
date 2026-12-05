<?php

namespace App\Models;

use App\Enums\BeritaKategori;
use Database\Factories\BeritaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'judul',
    'slug',
    'kategori',
    'ringkas',
    'isi',
    'poin',
    'penulis',
    'foto',
    'menit_baca',
    'is_published',
    'published_at',
])]
class Berita extends Model
{
    /** @use HasFactory<BeritaFactory> */
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'berita';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kategori' => BeritaKategori::class,
            'poin' => 'array',
            'menit_baca' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * User pembuat berita.
     *
     * @return BelongsTo<User, $this>
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope untuk berita yang dipublikasikan.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Ikon FontAwesome berdasarkan kategori.
     */
    public function ikon(): string
    {
        return $this->kategori instanceof BeritaKategori ? $this->kategori->ikon() : 'fa-newspaper';
    }
}
