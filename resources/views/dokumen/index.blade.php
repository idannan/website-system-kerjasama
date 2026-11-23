<x-app-layout>
    <x-slot name="title">Dokumen</x-slot>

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

    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]"
         x-data="{
             buka: {{ $errors->any() ? 'true' : 'false' }},
             jenis: @js(old('jenis', 'perusahaan')),
             objek: @js(old('objek_id', '')),
             pilihan: @js($pilihanObjek),
             namaBerkas: '',
         }">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-xl font-bold text-ink">Manajemen Dokumen</h1>
                <p class="mt-1 text-sm text-ink/60">Arsip berkas pendukung perusahaan mitra, MoU, dan rekrutmen.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('template.kelola') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-black/10 px-4 py-2.5 text-sm font-semibold text-ink/70 transition hover:border-primary hover:text-primary">
                    <i class="fa-solid fa-file-lines"></i> Template Dokumen
                </a>
                <button type="button" @click="buka = ! buka"
                        class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Unggah Dokumen
                </button>
            </div>
        </div>

        {{-- Form unggah --}}
        <form method="POST" action="{{ route('dokumen.store') }}" enctype="multipart/form-data"
              x-show="buka" x-cloak x-transition
              class="mt-5 grid gap-4 rounded-xl border border-primary/15 bg-primary/5 p-5 sm:grid-cols-2">
            @csrf

            <div class="sm:col-span-2">
                <x-input-label for="nama_dokumen" value="Nama Dokumen" />
                <x-text-input id="nama_dokumen" name="nama_dokumen" type="text" class="mt-1 block w-full"
                              :value="old('nama_dokumen')" placeholder="Contoh: Surat Perjanjian PKL 2026" required />
                <x-input-error :messages="$errors->get('nama_dokumen')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="jenis" value="Terkait dengan" />
                <select id="jenis" name="jenis" x-model="jenis" @change="objek = ''"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                    <option value="perusahaan">Perusahaan Mitra</option>
                    <option value="mou">MoU</option>
                    <option value="rekrutmen">Rekrutmen</option>
                </select>
                <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="objek_id" value="Pilih Data" />
                <select id="objek_id" name="objek_id" x-model="objek" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                    <option value="">— Pilih —</option>
                    <template x-for="item in pilihan[jenis]" :key="item.id">
                        <option :value="item.id" x-text="item.label" :selected="String(item.id) === String(objek)"></option>
                    </template>
                </select>
                <p x-show="pilihan[jenis].length === 0" class="mt-1 text-xs text-amber-600">Belum ada data untuk jenis ini.</p>
                <x-input-error :messages="$errors->get('objek_id')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="file" value="Berkas" />
                <input id="file" name="file" type="file" required
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg"
                       @change="namaBerkas = $event.target.files[0]?.name ?? ''"
                       class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-sm file:me-3 file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-primary-dark">
                <p class="mt-1 text-xs text-ink/50">PDF, Word, Excel, atau gambar (PNG/JPG). Maksimal 10 MB.</p>
                <x-input-error :messages="$errors->get('file')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-2 sm:col-span-2">
                <button type="button" @click="buka = false"
                        class="rounded-xl px-4 py-2.5 text-sm font-semibold text-ink/60 hover:text-ink">Batal</button>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                    <i class="fa-solid fa-upload"></i> Simpan Dokumen
                </button>
            </div>
        </form>

        {{-- Stat chips --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-paper px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">Total</p>
                <p class="mt-1 font-heading text-2xl font-bold text-ink">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-primary/10 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Perusahaan</p>
                <p class="mt-1 font-heading text-2xl font-bold text-primary-dark">{{ $stats['perusahaan'] }}</p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">MoU</p>
                <p class="mt-1 font-heading text-2xl font-bold text-emerald-700">{{ $stats['mou'] }}</p>
            </div>
            <div class="rounded-xl bg-indigo-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Rekrutmen</p>
                <p class="mt-1 font-heading text-2xl font-bold text-indigo-700">{{ $stats['rekrutmen'] }}</p>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('dokumen.index') }}" class="mt-5 grid gap-3 sm:grid-cols-[1.5fr_1fr_auto]">
            <label class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-sm text-ink/40"></i>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama dokumen"
                       class="w-full rounded-xl border border-black/10 bg-white py-2.5 pl-9 pr-4 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            </label>
            <select name="jenis" class="rounded-xl border border-black/10 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary">
                <option value="">Semua jenis</option>
                <option value="perusahaan" @selected($jenis === 'perusahaan')>Perusahaan</option>
                <option value="mou" @selected($jenis === 'mou')>MoU</option>
                <option value="rekrutmen" @selected($jenis === 'rekrutmen')>Rekrutmen</option>
            </select>
            <button type="submit" class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                Filter
            </button>
        </form>

        @if ($dokumens->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-black/10 bg-white/60 p-10 text-center">
                <i class="fa-solid fa-folder-open text-3xl text-ink/30"></i>
                <p class="mt-3 font-heading font-semibold text-ink/70">
                    {{ $search || $jenis ? 'Tidak ada dokumen yang cocok dengan filter.' : 'Belum ada dokumen.' }}
                </p>
                <p class="mt-1 text-sm text-ink/50">
                    {{ $search || $jenis ? 'Coba ubah kata kunci atau filter pencarian Anda.' : 'Unggah dokumen pertama, atau mulai dari template yang tersedia.' }}
                </p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-xl border border-black/5">
                <table class="min-w-full divide-y divide-black/5 text-sm">
                    <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                        <tr>
                            <th class="px-4 py-3 text-start">Dokumen</th>
                            <th class="px-4 py-3 text-start">Terkait</th>
                            <th class="px-4 py-3 text-start">Diunggah</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5 bg-white">
                        @foreach ($dokumens as $dokumen)
                            <tr class="hover:bg-paper/60">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <i class="{{ $dokumen->ikon() }} text-2xl"></i>
                                        <div>
                                            <p class="font-semibold text-ink">{{ $dokumen->nama_dokumen }}</p>
                                            <p class="text-xs uppercase text-ink/50">{{ $dokumen->tipe_file }} · {{ $dokumen->ukuranTerformat() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">{{ $dokumen->jenisObjekLabel() }}</span>
                                    <p class="mt-1 text-ink/70">{{ $dokumen->namaObjek() }}</p>
                                </td>
                                <td class="px-4 py-3 text-ink/70">
                                    {{ $dokumen->pengunggah?->name ?? '—' }}
                                    <p class="text-xs text-ink/50">{{ $dokumen->created_at->translatedFormat('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('dokumen.unduh', $dokumen) }}"
                                           class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-primary" title="Unduh" aria-label="Unduh">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                        <form action="{{ route('dokumen.destroy', $dokumen) }}" method="POST"
                                              onsubmit="return confirm('Hapus dokumen ini? Tindakan tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-red-600" title="Hapus" aria-label="Hapus">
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
            {{ $dokumens->links() }}
        </div>
    </div>
</x-app-layout>
