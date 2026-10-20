@extends('layouts.master')

@section('title', $perusahaan->nama_perusahaan . ' — Detail Mitra — Kerja Sama Industri SMK Kosgoro')

@php
  $logoUrl = $perusahaan->logo ? \Illuminate\Support\Facades\Storage::url($perusahaan->logo) : null;
  $warmGradient = 'bg-gradient-to-br from-accent to-[#c97c47]';
  $coolGradient = 'bg-gradient-to-br from-primary to-primary-light';
@endphp

@section('content')
<!-- ============ KEPALA HALAMAN ============ -->
<section class="relative overflow-hidden bg-primary-dark text-white">
  <div class="pointer-events-none absolute inset-0 opacity-[.12]" style="background:radial-gradient(640px 320px at 12% -10%, #3E8BFF 0%, transparent 60%), radial-gradient(520px 300px at 92% 110%, #E0925F 0%, transparent 55%);"></div>

  <div class="relative mx-auto max-w-6xl px-6 py-14 md:py-20">
    <a href="{{ route('mitra') }}" class="inline-flex items-center gap-2 text-sm text-white/70 transition-colors hover:text-accent">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Mitra
    </a>

    <div class="mt-8 flex flex-col items-start gap-6 sm:flex-row sm:items-center">
      @if ($logoUrl)
        <img src="{{ $logoUrl }}" alt="Logo {{ $perusahaan->nama_perusahaan }}" class="h-24 w-24 shrink-0 rounded-2xl bg-white object-cover shadow-lg md:h-28 md:w-28">
      @else
        <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl text-3xl font-bold text-white shadow-lg md:h-28 md:w-28 {{ $warmGradient }}">
          {{ $inisial }}
        </span>
      @endif

      <div>
        <div class="flex flex-wrap items-center gap-3">
          <h1 class="font-heading text-3xl font-bold leading-tight md:text-4xl">{{ $perusahaan->nama_perusahaan }}</h1>
          <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $perusahaan->status->value === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
            {{ $perusahaan->status->label() }}
          </span>
        </div>
        <p class="mt-2 text-white/80">
          {{ $perusahaan->bidang_usaha }} &nbsp;·&nbsp; {{ $perusahaan->kota }}, {{ $perusahaan->provinsi }}
        </p>
        <p class="mt-1 text-sm text-white/60">Mitra sejak {{ $tahun }}</p>

        @if ($tipe !== [])
          <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($tipe as $label)
              <span class="rounded-full border border-white/25 bg-white/10 px-3 py-1 text-xs font-semibold text-white/90">{{ $label }}</span>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- ============ ISI ============ -->
