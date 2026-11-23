<?php

namespace App\Http\Requests;

use App\Enums\MouStatus;
use App\Models\Perusahaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMouRequest extends FormRequest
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
            'perusahaan_id' => ['required', 'integer', Rule::exists(Perusahaan::class, 'id')],
            'nomor_mou' => ['required', 'string', 'max:100', 'unique:mou,nomor_mou'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_berakhir' => ['required', 'date', 'after:tanggal_mulai'],
            'status' => ['required', Rule::enum(MouStatus::class)],
            'catatan' => ['nullable', 'string'],
        ];
    }
}
