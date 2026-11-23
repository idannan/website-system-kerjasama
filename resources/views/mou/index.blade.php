<x-app-layout>
    <x-slot name="title">MoU</x-slot>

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
                <h1 class="font-heading text-xl font-bold text-ink">Manajemen MoU</h1>
                <p class="mt-1 text-sm text-ink/60">Daftar Nota Kesepahaman (MoU/MoA) dengan perusahaan mitra.</p>
            </div>
            @unless ($isIndustri)
                <a href="{{ route('mou.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                    <i class="fa-solid fa-plus"></i> Tambah MoU
                </a>
            @endunless
        </div>

        {{-- Stat chips --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-paper px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">Total</p>
                <p class="mt-1 font-heading text-2xl font-bold text-ink">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Aktif</p>
                <p class="mt-1 font-heading text-2xl font-bold text-emerald-700">{{ $stats['active'] }}</p>
            </div>
            <div class="rounded-xl bg-amber-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-600">Draft</p>
                <p class="mt-1 font-heading text-2xl font-bold text-amber-700">{{ $stats['draft'] }}</p>
            </div>
            <div class="rounded-xl bg-red-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-red-600">Kedaluwarsa</p>
                <p class="mt-1 font-heading text-2xl font-bold text-red-700">{{ $stats['expired'] }}</p>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('mou.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-48">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Cari</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nomor, judul, perusahaan…"
                       class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="min-w-40">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Status</label>
                <select name="status"
                        class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            @unless ($isIndustri)
                <div class="min-w-48">
                    <label class="mb-1 block text-xs font-semibold text-ink/60">Perusahaan</label>
                    <select name="perusahaan_id"
                            class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Semua perusahaan</option>
                        @foreach ($perusahaans as $p)
                            <option value="{{ $p->id }}" @selected((string) $perusahaan_id === (string) $p->id)>{{ $p->nama_perusahaan }}</option>
                        @endforeach
                    </select>
                </div>
            @endunless
            <button type="submit"
                    class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            @if ($search || $status || $perusahaan_id)
                <a href="{{ route('mou.index') }}"
                   class="rounded-xl border border-black/10 bg-paper px-4 py-2 text-sm font-medium text-ink/60 hover:text-primary">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full divide-y divide-black/5 text-sm">
                <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                    <tr>
                        <th class="px-4 py-3 text-start">Nomor MoU</th>
                        <th class="px-4 py-3 text-start">Judul</th>
                        <th class="px-4 py-3 text-start">Perusahaan</th>
                        <th class="px-4 py-3 text-start">Periode</th>
                        <th class="px-4 py-3 text-center">Program</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($mous as $mou)
                        <tr class="hover:bg-paper/60">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-ink">{{ $mou->nomor_mou }}</td>
                            <td class="px-4 py-3 font-medium text-ink">{{ $mou->judul }}</td>
                            <td class="px-4 py-3 text-ink/70">{{ $mou->perusahaan->nama_perusahaan }}</td>
                            <td class="px-4 py-3 text-xs text-ink/60 whitespace-nowrap">
                                {{ $mou->tanggal_mulai->format('d M Y') }}<br>
                                <span class="text-ink/40">s.d.</span> {{ $mou->tanggal_berakhir->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="font-heading font-bold text-ink">{{ $mou->programs_count }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $statusColor = match($mou->status) {
                                        \App\Enums\MouStatus::Active => 'bg-emerald-100 text-emerald-700',
                                        \App\Enums\MouStatus::Draft => 'bg-amber-100 text-amber-700',
                                        \App\Enums\MouStatus::Review => 'bg-blue-100 text-blue-700',
                                        \App\Enums\MouStatus::Approved => 'bg-indigo-100 text-indigo-700',
                                        \App\Enums\MouStatus::Expired => 'bg-red-100 text-red-700',
                                        \App\Enums\MouStatus::Terminated => 'bg-ink/10 text-ink/60',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                    {{ $mou->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('mou.show', $mou) }}"
                                       class="rounded-lg bg-primary/10 px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary/20">
                                        Detail
                                    </a>
                                    @unless ($isIndustri)
                                        <a href="{{ route('mou.edit', $mou) }}"
                                           class="rounded-lg bg-ink/5 px-3 py-1.5 text-xs font-semibold text-ink/70 hover:bg-ink/10">
                                            Edit
                                        </a>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-ink/50">
                                <i class="fa-solid fa-file-signature mb-2 block text-2xl"></i>
                                Belum ada MoU ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($mous->hasPages())
            <div class="mt-4">
                {{ $mous->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
