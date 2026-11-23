<x-app-layout>
    <x-slot name="title">Template Dokumen</x-slot>

    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-xl font-bold text-ink">Template Dokumen</h1>
                <p class="mt-1 text-sm text-ink/60">Format baku dokumen kerja sama dalam Word (.docx). Unduh, isi, lalu arsipkan hasilnya di menu Dokumen.</p>
            </div>
            <a href="{{ route('dokumen.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-black/10 px-4 py-2.5 text-sm font-semibold text-ink/70 transition hover:border-primary hover:text-primary">
                <i class="fa-solid fa-folder-open"></i> Ke Dokumen
            </a>
        </div>

        <div class="mt-5 rounded-xl border border-accent/30 bg-accent/10 px-4 py-3 text-sm text-ink/80">
            <i class="fa-solid fa-circle-info me-2 text-accent-dark"></i>
            Bagian yang perlu diisi ditulis dalam kurung siku, misalnya
            <code class="rounded bg-white px-1.5 py-0.5 text-xs">[NAMA_PERUSAHAAN]</code>
            dan <code class="rounded bg-white px-1.5 py-0.5 text-xs">[NOMOR_MOU]</code>.
            Gunakan <em>Find &amp; Replace</em> di Word untuk mengganti semuanya sekaligus.
        </div>

        <div class="mt-6">
            @include('template._daftar')
        </div>
    </div>
</x-app-layout>
