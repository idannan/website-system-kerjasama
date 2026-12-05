@extends('layouts.master')

@section('title', $berita->judul . ' — Berita & Kegiatan SMK Kosgoro')

@php
  use Carbon\Carbon;
  $tgl = $berita->published_at ?? $berita->created_at ?? now();
  $fotoUrl = $berita->foto ? asset('storage/' . $berita->foto) : asset('images/gambarsekolah.jpg');
@endphp

@push('styles')
<style>
  .prose-konten {
    color: #1f2937;
    font-size: 1.05rem;
    line-height: 1.8;
  }
  .prose-konten p {
    margin-bottom: 1.25rem;
  }
  .prose-konten h1, .prose-konten h2, .prose-konten h3, .prose-konten h4 {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: #0b3e85;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
    line-height: 1.3;
  }
  .prose-konten h1 { font-size: 1.75rem; }
  .prose-konten h2 { font-size: 1.5rem; }
  .prose-konten h3 { font-size: 1.25rem; }
  .prose-konten ul {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-bottom: 1.25rem;
  }
  .prose-konten ol {
    list-style-type: decimal;
    padding-left: 1.5rem;
    margin-bottom: 1.25rem;
  }
  .prose-konten li {
    margin-bottom: 0.35rem;
  }
  .prose-konten blockquote {
    border-left: 4px solid #1361c4;
    padding: 0.75rem 1.25rem;
    background-color: rgba(19, 97, 196, 0.05);
    border-radius: 0 0.5rem 0.5rem 0;
    font-style: italic;
    color: #1e3a8a;
    margin: 1.5rem 0;
  }
  .prose-konten img {
    border-radius: 0.75rem;
    margin: 1.5rem auto;
    max-width: 100%;
    height: auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }
  .prose-konten pre {
    background-color: #1e293b;
    color: #f8fafc;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    font-size: 0.9rem;
    margin: 1.25rem 0;
  }
  .prose-konten a {
    color: #1361c4;
    text-decoration: underline;
    font-weight: 500;
  }
  .prose-konten a:hover {
    color: #0b3e85;
  }
</style>
@endpush

@section('content')

{{-- ============ HEADER / HERO ============ --}}
<section class="hero relative overflow-hidden text-white pt-14 pb-20">
  <i class="fa-solid fa-gear hero-gear text-[180px] -right-10 top-6 hidden md:block"></i>

  <div class="max-w-5xl mx-auto px-6 relative">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs md:text-sm text-white/70 mb-4" aria-label="Breadcrumb">
      <a href="{{ route('beranda') }}" class="hover:text-accent transition">Beranda</a>
      <span>/</span>
      <a href="{{ route('berita') }}" class="hover:text-accent transition">Berita & Kegiatan</a>
      <span>/</span>
      <span class="text-white truncate max-w-xs md:max-w-md">{{ $berita->kategori->label() }}</span>
    </nav>

    {{-- Kategori Badge --}}
    <div class="inline-flex items-center gap-2 rounded-full bg-accent px-3 py-1 text-xs font-bold uppercase tracking-wider text-white shadow-sm mb-4">
      <i class="fa-solid {{ $berita->ikon() }}"></i>
      <span>{{ $berita->kategori->label() }}</span>
    </div>

    {{-- Judul Utama --}}
    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl md:text-4xl lg:text-5xl leading-tight text-white max-w-4xl">
      {{ $berita->judul }}
    </h1>

    {{-- Meta Informasi --}}
    <div class="mt-6 flex flex-wrap items-center gap-y-3 gap-x-6 text-xs md:text-sm text-white/80 border-t border-white/15 pt-4">
      <div class="flex items-center gap-2">
        <i class="fa-solid fa-user-pen text-accent"></i>
        <span>{{ $berita->penulis }}</span>
      </div>
      <div class="flex items-center gap-2">
        <i class="fa-solid fa-calendar-day text-accent"></i>
        <time datetime="{{ $tgl->format('Y-m-d') }}">{{ $tgl->translatedFormat('l, d F Y') }}</time>
      </div>
      <div class="flex items-center gap-2">
        <i class="fa-solid fa-clock text-accent"></i>
        <span>{{ $berita->menit_baca }} menit baca</span>
      </div>
      @unless($berita->is_published)
        <span class="rounded-full bg-amber-400 px-2.5 py-0.5 text-xs font-bold text-ink">
          Mode Preview Draft
        </span>
      @endunless
    </div>
  </div>
</section>

