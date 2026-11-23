<?php

namespace App\Models;

use Database\Factories\DokumenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Number;

/**
 * Dokumen pendukung (polymorphic) untuk MoU, perusahaan, atau rekrutmen.
 */
#[Fillable([
    'dokumentable_type',
    'dokumentable_id',
    'nama_dokumen',
    'file_path',
    'tipe_file',
    'file_size',
    'uploaded_by',
])]
class Dokumen extends Model
{
    /** @use HasFactory<DokumenFactory> */
    use HasFactory;

    /**
     * Nama tabel dokumen.
     *
     * @var string
     */
    protected $table = 'dokumen';

    /**
     * Model yang menaungi dokumen ini (MoU / Perusahaan / Rekrutmen).
     *
     * @return MorphTo<Model, $this>
     */
    public function dokumentable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * User yang mengunggah dokumen.
     *
     * @return BelongsTo<User, $this>
     */
    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Ukuran file dalam format mudah dibaca (mis. "2 MB").
     */
    public function ukuranTerformat(): string
    {
        return Number::fileSize((int) $this->file_size, precision: 1);
    }

    /**
     * Label jenis objek yang menaungi dokumen (Perusahaan / MoU / Rekrutmen).
     */
    public function jenisObjekLabel(): string
    {
        return match ($this->dokumentable_type) {
            Perusahaan::class => 'Perusahaan',
            Mou::class => 'MoU',
            Rekrutmen::class => 'Rekrutmen',
            default => 'Lainnya',
        };
    }

    /**
     * Nama objek yang menaungi dokumen, atau "—" bila objek sudah dihapus.
     */
    public function namaObjek(): string
    {
        $objek = $this->dokumentable;

        return match (true) {
            $objek instanceof Perusahaan => $objek->nama_perusahaan,
            $objek instanceof Mou => $objek->nomor_mou.' — '.$objek->judul,
            $objek instanceof Rekrutmen => $objek->judul_lowongan,
            default => '—',
        };
    }

    /**
     * Ikon Font Awesome berdasarkan tipe file.
     */
    public function ikon(): string
    {
        return match (strtolower($this->tipe_file)) {
            'pdf' => 'fa-solid fa-file-pdf text-red-500',
            'doc', 'docx' => 'fa-solid fa-file-word text-blue-600',
            'xls', 'xlsx' => 'fa-solid fa-file-excel text-emerald-600',
            'png', 'jpg', 'jpeg' => 'fa-solid fa-file-image text-amber-500',
            default => 'fa-solid fa-file text-ink/40',
        };
    }
}
