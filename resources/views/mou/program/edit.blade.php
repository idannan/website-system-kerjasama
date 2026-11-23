<x-app-layout>
    <x-slot name="title">Edit Program Kerjasama</x-slot>

    <div class="mb-4">
        <a href="{{ route('mou.show', $mou) }}" class="inline-flex items-center gap-2 text-sm text-ink/60 hover:text-primary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke detail MoU
        </a>
    </div>

    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
        <h1 class="font-heading text-xl font-bold text-ink">Edit Program Kerjasama</h1>
        <p class="mt-1 text-sm text-ink/60">
            MoU: <span class="font-medium text-ink">{{ $mou->judul }}</span>
            <span class="text-ink/40">&nbsp;·&nbsp;</span>
            <span class="font-mono text-xs">{{ $mou->nomor_mou }}</span>
        </p>

        <form method="POST" action="{{ route('program.update', $program) }}" class="mt-6">
            @csrf
            @method('PUT')
            @include('mou.program._form')

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                        class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                    <i class="fa-solid fa-floppy-disk me-1.5"></i> Simpan Perubahan
                </button>
                <a href="{{ route('mou.show', $mou) }}"
                   class="rounded-xl border border-black/10 bg-paper px-5 py-2.5 text-sm font-medium text-ink/70 hover:text-primary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
