<?php

namespace App\Http\Requests;

use App\Models\Mou;
use App\Models\Perusahaan;
use App\Models\Rekrutmen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDokumenRequest extends FormRequest
{
    /**
     * Pemetaan jenis objek (input form) ke kelas model.
     *
     * @var array<string, class-string>
     */
    public const JENIS = [
        'perusahaan' => Perusahaan::class,
        'mou' => Mou::class,
        'rekrutmen' => Rekrutmen::class,
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $kelas = self::JENIS[$this->input('jenis')] ?? null;

        return [
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::in(array_keys(self::JENIS))],
            'objek_id' => [
                'required',
                'integer',
                $kelas ? Rule::exists((new $kelas)->getTable(), 'id') : 'prohibited',
            ],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'file.mimes' => 'Format file harus PDF, Word, Excel, atau gambar (PNG/JPG).',
            'objek_id.exists' => 'Data yang dipilih tidak ditemukan.',
            'objek_id.prohibited' => 'Pilih jenis dokumen yang valid terlebih dahulu.',
        ];
    }

    /**
     * Kelas model target berdasarkan jenis yang dipilih.
     *
     * @return class-string
     */
    public function kelasObjek(): string
    {
        return self::JENIS[$this->validated('jenis')];
    }
}
