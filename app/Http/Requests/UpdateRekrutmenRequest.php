<?php

namespace App\Http\Requests;

use App\Enums\RekrutmenJenis;
use App\Enums\RekrutmenStatus;
use App\Models\Perusahaan;
use App\Models\ProgramKerjasama;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRekrutmenRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $rekrutmen = $this->route('rekrutmen');

        if ($user && $user->isIndustri()) {
            return $rekrutmen && $rekrutmen->perusahaan_id === $user->perusahaan_id;
        }

        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $user = $this->user();
        $isIndustri = $user?->isIndustri();

        return [
            'perusahaan_id' => $isIndustri
                ? ['nullable', 'integer']
                : ['required', 'integer', Rule::exists(Perusahaan::class, 'id')],
            'program_kerjasama_id' => ['nullable', 'integer', Rule::exists(ProgramKerjasama::class, 'id')],
            'judul_lowongan' => ['required', 'string', 'max:255'],
            'jenis_kerja' => ['required', Rule::enum(RekrutmenJenis::class)],
            'lokasi_kerja' => ['required', 'string', 'max:255'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'batas_pendaftaran' => ['required', 'date'],
            'status' => ['required', Rule::enum(RekrutmenStatus::class)],
            'deskripsi_pekerjaan' => ['required', 'string'],
            'persyaratan' => ['required', 'string'],
            'link_gform' => ['nullable', 'url', 'max:500'],
        ];
    }
}