<section class="mx-auto max-w-6xl px-6 py-14">
  <div class="grid gap-6 lg:grid-cols-3">
    {{-- Profil perusahaan --}}
    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)] lg:col-span-2">
      <h2 class="font-heading text-lg font-bold text-ink">Tentang Perusahaan</h2>

      @if ($perusahaan->deskripsi)
        <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $perusahaan->deskripsi }}</p>
      @else
        <p class="mt-3 text-sm italic text-ink/50">Belum ada deskripsi perusahaan.</p>
      @endif

      <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
        <div>
          <dt class="text-ink/50">Alamat</dt>
          <dd class="mt-0.5 font-medium text-ink">
            {{ $perusahaan->alamat }}<br>
            {{ $perusahaan->kota }}, {{ $perusahaan->provinsi }} {{ $perusahaan->kode_pos }}
          </dd>
        </div>
        <div>
          <dt class="text-ink/50">Pimpinan</dt>
          <dd class="mt-0.5 font-medium text-ink">{{ $perusahaan->nama_pimpinan ?: '—' }}</dd>
        </div>
        <div>
          <dt class="text-ink/50">Telepon</dt>
          <dd class="mt-0.5 font-medium text-ink">{{ $perusahaan->no_telepon ?: '—' }}</dd>
        </div>
        <div>
          <dt class="text-ink/50">Email</dt>
          <dd class="mt-0.5 break-all font-medium text-ink">{{ $perusahaan->email ?: '—' }}</dd>
        </div>
        <div class="sm:col-span-2">
          <dt class="text-ink/50">Website</dt>
          <dd class="mt-0.5 font-medium">
            @if ($perusahaan->website)
              <a href="{{ $perusahaan->website }}" target="_blank" rel="noopener" class="text-primary hover:underline">{{ $perusahaan->website }}</a>
            @else
              <span class="text-ink">—</span>
            @endif
          </dd>
        </div>
      </dl>
    </div>

    {{-- Kontak PIC --}}
    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
      <h2 class="font-heading text-lg font-bold text-ink">Kontak Person (PIC)</h2>
      <dl class="mt-4 space-y-4 text-sm">
        <div>
          <dt class="text-ink/50">Nama</dt>
          <dd class="mt-0.5 font-medium text-ink">{{ $perusahaan->nama_pic }}</dd>
        </div>
        <div>
          <dt class="text-ink/50">Telepon</dt>
          <dd class="mt-0.5 font-medium text-ink">{{ $perusahaan->telepon_pic }}</dd>
        </div>
        <div>
          <dt class="text-ink/50">Email</dt>
          <dd class="mt-0.5 break-all font-medium text-ink">{{ $perusahaan->email_pic }}</dd>
        </div>
      </dl>
    </div>
  </div>

  {{-- Kerja sama (MoU) --}}
  <div class="mt-6 rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
    <h2 class="font-heading text-lg font-bold text-ink">Kerja Sama (MoU)</h2>

    @if ($perusahaan->mous->isEmpty())
      <p class="mt-4 text-center text-sm text-ink/50">Belum ada MoU dengan perusahaan ini.</p>
    @else
      <ul class="mt-4 divide-y divide-black/5">
        @foreach ($perusahaan->mous as $mou)
          <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="font-heading font-semibold text-ink">{{ $mou->judul }}</p>
              <p class="mt-0.5 text-xs text-ink/50">
                {{ $mou->nomor_mou }} &nbsp;·&nbsp; {{ $mou->tanggal_mulai->format('d M Y') }} — {{ $mou->tanggal_berakhir->format('d M Y') }}
              </p>
            </div>
            <span class="inline-flex w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $mou->status->value === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-ink/10 text-ink/60' }}">
              {{ $mou->status->label() }}
            </span>
          </li>
        @endforeach
      </ul>
    @endif
  </div>

  {{-- Lowongan terbuka --}}
  <div class="mt-6 rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
    <h2 class="font-heading text-lg font-bold text-ink">Lowongan Terbuka</h2>

    @if ($lowongan->isEmpty())
      <p class="mt-4 text-center text-sm text-ink/50">Saat ini tidak ada lowongan terbuka dari perusahaan ini.</p>
    @else
      <div class="mt-4 grid gap-4 md:grid-cols-2">
        @foreach ($lowongan as $loker)
          <article class="flex flex-col rounded-xl border border-black/5 bg-paper p-5">
            <h3 class="font-heading font-semibold text-ink">{{ $loker->judul_lowongan }}</h3>

            <div class="mt-2 flex flex-wrap gap-2 text-xs">
              <span class="rounded-full bg-primary/10 px-2.5 py-1 font-semibold text-primary">{{ $loker->jenis_kerja->label() }}</span>
              <span class="rounded-full bg-ink/10 px-2.5 py-1 font-semibold text-ink/60"><i class="fa-solid fa-location-dot me-1"></i>{{ $loker->lokasi_kerja }}</span>
              @if ($loker->kuota)
                <span class="rounded-full bg-ink/10 px-2.5 py-1 font-semibold text-ink/60">Kuota {{ $loker->kuota }}</span>
              @endif
            </div>

            <p class="mt-3 flex-1 text-sm leading-relaxed text-ink/70">{{ $loker->deskripsi_pekerjaan }}</p>

            <p class="mt-3 text-xs font-semibold text-accent">
              <i class="fa-regular fa-calendar me-1"></i> Pendaftaran sampai {{ $loker->batas_pendaftaran->format('d M Y') }}
            </p>

            @if ($loker->link_gform)
              <a href="{{ $loker->link_gform }}" target="_blank" rel="noopener"
                 class="mt-4 inline-flex w-fit items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">
                Daftar <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
              </a>
            @endif
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
