<x-app-layout>
    <x-slot name="title">{{ $mou->judul }}</x-slot>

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

    {{-- Header --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('mou.index') }}" class="inline-flex items-center gap-2 text-sm text-ink/60 hover:text-primary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar MoU
        </a>
        @unless ($isIndustri)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('mou.edit', $mou) }}"
                   class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('mou.destroy', $mou) }}"
                      onsubmit="return confirm('Hapus MoU ini? Semua program di dalamnya harus sudah dihapus.')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100">
                        <i class="fa-solid fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        @endunless
    </div>

    <div class="grid gap-6 {{ $isIndustri ? '' : 'lg:grid-cols-3' }}">
        {{-- Info utama --}}
        <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)] {{ $isIndustri ? '' : 'lg:col-span-2' }}">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="font-heading text-xl font-bold text-ink">{{ $mou->judul }}</h1>
                    <p class="mt-1 font-mono text-xs text-ink/50">{{ $mou->nomor_mou }}</p>
                </div>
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
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusColor }}">
                    {{ $mou->status->label() }}
                </span>
            </div>

            <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-ink/50">Perusahaan</dt>
                    <dd class="mt-0.5 font-medium text-ink">
                        @if ($isIndustri)
                            {{ $mou->perusahaan->nama_perusahaan }}
                        @else
                            <a href="{{ route('perusahaan.show', $mou->perusahaan) }}" class="hover:underline text-primary">
                                {{ $mou->perusahaan->nama_perusahaan }}
                            </a>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-ink/50">Periode Kerja Sama</dt>
                    <dd class="mt-0.5 font-medium text-ink">
                        {{ $mou->tanggal_mulai->format('d M Y') }} — {{ $mou->tanggal_berakhir->format('d M Y') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-ink/50">Dibuat oleh</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $mou->pembuat?->name ?? '—' }}</dd>
                </div>
                @if ($mou->approved_at)
                    <div>
                        <dt class="text-ink/50">Disetujui</dt>
                        <dd class="mt-0.5 font-medium text-ink">
                            {{ $mou->penyetuju?->name }} pada {{ $mou->approved_at->format('d M Y') }}
                        </dd>
                    </div>
                @endif
                <div class="sm:col-span-2">
                    <dt class="text-ink/50">Deskripsi</dt>
                    <dd class="mt-1 text-ink/80 leading-relaxed">{{ $mou->deskripsi }}</dd>
                </div>
                @if ($mou->catatan)
                    <div class="sm:col-span-2">
                        <dt class="text-ink/50">Catatan</dt>
                        <dd class="mt-1 text-ink/80 leading-relaxed">{{ $mou->catatan }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Panel status (hanya admin/staff) --}}
        @unless ($isIndustri)
            <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
                <h3 class="font-heading text-base font-bold text-ink">Perbarui Status</h3>
                <form method="POST" action="{{ route('mou.status', $mou) }}" class="mt-4 space-y-3">
                    @csrf @method('PATCH')
                    <select name="status"
                            class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach (\App\Enums\MouStatus::cases() as $s)
                            <option value="{{ $s->value }}" @selected($mou->status === $s)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="w-full rounded-xl bg-primary py-2.5 text-sm font-semibold text-white hover:bg-primary-dark">
                        Simpan Status
                    </button>
                </form>
            </div>
        @endunless
    </div>

    {{-- Program Kerjasama --}}
    <div class="mt-6 rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-heading text-lg font-bold text-ink">Program Kerjasama</h2>
            @unless ($isIndustri)
                <a href="{{ route('mou.program.create', $mou) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">
                    <i class="fa-solid fa-plus"></i> Tambah Program
                </a>
            @endunless
        </div>

        @if ($mou->programs->isEmpty())
            <div class="mt-6 rounded-xl border-2 border-dashed border-black/10 py-10 text-center">
                <i class="fa-solid fa-gears mb-3 block text-3xl text-ink/20"></i>
                <p class="text-sm text-ink/50">Belum ada program kerjasama dalam MoU ini.</p>
                @unless ($isIndustri)
                    <a href="{{ route('mou.program.create', $mou) }}"
                       class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                        <i class="fa-solid fa-plus"></i> Tambah program pertama
                    </a>
                @endunless
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-black/5 text-sm">
                    <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                        <tr>
                            <th class="px-4 py-3 text-start">Nama Program</th>
                            <th class="px-4 py-3 text-start">Jenis</th>
                            <th class="px-4 py-3 text-start">Periode</th>
                            <th class="px-4 py-3 text-center">Kuota</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            @unless ($isIndustri)
                                <th class="px-4 py-3 text-center">Aksi</th>
                            @endunless
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($mou->programs as $program)
                            <tr class="hover:bg-paper/60">
                                <td class="px-4 py-3 font-medium text-ink">{{ $program->nama_program }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-semibold text-primary">
                                        {{ $program->jenis->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-ink/60">
                                    @if ($program->tanggal_mulai)
                                        {{ $program->tanggal_mulai->format('d M Y') }}
                                        @if ($program->tanggal_selesai)
                                            — {{ $program->tanggal_selesai->format('d M Y') }}
                                        @endif
                                    @else
                                        <span class="text-ink/40">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-medium text-ink">
                                    {{ $program->kuota ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $programStatusColor = match($program->status) {
                                            \App\Enums\ProgramStatus::Ongoing => 'bg-emerald-100 text-emerald-700',
                                            \App\Enums\ProgramStatus::Planned => 'bg-blue-100 text-blue-700',
                                            \App\Enums\ProgramStatus::Completed => 'bg-ink/10 text-ink/60',
                                            \App\Enums\ProgramStatus::Cancelled => 'bg-red-100 text-red-700',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $programStatusColor }}">
                                        {{ $program->status->label() }}
                                    </span>
                                </td>
                                @unless ($isIndustri)
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('program.edit', $program) }}"
                                               class="rounded-lg bg-ink/5 px-3 py-1.5 text-xs font-semibold text-ink/70 hover:bg-ink/10">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('program.destroy', $program) }}"
                                                  onsubmit="return confirm('Hapus program ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endunless
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
