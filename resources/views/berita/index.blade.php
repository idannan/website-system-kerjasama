<x-app-layout>
    <x-slot name="title">Berita & Kegiatan</x-slot>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-xl font-bold text-ink">Manajemen Berita & Kegiatan</h1>
                <p class="mt-1 text-sm text-ink/60">Kelola artikel, dokumentasi MoU, prakerin, dan rekrutmen.</p>
            </div>
            <a href="{{ route('berita.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                <i class="fa-solid fa-plus"></i> Tambah Berita
            </a>
        </div>

        {{-- Stat chips --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl bg-paper px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">Total Berita</p>
                <p class="mt-1 font-heading text-2xl font-bold text-ink">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Diterbitkan</p>
                <p class="mt-1 font-heading text-2xl font-bold text-emerald-700">{{ $stats['published'] }}</p>
            </div>
            <div class="rounded-xl bg-amber-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-600">Draft</p>
                <p class="mt-1 font-heading text-2xl font-bold text-amber-700">{{ $stats['draft'] }}</p>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('berita.index') }}" class="mt-5 grid gap-3 sm:grid-cols-[1.5fr_1fr_1fr_auto]">
            <label class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-sm text-ink/40"></i>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari judul, penulis, atau isi"
                       class="w-full rounded-xl border border-black/10 bg-white py-2.5 pl-9 pr-4 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            </label>
            <select name="kategori" class="rounded-xl border border-black/10 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->value }}" @selected($kategori === $k->value)>{{ $k->label() }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border border-black/10 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary">
                <option value="">Semua status</option>
                <option value="published" @selected($status === 'published')>Diterbitkan</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
            <button type="submit"
                    class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                Filter
            </button>
        </form>

        @if ($beritas->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-black/10 bg-white/60 p-10 text-center">
                <i class="fa-solid fa-newspaper text-3xl text-ink/30"></i>
                <p class="mt-3 font-heading font-semibold text-ink/70">
                    {{ $search || $kategori || $status ? 'Tidak ada berita yang cocok dengan filter.' : 'Belum ada data berita.' }}
                </p>
                <p class="mt-1 text-sm text-ink/50">
                    {{ $search || $kategori || $status ? 'Coba ubah kata kunci atau filter pencarian Anda.' : 'Tuliskan berita pertama sekarang.' }}
                </p>
                @unless ($search || $kategori || $status)
                    <a href="{{ route('berita.create') }}"
                       class="mt-4 inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                        <i class="fa-solid fa-plus"></i> Tambah Berita
                    </a>
                @endunless
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-xl border border-black/5">
                <table class="min-w-full divide-y divide-black/5 text-sm">
                    <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                        <tr>
                            <th class="px-4 py-3 text-start">Berita</th>
                            <th class="px-4 py-3 text-start">Kategori</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-start">Tanggal</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5 bg-white">
                        @foreach ($beritas as $item)
                            <tr class="hover:bg-paper/60">
                                <td class="px-4 py-3 max-w-md">
                                    <div class="flex items-start gap-3">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}"
                                                 class="h-12 w-16 shrink-0 rounded-lg object-cover">
                                        @else
                                            <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                                <i class="fa-solid {{ $item->ikon() }} text-lg"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-ink line-clamp-1">{{ $item->judul }}</p>
                                            <p class="text-xs text-ink/50 line-clamp-1 mt-0.5">{{ $item->ringkas }}</p>
                                            <p class="text-[11px] text-ink/40 mt-1">
                                                <i class="fa-solid fa-user-pen me-1"></i>{{ $item->penulis }} · {{ $item->menit_baca }} mnt baca
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">
                                        <i class="fa-solid {{ $item->ikon() }} text-[10px]"></i>
                                        {{ $item->kategori->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if ($item->is_published)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            Diterbitkan
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-ink/60 whitespace-nowrap">
                                    {{ $item->published_at ? $item->published_at->translatedFormat('d M Y, H:i') : ($item->created_at ? $item->created_at->translatedFormat('d M Y') : '—') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('berita.detail', $item->slug) }}" target="_blank"
                                           class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-emerald-600"
                                           title="Lihat Berita" aria-label="Lihat Berita">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('berita.edit', $item) }}"
                                           class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-primary"
                                           title="Ubah" aria-label="Ubah">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('berita.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus berita ini? Tindakan tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-red-600"
                                                    title="Hapus" aria-label="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-5">
            {{ $beritas->links() }}
        </div>
    </div>
</x-app-layout>
