<?php

namespace App\Http\Controllers;

use App\Enums\LogAksi;
use App\Http\Requests\StoreDokumenRequest;
use App\Models\Dokumen;
use App\Models\LogAktivitas;
use App\Models\Mou;
use App\Models\Perusahaan;
use App\Models\Rekrutmen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    /**
     * Disk privat tempat dokumen disimpan (tidak dapat diakses publik langsung).
     */
    private const DISK = 'local';

    /**
     * Daftar dokumen dengan pencarian dan filter jenis.
     */
    public function index(Request $request): View
    {
        $query = Dokumen::query()->with(['dokumentable', 'pengunggah']);

        if ($search = $request->string('search')->toString()) {
            $query->where('nama_dokumen', 'like', "%{$search}%");
        }

        $jenis = $request->string('jenis')->toString();
        if ($jenis !== '' && isset(StoreDokumenRequest::JENIS[$jenis])) {
            $query->where('dokumentable_type', StoreDokumenRequest::JENIS[$jenis]);
        } else {
            $jenis = '';
        }

        $dokumens = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Dokumen::count(),
            'perusahaan' => Dokumen::where('dokumentable_type', Perusahaan::class)->count(),
            'mou' => Dokumen::where('dokumentable_type', Mou::class)->count(),
            'rekrutmen' => Dokumen::where('dokumentable_type', Rekrutmen::class)->count(),
        ];

        $pilihanObjek = [
            'perusahaan' => Perusahaan::query()->orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan'])
                ->map(fn (Perusahaan $p): array => ['id' => $p->id, 'label' => $p->nama_perusahaan])->all(),
            'mou' => Mou::query()->orderBy('nomor_mou')->get(['id', 'nomor_mou', 'judul'])
                ->map(fn (Mou $m): array => ['id' => $m->id, 'label' => $m->nomor_mou.' — '.$m->judul])->all(),
            'rekrutmen' => Rekrutmen::query()->orderBy('judul_lowongan')->get(['id', 'judul_lowongan'])
                ->map(fn (Rekrutmen $r): array => ['id' => $r->id, 'label' => $r->judul_lowongan])->all(),
        ];

        return view('dokumen.index', [
            'dokumens' => $dokumens,
            'stats' => $stats,
            'pilihanObjek' => $pilihanObjek,
            'search' => $search,
            'jenis' => $jenis,
        ]);
    }

    /**
     * Unggah dokumen baru dan kaitkan ke perusahaan / MoU / rekrutmen.
     */
    public function store(StoreDokumenRequest $request): RedirectResponse
    {
        $file = $request->file('file');

        $dokumen = Dokumen::create([
            'dokumentable_type' => $request->kelasObjek(),
            'dokumentable_id' => $request->integer('objek_id'),
            'nama_dokumen' => $request->validated('nama_dokumen'),
            'file_path' => $file->store('dokumen', self::DISK),
            'tipe_file' => strtolower($file->getClientOriginalExtension()),
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        $this->catat($request, LogAksi::Created, $dokumen, dataBaru: [
            'nama_dokumen' => $dokumen->nama_dokumen,
            'tipe_file' => $dokumen->tipe_file,
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diunggah.');
    }

    /**
     * Unduh berkas dokumen.
     */
    public function unduh(Dokumen $dokumen): StreamedResponse|RedirectResponse
    {
        if (! Storage::disk(self::DISK)->exists($dokumen->file_path)) {
            return back()->with('error', 'Berkas dokumen tidak ditemukan di penyimpanan.');
        }

        $nama = Str::slug($dokumen->nama_dokumen) ?: 'dokumen';

        return Storage::disk(self::DISK)->download($dokumen->file_path, $nama.'.'.$dokumen->tipe_file);
    }

    /**
     * Hapus dokumen beserta berkasnya.
     */
    public function destroy(Request $request, Dokumen $dokumen): RedirectResponse
    {
        Storage::disk(self::DISK)->delete($dokumen->file_path);

        $this->catat($request, LogAksi::Deleted, $dokumen, dataLama: [
            'nama_dokumen' => $dokumen->nama_dokumen,
            'tipe_file' => $dokumen->tipe_file,
        ]);

        $dokumen->delete();

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Catat aktivitas ke audit trail.
     *
     * @param  array<string, mixed>|null  $dataLama
     * @param  array<string, mixed>|null  $dataBaru
     */
    private function catat(Request $request, LogAksi $aksi, Dokumen $dokumen, ?array $dataLama = null, ?array $dataBaru = null): void
    {
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => $aksi,
            'model_type' => Dokumen::class,
            'model_id' => $dokumen->id,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => $request->ip(),
        ]);
    }
}