{{-- ============ KONTEN ARTIKEL ============ --}}
<section class="max-w-5xl mx-auto px-6 py-12 -mt-8 relative z-10">
  <div class="grid lg:grid-cols-[1fr,20rem] gap-10 items-start">

    {{-- Kolom Kiri: Artikel Lengkap --}}
    <article class="rounded-2xl border border-black/5 bg-white p-6 sm:p-9 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
      {{-- Foto Sampul --}}
      <figure class="mb-8 overflow-hidden rounded-xl bg-paper shadow-sm">
        <img src="{{ $fotoUrl }}" alt="{{ $berita->judul }}" class="w-full max-h-[460px] object-cover">
        <figcaption class="px-4 py-2.5 text-xs italic text-ink/60 bg-paper/80 border-t border-black/5 flex items-center justify-between">
          <span><strong class="font-semibold text-ink/80 not-italic">Dokumentasi:</strong> {{ $berita->penulis }}</span>
          <span class="text-ink/40">{{ $tgl->translatedFormat('d M Y') }}</span>
        </figcaption>
      </figure>

      {{-- Ringkasan Pendahuluan --}}
      @if ($berita->ringkas)
        <div class="mb-8 rounded-xl border-l-4 border-primary bg-primary/5 p-5 text-base italic leading-relaxed text-ink/85">
          {{ $berita->ringkas }}
        </div>
      @endif

      {{-- Poin-poin Sorotan (jika ada) --}}
      @if (!empty($berita->poin) && count(array_filter($berita->poin)) > 0)
        <div class="mb-8 rounded-xl border border-accent/30 bg-amber-50/70 p-5">
          <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-accent-dark mb-3">
            <i class="fa-solid fa-thumbtack text-accent"></i>
            <span>Poin Utama Kegiatan</span>
          </div>
          <ul class="space-y-2">
            @foreach (array_filter($berita->poin) as $poin)
              <li class="flex items-start gap-2.5 text-sm text-ink/85">
                <i class="fa-solid fa-circle-check text-accent mt-1 shrink-0 text-xs"></i>
                <span class="font-medium">{{ $poin }}</span>
              </li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Isi Berita Lengkap (Render HTML dari WYSIWYG) --}}
      <div class="prose-konten border-b border-black/10 pb-8">
        @if ($berita->isi)
          {!! $berita->isi !!}
        @else
          <p class="leading-relaxed">{{ $berita->ringkas }}</p>
        @endif
      </div>

      {{-- Share & Kembali --}}
      <div class="mt-8 flex flex-wrap items-center justify-between gap-4" x-data="{ copied: false }">
        <a href="{{ route('berita') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-black/10 bg-paper px-4 py-2 text-sm font-semibold text-ink/70 transition hover:border-primary hover:text-primary">
          <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
        </a>

        <div class="flex items-center gap-2">
          <span class="text-xs font-medium text-ink/60">Bagikan:</span>
          {{-- WhatsApp --}}
          <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' ' . url()->current()) }}"
             target="_blank" rel="noopener"
             class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-500 text-white transition hover:bg-emerald-600"
             title="Bagikan ke WhatsApp">
            <i class="fa-brands fa-whatsapp text-sm"></i>
          </a>
          {{-- Copy Link --}}
          <button type="button"
                  @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2500)"
                  class="flex h-9 w-9 items-center justify-center rounded-lg bg-paper border border-black/10 text-ink/70 transition hover:bg-primary hover:text-white hover:border-primary"
                  title="Salin tautan">
            <i class="fa-solid fa-link text-xs" x-show="!copied"></i>
            <i class="fa-solid fa-check text-xs text-emerald-600" x-show="copied" x-cloak></i>
          </button>
        </div>
      </div>
    </article>

    {{-- Kolom Kanan: Sidebar Berita Terkait & CTA --}}
    <aside class="space-y-6">
      {{-- Berita Lainnya --}}
      <div class="rounded-2xl border border-black/5 bg-white p-5 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
        <h2 class="font-heading font-bold text-base text-ink pb-3 border-b border-black/5 flex items-center gap-2">
          <i class="fa-solid fa-newspaper text-primary"></i> Berita Lainnya
        </h2>

        @if ($beritaTerkait->isEmpty())
          <p class="mt-4 text-xs text-ink/50 italic">Belum ada berita lainnya.</p>
        @else
          <div class="mt-4 divide-y divide-black/5 space-y-4">
            @foreach ($beritaTerkait as $terkait)
              <article class="pt-4 first:pt-0 group">
                <a href="{{ route('berita.detail', $terkait->slug) }}" class="flex gap-3 items-start">
                  @if ($terkait->foto)
                    <img src="{{ asset('storage/' . $terkait->foto) }}" alt="{{ $terkait->judul }}"
                         class="h-16 w-20 shrink-0 rounded-lg object-cover">
                  @else
                    <div class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                      <i class="fa-solid {{ $terkait->ikon() }} text-lg"></i>
                    </div>
                  @endif
                  <div class="flex-1 min-w-0">
                    <span class="inline-block rounded bg-primary/10 px-1.5 py-0.5 text-[10px] font-semibold text-primary">
                      {{ $terkait->kategori->label() }}
                    </span>
                    <h3 class="font-heading text-xs font-semibold text-ink line-clamp-2 mt-1 group-hover:text-primary transition">
                      {{ $terkait->judul }}
                    </h3>
                    <p class="text-[11px] text-ink/40 mt-1">
                      {{ ($terkait->published_at ?? $terkait->created_at)->translatedFormat('d M Y') }}
                    </p>
                  </div>
                </a>
              </article>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Card BKK SMK Kosgoro --}}
      <div class="rounded-2xl bg-gradient-to-br from-primary to-primary-dark p-6 text-white shadow-lg">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white mb-3">
          <i class="fa-solid fa-handshake text-lg"></i>
        </span>
        <h3 class="font-heading font-bold text-base leading-snug">Kerja Sama Industri SMK Kosgoro</h3>
        <p class="mt-2 text-xs leading-relaxed text-white/80">
          Membuka peluang kemitraan prakerin, rekrutmen lulusan, guru tamu, dan penyelarasan kurikulum bersama industri.
        </p>
        <a href="{{ route('kontak') }}"
           class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-xs font-bold text-primary transition hover:bg-accent hover:text-white">
          <span>Hubungi Tim Kerja Sama</span>
          <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
      </div>
    </aside>

  </div>
</section>

@endsection
