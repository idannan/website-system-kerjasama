@php
    $berita = $berita ?? null;
    $selectedKategori = old('kategori', $berita?->kategori?->value ?? '');
    $isPublished = (bool) old('is_published', $berita ? $berita->is_published : true);
    $poinArray = old('poin', $berita?->poin ?? ['', '', '']);
    if (count($poinArray) < 3) {
        $poinArray = array_pad($poinArray, 3, '');
    }
@endphp

<div class="grid gap-5 sm:grid-cols-2" x-data="{
    poinList: @js($poinArray),
    tambahPoin() {
        if (this.poinList.length < 6) {
            this.poinList.push('');
        }
    },
    hapusPoin(index) {
        if (this.poinList.length > 1) {
            this.poinList.splice(index, 1);
        } else {
            this.poinList[0] = '';
        }
    }
}">

    {{-- Judul --}}
    <div class="sm:col-span-2">
        <x-input-label for="judul" value="Judul Berita" />
        <x-text-input id="judul" name="judul" type="text"
                      :value="old('judul', $berita?->judul)"
                      required class="mt-1 block w-full"
                      placeholder="Contoh: SMK Kosgoro dan PT Nusantara Otomotif tandatangani MoU" />
        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
    </div>

    {{-- Kategori --}}
    <div>
        <x-input-label for="kategori" value="Kategori" />
        <select id="kategori" name="kategori" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            <option value="">— Pilih Kategori —</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->value }}" @selected($selectedKategori === $k->value)>
                    {{ $k->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
    </div>

    {{-- Penulis --}}
    <div>
        <x-input-label for="penulis" value="Penulis / Pelapor" />
        <x-text-input id="penulis" name="penulis" type="text"
                      :value="old('penulis', $berita?->penulis ?? 'Humas Sekolah')"
                      required class="mt-1 block w-full"
                      placeholder="Humas Sekolah, Tim Prakerin, dll." />
        <x-input-error :messages="$errors->get('penulis')" class="mt-2" />
    </div>

    {{-- Menit Baca --}}
    <div>
        <x-input-label for="menit_baca" value="Perkiraan Waktu Baca (Menit)" />
        <x-text-input id="menit_baca" name="menit_baca" type="number" min="1" max="60"
                      :value="old('menit_baca', $berita?->menit_baca ?? 3)"
                      required class="mt-1 block w-full" />
        <x-input-error :messages="$errors->get('menit_baca')" class="mt-2" />
    </div>

    {{-- Status Publikasi --}}
    <div class="flex flex-col justify-center">
        <x-input-label value="Status Publikasi" />
        <label class="mt-3 inline-flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked($isPublished)
                   class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
            <span class="text-sm font-medium text-ink">Terbitkan langsung (tampil di halaman publik)</span>
        </label>
        <x-input-error :messages="$errors->get('is_published')" class="mt-2" />
    </div>

    {{-- Ringkasan --}}
    <div class="sm:col-span-2">
        <x-input-label for="ringkas" value="Ringkasan Singkat" />
        <textarea id="ringkas" name="ringkas" rows="3" required
                  placeholder="Ringkasan 1-2 kalimat untuk kartu berita dan sorotan..."
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">{{ old('ringkas', $berita?->ringkas) }}</textarea>
        <p class="mt-1 text-xs text-ink/50">Maksimal 500 karakter. Ditampilkan pada halaman daftar berita.</p>
        <x-input-error :messages="$errors->get('ringkas')" class="mt-2" />
    </div>

    {{-- Poin Sorotan (Isi Kesepakatan) --}}
    <div class="sm:col-span-2 rounded-xl border border-black/10 bg-paper p-4">
        <div class="flex items-center justify-between">
            <div>
                <x-input-label value="Poin-Poin Utama / Sorotan" />
                <p class="text-xs text-ink/55">Poin ringkas yang tampil pada catatan tempel sorotan berita utama.</p>
            </div>
            <button type="button" @click="tambahPoin()"
                    x-show="poinList.length < 6"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-primary/30 bg-white px-2.5 py-1 text-xs font-semibold text-primary transition hover:bg-primary/5">
                <i class="fa-solid fa-plus"></i> Tambah Poin
            </button>
        </div>
        <div class="mt-3 space-y-2">
            <template x-for="(poin, idx) in poinList" :key="idx">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-ink/40 w-5" x-text="idx + 1 + '.'"></span>
                    <input type="text" :name="'poin[' + idx + ']'" x-model="poinList[idx]"
                           placeholder="Contoh: Penempatan prakerin 30 siswa"
                           class="flex-1 rounded-md border-gray-300 text-sm shadow-sm focus:border-primary focus:ring-primary">
                    <button type="button" @click="hapusPoin(idx)"
                            class="rounded-md p-1.5 text-ink/40 hover:text-red-600 transition" title="Hapus">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </template>
        </div>
        <x-input-error :messages="$errors->get('poin')" class="mt-2" />
    </div>

    {{-- Isi Berita Lengkap (Rich Text Editor) --}}
    <div class="sm:col-span-2">
        <x-input-label for="editor-container" value="Isi Berita Lengkap" />
        <div class="mt-1">
            <div id="editor-container" class="rounded-b-lg border border-gray-300 bg-white">{!! old('isi', $berita?->isi) !!}</div>
            <textarea id="isi" name="isi" class="hidden">{{ old('isi', $berita?->isi) }}</textarea>
        </div>
        <p class="mt-1 text-xs text-ink/50">Gunakan toolbar di atas untuk memformat teks (tebal, miring, garis bawah, warna, rata teks, daftar, link, dsb).</p>
        <x-input-error :messages="$errors->get('isi')" class="mt-2" />
    </div>

    {{-- Foto Sampul --}}
    <div class="sm:col-span-2">
        <x-input-label for="foto" value="Foto Berita" />
        @if ($berita?->foto)
            <div class="mb-3 flex items-center gap-4">
                <img src="{{ asset('storage/' . $berita->foto) }}" alt="Foto Berita" class="h-20 w-32 rounded-lg object-cover shadow-sm">
                <p class="text-xs text-ink/60">Foto saat ini terpasang. Unggah foto baru jika ingin mengganti.</p>
            </div>
        @endif
        <input id="foto" name="foto" type="file" accept="image/*"
               class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-sm file:me-3 file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-primary-dark">
        <p class="mt-1 text-xs text-ink/50">Format: JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
    </div>

</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
        border-color: #d1d5db;
        background-color: #f9fafb;
        font-family: inherit;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.5rem;
        border-bottom-right-radius: 0.5rem;
        border-color: #d1d5db;
        background-color: #ffffff;
        font-size: 0.925rem;
        font-family: inherit;
        min-height: 260px;
    }
    .ql-editor {
        min-height: 260px;
        line-height: 1.6;
    }
    .ql-editor.ql-blank::before {
        color: #9ca3af;
        font-style: normal;
    }
    .ql-snow .ql-picker {
        font-size: 0.825rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toolbarOptions = [
            [{ 'font': [] }, { 'size': ['small', false, 'large', 'huge'] }],
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'script': 'sub' }, { 'script': 'super' }],
            ['blockquote', 'code-block'],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'list': 'check' }],
            [{ 'indent': '-1' }, { 'indent': '+1' }],
            [{ 'align': [] }],
            ['link', 'image', 'video'],
            ['clean']
        ];

        const quill = new Quill('#editor-container', {
            theme: 'snow',
            modules: {
                toolbar: toolbarOptions
            },
            placeholder: 'Tuliskan isi berita lengkap di sini (format teks tebal, miring, daftar, gambar, link, dll)...'
        });

        const textarea = document.getElementById('isi');

        const syncContent = () => {
            const html = quill.root.innerHTML;
            textarea.value = (html === '<p><br></p>' || quill.getText().trim() === '') ? '' : html;
        };

        quill.on('text-change', syncContent);

        const form = textarea.closest('form');
        if (form) {
            form.addEventListener('submit', syncContent);
        }
    });
</script>
@endpush
