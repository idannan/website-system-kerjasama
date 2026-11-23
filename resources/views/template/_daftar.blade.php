{{-- Kartu template dokumen, dipakai halaman publik dan dashboard --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($templates as $template)
        <div class="flex flex-col rounded-2xl border border-black/5 bg-white p-5 transition hover:border-primary/30 hover:shadow-md">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-xl text-primary">
                <i class="{{ $template->ikon() }}"></i>
            </span>
            <h2 class="mt-4 font-heading text-base font-bold text-ink">{{ $template->label() }}</h2>
            <p class="mt-1 flex-1 text-sm leading-relaxed text-ink/60">{{ $template->deskripsi() }}</p>
            <div class="mt-4 flex items-center justify-between">
                <span class="rounded-full bg-paper px-2.5 py-1 text-xs font-semibold uppercase text-ink/50">DOCX</span>
                <a href="{{ route('template.unduh', $template) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-dark">
                    <i class="fa-solid fa-download"></i> Unduh
                </a>
            </div>
        </div>
    @endforeach
</div>
