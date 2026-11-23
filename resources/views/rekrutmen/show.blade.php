<x-app-layout>
    <x-slot name="title">{{ $rekrutmen->judul_lowongan }} — Detail Lowongan</x-slot>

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
        <a href="{{ route('rekrutmen.index') }}" class="inline-flex items-center gap-2 text-sm text-ink/60 hover:text-primary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar lowongan
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('rekrutmen.edit', $rekrutmen) }}"
               class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">
                <i class="fa-solid fa-pen me-1"></i> Edit
            </a>
            <form method="POST" action="{{ route('rekrutmen.destroy', $rekrutmen) }}"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100">
                    <i class="fa-solid fa-trash me-1"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Konten Utama Lowongan --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h1 class="font-heading text-2xl font-bold text-ink">{{ $rekrutmen->judul_lowongan }}</h1>
                        <p class="mt-1 text-sm text-ink/70">
                            {{ $rekrutmen->perusahaan->nama_perusahaan }}
                            &nbsp;·&nbsp;
                            <span class="text-ink/50"><i class="fa-solid fa-location-dot me-1"></i>{{ $rekrutmen->lokasi_kerja }}</span>
                        </p>
                    </div>
                    @php
                        $statusColor = match($rekrutmen->status) {
                            \App\Enums\RekrutmenStatus::Open => 'bg-emerald-100 text-emerald-700',
                            \App\Enums\RekrutmenStatus::Closed => 'bg-amber-100 text-amber-700',
                            \App\Enums\RekrutmenStatus::Filled => 'bg-blue-100 text-blue-700',
                        };
                    @endphp
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusColor }}">
                        {{ $rekrutmen->status->label() }}
                    </span>
                </div>

                {{-- Badges info --}}
                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <span class="rounded-full bg-primary/10 px-3 py-1 font-semibold text-primary">
                        <i class="fa-solid fa-briefcase me-1"></i>{{ $rekrutmen->jenis_kerja->label() }}
                    </span>
                    @if ($rekrutmen->kuota)
                        <span class="rounded-full bg-ink/10 px-3 py-1 font-semibold text-ink/70">
                            <i class="fa-solid fa-users me-1"></i>Kuota: {{ $rekrutmen->kuota }} orang
                        </span>
                    @endif
                    @php
                        $isExpired = $rekrutmen->batas_pendaftaran->isPast() && ! $rekrutmen->batas_pendaftaran->isToday();
                    @endphp
                    <span class="rounded-full px-3 py-1 font-semibold {{ $isExpired ? 'bg-red-100 text-red-700' : 'bg-ink/10 text-ink/70' }}">
                        <i class="fa-regular fa-calendar me-1"></i>Batas Pendaftaran: {{ $rekrutmen->batas_pendaftaran->format('d M Y') }}
                        @if ($isExpired)
                            (Telah Berakhir)
                        @endif
                    </span>
                </div>

                @if ($rekrutmen->program)
                    <div class="mt-4 rounded-xl border border-primary/20 bg-primary/5 p-3 text-xs text-ink/80">
                        <i class="fa-solid fa-link me-1 text-primary"></i>
                        Terhubung ke Program Kerja Sama:
                        <span class="font-semibold text-ink">{{ $rekrutmen->program->nama_program }}</span>
                    </div>
                @endif

                @if ($rekrutmen->link_gform)
                    <div class="mt-5 rounded-xl border border-accent/30 bg-accent/10 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent-dark">Pendaftaran Online</p>
                        <p class="mt-1 text-sm text-ink/80">Calon pelamar dapat mendaftar melalui formulir berikut:</p>
                        <a href="{{ $rekrutmen->link_gform }}" target="_blank" rel="noopener noreferrer"
                           class="mt-3 inline-flex items-center gap-2 rounded-xl bg-accent px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#c97c47]">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Form Pendaftaran
                        </a>
                    </div>
                @endif
            </div>

            {{-- Deskripsi Pekerjaan --}}
            <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
                <h2 class="font-heading text-lg font-bold text-ink">Deskripsi Pekerjaan</h2>
                <div class="mt-3 text-sm leading-relaxed text-ink/80 whitespace-pre-line">
                    {{ $rekrutmen->deskripsi_pekerjaan }}
                </div>
            </div>

            {{-- Persyaratan --}}
            <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
                <h2 class="font-heading text-lg font-bold text-ink">Persyaratan &amp; Kualifikasi</h2>
                <div class="mt-3 text-sm leading-relaxed text-ink/80 whitespace-pre-line">
                    {{ $rekrutmen->persyaratan }}
                </div>
            </div>
        </div>

        {{-- Sidebar Kanan --}}
        <div class="space-y-6">
            {{-- Panel Ubah Status --}}
            <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
                <h3 class="font-heading text-base font-bold text-ink">Ubah Status Lowongan</h3>
                <p class="mt-1 text-xs text-ink/60">Perbarui status ketersediaan lowongan ini secara langsung.</p>

                <form method="POST" action="{{ route('rekrutmen.status', $rekrutmen) }}" class="mt-4 space-y-3">
                    @csrf @method('PATCH')
                    <select name="status"
                            class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach (\App\Enums\RekrutmenStatus::cases() as $s)
                            <option value="{{ $s->value }}" @selected($rekrutmen->status === $s)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="w-full rounded-xl bg-primary py-2.5 text-sm font-semibold text-white hover:bg-primary-dark">
                        Simpan Status
                    </button>
                </form>
            </div>

            {{-- Info Perusahaan --}}
            <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
                <h3 class="font-heading text-base font-bold text-ink">Perusahaan Mitra</h3>
                <div class="mt-4 flex items-center gap-3">
                    @if ($rekrutmen->perusahaan->logo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($rekrutmen->perusahaan->logo) }}"
                             alt="{{ $rekrutmen->perusahaan->nama_perusahaan }}"
                             class="h-12 w-12 rounded-xl object-cover">
                    @else
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 font-heading text-lg font-bold text-primary">
                            {{ Str::substr($rekrutmen->perusahaan->nama_perusahaan, 0, 1) }}
                        </span>
                    @endif
                    <div>
                        <p class="font-heading font-semibold text-ink">{{ $rekrutmen->perusahaan->nama_perusahaan }}</p>
                        <p class="text-xs text-ink/60">{{ $rekrutmen->perusahaan->bidang_usaha }}</p>
                    </div>
                </div>

                <dl class="mt-4 space-y-2 text-xs">
                    <div>
                        <dt class="text-ink/50">Lokasi</dt>
                        <dd class="font-medium text-ink">{{ $rekrutmen->perusahaan->kota }}, {{ $rekrutmen->perusahaan->provinsi }}</dd>
                    </div>
                    @if ($rekrutmen->perusahaan->no_telepon)
                        <div>
                            <dt class="text-ink/50">Telepon</dt>
                            <dd class="font-medium text-ink">{{ $rekrutmen->perusahaan->no_telepon }}</dd>
                        </div>
                    @endif
                    @if ($rekrutmen->perusahaan->email)
                        <div>
                            <dt class="text-ink/50">Email</dt>
                            <dd class="font-medium text-ink">{{ $rekrutmen->perusahaan->email }}</dd>
                        </div>
                    @endif
                </dl>

                @unless ($isIndustri)
                    <div class="mt-4 border-t border-black/5 pt-3">
                        <a href="{{ route('perusahaan.show', $rekrutmen->perusahaan) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline">
                            Lihat Profil Perusahaan <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                @endunless
            </div>
        </div>
    </div>
</x-app-layout>
