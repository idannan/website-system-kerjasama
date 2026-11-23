<x-app-layout>
    <x-slot name="title">Lowongan Rekrutmen</x-slot>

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
                <h1 class="font-heading text-xl font-bold text-ink">Manajemen Lowongan Rekrutmen</h1>
                <p class="mt-1 text-sm text-ink/60">Daftar lowongan kerja & magang untuk siswa serta alumni SMK Kosgoro.</p>
            </div>
            <a href="{{ route('rekrutmen.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                <i class="fa-solid fa-plus"></i> Tambah Lowongan
            </a>
        </div>

        {{-- Stat chips --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-paper px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">Total</p>
                <p class="mt-1 font-heading text-2xl font-bold text-ink">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-emerald-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Dibuka</p>
                <p class="mt-1 font-heading text-2xl font-bold text-emerald-700">{{ $stats['open'] }}</p>
            </div>
            <div class="rounded-xl bg-amber-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-600">Ditutup</p>
                <p class="mt-1 font-heading text-2xl font-bold text-amber-700">{{ $stats['closed'] }}</p>
            </div>
            <div class="rounded-xl bg-blue-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">Terisi</p>
                <p class="mt-1 font-heading text-2xl font-bold text-blue-700">{{ $stats['filled'] }}</p>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('rekrutmen.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-48">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Cari</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Judul, lokasi, perusahaan…"
                       class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="min-w-36">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Status</label>
                <select name="status"
                        class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-40">
                <label class="mb-1 block text-xs font-semibold text-ink/60">Jenis Kerja</label>
                <select name="jenis_kerja"
                        class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="">Semua jenis</option>
                    @foreach ($jenisList as $j)
                        <option value="{{ $j->value }}" @selected($jenis_kerja === $j->value)>{{ $j->label() }}</option>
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
            @if ($search || $status || $jenis_kerja || $perusahaan_id)
                <a href="{{ route('rekrutmen.index') }}"
                   class="rounded-xl border border-black/10 bg-paper px-4 py-2 text-sm font-medium text-ink/60 hover:text-primary">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel Lowongan --}}
        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full divide-y divide-black/5 text-sm">
                <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                    <tr>
                        <th class="px-4 py-3 text-start">Posisi Lowongan</th>
                        <th class="px-4 py-3 text-start">Perusahaan</th>
                        <th class="px-4 py-3 text-start">Jenis</th>
                        <th class="px-4 py-3 text-start">Lokasi</th>
                        <th class="px-4 py-3 text-center">Kuota</th>
                        <th class="px-4 py-3 text-start">Batas Pendaftaran</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($rekrutmens as $item)
                        <tr class="hover:bg-paper/60">
                            <td class="px-4 py-3">
                                <a href="{{ route('rekrutmen.show', $item) }}" class="font-heading font-semibold text-ink hover:text-primary">
                                    {{ $item->judul_lowongan }}
                                </a>
                                @if ($item->program)
                                    <p class="mt-0.5 text-xs text-ink/50">
                                        <i class="fa-solid fa-link me-1"></i>{{ $item->program->nama_program }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-ink/70">
                                {{ $item->perusahaan->nama_perusahaan }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">
                                    {{ $item->jenis_kerja->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-ink/70">
                                <i class="fa-solid fa-location-dot me-1 text-ink/40"></i>{{ $item->lokasi_kerja }}
                            </td>
                            <td class="px-4 py-3 text-center font-medium text-ink">
                                {{ $item->kuota ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs whitespace-nowrap">
                                @php
                                    $isExpired = $item->batas_pendaftaran->isPast() && ! $item->batas_pendaftaran->isToday();
                                @endphp
                                <span class="{{ $isExpired ? 'text-red-500 font-semibold' : 'text-ink/70' }}">
                                    {{ $item->batas_pendaftaran->format('d M Y') }}
                                </span>
                                @if ($isExpired)
                                    <span class="block text-[11px] text-red-500">Lewat batas</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $statusColor = match($item->status) {
                                        \App\Enums\RekrutmenStatus::Open => 'bg-emerald-100 text-emerald-700',
                                        \App\Enums\RekrutmenStatus::Closed => 'bg-amber-100 text-amber-700',
                                        \App\Enums\RekrutmenStatus::Filled => 'bg-blue-100 text-blue-700',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColor }}">
                                    {{ $item->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('rekrutmen.show', $item) }}"
                                       class="rounded-lg bg-primary/10 px-2.5 py-1.5 text-xs font-semibold text-primary hover:bg-primary/20"
                                       title="Lihat Detail">
                                        Detail
                                    </a>
                                    <a href="{{ route('rekrutmen.edit', $item) }}"
                                       class="rounded-lg bg-ink/5 px-2.5 py-1.5 text-xs font-semibold text-ink/70 hover:bg-ink/10"
                                       title="Ubah Lowongan">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('rekrutmen.destroy', $item) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100"
                                                title="Hapus Lowongan">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-ink/50">
                                <i class="fa-solid fa-briefcase mb-2 block text-2xl"></i>
                                Belum ada lowongan rekrutmen ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($rekrutmens->hasPages())
            <div class="mt-4">
                {{ $rekrutmens->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
