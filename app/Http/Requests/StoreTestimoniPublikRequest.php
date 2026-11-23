<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimoniPublikRequest extends FormRequest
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
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'perusahaan' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:50'],
            'bidang' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'jabatan.required' => 'Jabatan atau posisi wajib diisi.',
            'perusahaan.required' => 'Nama perusahaan / instansi wajib diisi.',
            'kategori.required' => 'Kategori kerja sama wajib dipilih.',
            'rating.required' => 'Penilaian bintang wajib dipilih.',
            'isi.required' => 'Pesan testimoni wajib diisi.',
            'isi.min' => 'Pesan testimoni minimal 10 karakter.',
            'isi.max' => 'Pesan testimoni maksimal 1000 karakter.',
        ];
    }
}
