<?php

namespace App\Http\Controllers;

use App\Enums\BeritaKategori;
use App\Enums\LogAksi;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\UpdateBeritaRequest;
use App\Models\Berita;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Tampilkan daftar berita di dashboard admin.
     */
    public function index(Request $request): View
    {
        $query = Berita::query()->with('pembuat');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkas', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        if ($kategori = $request->string('kategori')->toString()) {
            $query->where('kategori', $kategori);
        }

        if ($status = $request->string('status')->toString()) {
            if ($status === 'published') {
                $query->where('is_published', true);
            } elseif ($status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $beritas = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Berita::count(),
            'published' => Berita::where('is_published', true)->count(),
            'draft' => Berita::where('is_published', false)->count(),
        ];

        return view('berita.index', [
            'beritas' => $beritas,
            'stats' => $stats,
            'search' => $search,
            'kategori' => $kategori,
            'status' => $status,
            'kategoris' => BeritaKategori::cases(),
        ]);
    }

    /**
     * Tampilkan form pembuatan berita baru.
     */
    public function create(): View
    {
        return view('berita.create', [
            'kategoris' => BeritaKategori::cases(),
        ]);
    }

    /**
     * Simpan berita baru ke database.
     */
    public function store(StoreBeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $slug = Str::slug($data['judul']);
        $originalSlug = $slug;
        $counter = 1;
        while (Berita::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }
        $data['slug'] = $slug;

        $data['user_id'] = $request->user()->id;
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? now() : null;

        if (! empty($data['poin'])) {
            $data['poin'] = array_values(array_filter(array_map('trim', $data['poin']), fn ($p) => $p !== ''));
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        $berita = Berita::create($data);

        $this->catat($request, LogAksi::Created, $berita, dataBaru: [
            'judul' => $berita->judul,
            'kategori' => $berita->kategori?->value ?? (string) $berita->kategori,
            'is_published' => $berita->is_published,
        ]);

        return redirect()->route('berita.index')
            ->with('success', "Berita \"{$berita->judul}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan form edit berita.
     */
    public function edit(Berita $berita): View
    {
        return view('berita.edit', [
            'berita' => $berita,
            'kategoris' => BeritaKategori::cases(),
        ]);
    }

    /**
     * Perbarui data berita.
     */
    public function update(UpdateBeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $request->validated();

        if ($data['judul'] !== $berita->judul) {
            $slug = Str::slug($data['judul']);
            $originalSlug = $slug;
            $counter = 1;
            while (Berita::where('slug', $slug)->where('id', '!=', $berita->id)->exists()) {
                $slug = "{$originalSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published'] && ! $berita->is_published) {
            $data['published_at'] = now();
        } elseif (! $data['is_published']) {
            $data['published_at'] = null;
        }

        if (isset($data['poin'])) {
            $data['poin'] = array_values(array_filter(array_map('trim', $data['poin']), fn ($p) => $p !== ''));
        }

        if ($request->hasFile('foto')) {
            if ($berita->foto) {
                Storage::disk('public')->delete($berita->foto);
            }
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        $dataLama = [
            'judul' => $berita->judul,
            'kategori' => $berita->kategori?->value ?? (string) $berita->kategori,
            'is_published' => $berita->is_published,
        ];

        $berita->update($data);

        $this->catat($request, LogAksi::Updated, $berita, dataLama: $dataLama, dataBaru: [
            'judul' => $berita->judul,
            'kategori' => $berita->kategori?->value ?? (string) $berita->kategori,
            'is_published' => $berita->is_published,
        ]);

        return redirect()->route('berita.index')
            ->with('success', "Berita \"{$berita->judul}\" berhasil diperbarui.");
    }

    /**
     * Hapus berita dari database.
     */
    public function destroy(Request $request, Berita $berita): RedirectResponse
    {
        $judul = $berita->judul;

        if ($berita->foto) {
            Storage::disk('public')->delete($berita->foto);
        }

        $this->catat($request, LogAksi::Deleted, $berita, dataLama: [
            'judul' => $berita->judul,
            'kategori' => $berita->kategori?->value ?? (string) $berita->kategori,
        ]);

        $berita->delete();

        return redirect()->route('berita.index')
            ->with('success', "Berita \"{$judul}\" berhasil dihapus.");
    }

    /**
     * Catat aktivitas ke audit trail.
     *
     * @param  array<string, mixed>|null  $dataLama
     * @param  array<string, mixed>|null  $dataBaru
     */
    private function catat(Request $request, LogAksi $aksi, Berita $berita, ?array $dataLama = null, ?array $dataBaru = null): void
    {
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => $aksi,
            'model_type' => Berita::class,
            'model_id' => $berita->id,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => $request->ip(),
        ]);
    }
}
