<?php

namespace App\Http\Requests;

use App\Enums\ProgramJenis;
use App\Enums\ProgramStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgramKerjasamaRequest extends FormRequest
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
            'nama_program' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::enum(ProgramJenis::class)],
            'deskripsi' => ['required', 'string'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', Rule::enum(ProgramStatus::class)],
        ];
    }
}
