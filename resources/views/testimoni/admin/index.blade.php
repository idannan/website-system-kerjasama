<x-app-layout>
    <x-slot name="title">Kelola Testimoni</x-slot>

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
                <h1 class="font-heading text-xl font-bold text-ink">Moderasi &amp; Kelola Testimoni</h1>
                <p class="mt-1 text-sm text-ink/60">Tinjau ulasan kemitraan yang masuk dari halaman publik sebelum ditampilkan ke website.</p>
            </div>
            <a href="{{ route('testimoni') }}" target="_blank"
               class="inline-flex items-center gap-2 rounded-xl border border-black/10 bg-paper px-4 py-2.5 text-sm font-semibold text-ink/70 hover:text-primary transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Halaman Publik
            </a>
        </div>

        {{-- Stat chips --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-paper px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">Total Ulasan</p>
                <p class="mt-1 font-heading text-2xl font-bold text-ink">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-amber-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Menunggu Verifikasi</p>
                <p class="mt-1 font-heading text-2xl font-bold text-amber-700">{{ $stats['pending'] }}</p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Disetujui / Tayang</p>
                <p class="mt-1 font-heading text-2xl font-bold text-emerald-700">{{ $stats['approved'] }}</p>
            </div>
            <div class="rounded-xl bg-red-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-red-700">Ditolak</p>
                <p class="mt-1 font-heading text-2xl font-bold text-red-700">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('testimoni.kelola') }}" class="mt-5 flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-48">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Cari</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nama, perusahaan, ulasan…"
                       class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="min-w-44">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Status</label>
                <select name="status"
                        class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                    class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            @if ($search || $status)
                <a href="{{ route('testimoni.kelola') }}"
                   class="rounded-xl border border-black/10 bg-paper px-4 py-2 text-sm font-medium text-ink/60 hover:text-primary">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel Moderasi --}}
        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full divide-y divide-black/5 text-sm">
                <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                    <tr>
                        <th class="px-4 py-3 text-start">Pemberi Ulasan</th>
                        <th class="px-4 py-3 text-start">Kerja Sama</th>
                        <th class="px-4 py-3 text-start">Ulasan &amp; Rating</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi Moderasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($testimonis as $t)
                        <tr class="hover:bg-paper/60 {{ $t->status === \App\Enums\TestimoniStatus::Pending ? 'bg-amber-50/40' : '' }}">
                            {{-- Info Pemberi --}}
                            <td class="px-4 py-3 align-top">
                                <p class="font-heading font-semibold text-ink">{{ $t->nama }}</p>
                                <p class="text-xs text-ink/70">{{ $t->jabatan }}</p>
                                <p class="mt-0.5 text-xs font-medium text-primary">{{ $t->perusahaan }}</p>
                                <p class="mt-1 text-[11px] text-ink/40">{{ $t->created_at->format('d M Y, H:i') }}</p>
                            </td>

                            {{-- Kategori & Bidang --}}
                            <td class="px-4 py-3 align-top whitespace-nowrap">
                                <span class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">
                                    {{ $t->kategori }}
                                </span>
                                @if ($t->bidang)
                                    <p class="mt-1 text-xs text-ink/60">{{ $t->bidang }}</p>
                                @endif
                            </td>

                            {{-- Isi Ulasan & Bintang --}}
                            <td class="px-4 py-3 align-top max-w-md">
                                <div class="flex items-center gap-1 text-amber-400 text-xs mb-1.5">
                                    @for ($b = 1; $b <= 5; $b++)
                                        <i class="fa-solid fa-star {{ $b <= $t->rating ? 'text-amber-400' : 'text-black/15' }}"></i>
                                    @endfor
                                    <span class="ms-1 text-xs font-semibold text-ink/60">({{ $t->rating }}/5)</span>
                                </div>
                                <blockquote class="text-xs leading-relaxed text-ink/80 bg-paper/80 p-2.5 rounded-xl border border-black/5 italic">
                                    "{{ $t->isi }}"
                                </blockquote>
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-4 py-3 align-top text-center whitespace-nowrap">
                                @php
                                    $statusColor = match($t->status) {
                                        \App\Enums\TestimoniStatus::Pending => 'bg-amber-100 text-amber-800',
                                        \App\Enums\TestimoniStatus::Approved => 'bg-emerald-100 text-emerald-800',
                                        \App\Enums\TestimoniStatus::Rejected => 'bg-red-100 text-red-800',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                    {{ $t->status->label() }}
                                </span>
                                @if ($t->is_highlight)
                                    <div class="mt-1.5">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-accent/20 px-2 py-0.5 text-[10px] font-bold text-accent-dark">
                                            <i class="fa-solid fa-star text-[9px]"></i> Ulasan Utama
                                        </span>
                                    </div>
                                @endif
                            </td>

                            {{-- Aksi Moderasi --}}
                            <td class="px-4 py-3 align-top text-center whitespace-nowrap">
                                <div class="flex flex-col items-center gap-1.5">
                                    @if ($t->status !== \App\Enums\TestimoniStatus::Approved)
                                        <form method="POST" action="{{ route('testimoni.approve', $t) }}" class="w-full">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-full rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition"
                                                    title="Setujui agar tampil di publik">
                                                <i class="fa-solid fa-check me-1"></i> Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if ($t->status === \App\Enums\TestimoniStatus::Approved)
                                        <form method="POST" action="{{ route('testimoni.highlight', $t) }}" class="w-full">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-full rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $t->is_highlight ? 'bg-accent text-white hover:bg-accent-dark' : 'bg-paper text-ink/70 hover:bg-black/10' }}"
                                                    title="Tampilkan di lembar penilaian atas">
                                                <i class="fa-solid fa-award me-1"></i> {{ $t->is_highlight ? 'Batal Utama' : 'Jadikan Utama' }}
                                            </button>
                                        </form>
                                    @endif

                                    @if ($t->status !== \App\Enums\TestimoniStatus::Rejected)
                                        <form method="POST" action="{{ route('testimoni.reject', $t) }}" class="w-full">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-full rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200 transition"
                                                    title="Tolak ulasan ini">
                                                <i class="fa-solid fa-ban me-1"></i> Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('testimoni.destroy', $t) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini secara permanen?')" class="w-full">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-full rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition"
                                                title="Hapus permanen">
                                            <i class="fa-solid fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-ink/50">
                                <i class="fa-solid fa-comment-slash mb-2 block text-2xl"></i>
                                Belum ada testimoni yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($testimonis->hasPages())
            <div class="mt-4">
                {{ $testimonis->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
