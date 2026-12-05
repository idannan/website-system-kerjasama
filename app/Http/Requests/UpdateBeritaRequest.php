<?php

namespace App\Http\Requests;

use App\Enums\BeritaKategori;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBeritaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::enum(BeritaKategori::class)],
            'ringkas' => ['required', 'string', 'max:500'],
            'isi' => ['nullable', 'string'],
            'poin' => ['nullable', 'array'],
            'poin.*' => ['nullable', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:100'],
            'menit_baca' => ['required', 'integer', 'min:1', 'max:60'],
            'is_published' => ['boolean'],
            'foto' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }
}
