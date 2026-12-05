@extends('layouts.master')

@section('title', 'Berita & Kegiatan | SMK Kosgoro')

@php
  use Carbon\Carbon;

  $items = ($beritas ?? collect())->map(function ($b) {
      if (is_array($b)) return $b;
      return [
          'slug' => $b->slug,
          'judul' => $b->judul,
          'kategori' => $b->kategori instanceof \App\Enums\BeritaKategori ? $b->kategori->value : (string) $b->kategori,
          'tanggal' => ($b->published_at ?? $b->created_at ?? now())->format('Y-m-d'),
          'ringkas' => $b->ringkas,
          'penulis' => $b->penulis,
          'baca' => $b->menit_baca,
          'ikon' => $b->ikon(),
          'poin' => $b->poin ?? [],
          'foto' => $b->foto ? asset('storage/' . $b->foto) : null,
      ];
  })->values()->all();

  if (empty($items)) {
      $items = [
        ['slug' => '', 'judul' => 'SMK Kosgoro dan PT Nusantara Otomotif tandatangani perpanjangan MoU tiga tahun', 'kategori' => 'Kerja sama', 'tanggal' => '2026-09-24',
         'ringkas' => 'Perpanjangan MoU mencakup penempatan prakerin, guru tamu dari industri, dan penyusunan ulang materi praktik kendaraan ringan.', 'penulis' => 'Humas Sekolah', 'baca' => 4, 'ikon' => 'fa-handshake',
         'poin' => ['Penempatan prakerin siswa', 'Guru tamu dari industri', 'Materi praktik kendaraan ringan disusun ulang'], 'foto' => null],
      ];
  }

  $utama = $items[0];
  $daftar = array_slice($items, 1);
  $kategori = collect($items)->countBy('kategori');
  $tgl = fn($t) => Carbon::parse($t)->locale('id');

  // Dua kata terakhir judul utama diberi stabilo
  $kataJudul   = explode(' ', $utama['judul']);
  $nSorot      = min(2, max(count($kataJudul) - 1, 0));
  $judulAwal   = implode(' ', array_slice($kataJudul, 0, count($kataJudul) - $nSorot));
  $judulSorot  = implode(' ', array_slice($kataJudul, count($kataJudul) - $nSorot));
  $nomorEdisi  = 'BRT/' . $tgl($utama['tanggal'])->format('Y') . '/' . $tgl($utama['tanggal'])->format('md');
@endphp

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&display=swap" rel="stylesheet">
<style>
  @keyframes itemPop { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
  .item-pop { animation: itemPop .35s ease both; }
  @keyframes stampIn { from { opacity: 0; transform: rotate(-26deg) scale(1.8); } to { opacity: 1; transform: rotate(-9deg) scale(1); } }
  .stamp { transform: rotate(-9deg); animation: stampIn .6s cubic-bezier(.2,.9,.3,1.15) 1s both; }

  .tulisan-tangan { font-family: 'Caveat', cursive; }
  .label-form { font-size: 10.5px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: rgba(15,30,60,.45); }

  /* Meja redaksi: titik-titik yang "menyala" di dekat kursor (sama seperti map arsip testimoni) */
  .meja { position: relative; background-color: #edf1f8; background-image: radial-gradient(rgba(15,60,130,.09) 1.4px, transparent 1.6px); background-size: 22px 22px; }
  .meja::before { content: ''; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; transition: opacity .4s ease;
    background-image: radial-gradient(rgba(30,100,220,.55) 1.5px, transparent 1.7px); background-size: 22px 22px;
    -webkit-mask-image: radial-gradient(190px circle at var(--sx, -400px) var(--sy, -400px), #000, transparent);
            mask-image: radial-gradient(190px circle at var(--sx, -400px) var(--sy, -400px), #000, transparent); }
  .meja:hover::before { opacity: 1; }

  /* Judul: dua kata terakhir disapu stabilo */
  .stabilo { padding: 0 .1em; margin: 0 -.1em; -webkit-box-decoration-break: clone; box-decoration-break: clone;
    background: linear-gradient(transparent 56%, rgba(224,146,95,.55) 56% 93%, transparent 93%) no-repeat 0 0 / 0% 100%;
    animation: stabilo .9s cubic-bezier(.4,0,.2,1) 1.1s forwards; }
  @keyframes stabilo { to { background-size: 100% 100%; } }

  /* Foto pers: miring, bertitik halftone, ikut menunduk ke arah kursor */
  .foto-pers { --rx: 0; --ry: 0; position: relative; transform: rotate(-1.4deg); background: #fff; padding: .6rem .6rem .5rem;
    box-shadow: 0 1px 2px rgba(15,30,60,.15), 0 18px 28px -14px rgba(15,30,60,.4);
    animation: jatuh .95s cubic-bezier(.2,1.25,.3,1) .15s backwards; --r: -1.4deg; transition: transform .5s cubic-bezier(.2,1.2,.3,1), box-shadow .5s ease; }
  .foto-pers:hover { transform: perspective(1100px) rotateX(calc(var(--rx) * 1deg)) rotateY(calc(var(--ry) * 1deg)) scale(1.015); transition: transform .18s ease-out; }
  .foto-pers .jepret { position: relative; overflow: hidden; aspect-ratio: 5 / 4; }
  .foto-pers .jepret img { width: 100%; height: 100%; object-fit: cover; filter: contrast(1.06) saturate(.92); }
  .foto-pers .jepret::after { content: ''; position: absolute; inset: 0; pointer-events: none; mix-blend-mode: multiply;
    background-image: radial-gradient(rgba(11,61,145,.55) 1.1px, transparent 1.4px); background-size: 6px 6px;
    -webkit-mask-image: linear-gradient(135deg, #000 0%, transparent 42%); mask-image: linear-gradient(135deg, #000 0%, transparent 42%); }
  .selotip-b { position: absolute; top: -13px; width: 92px; height: 26px; background: rgba(224,146,95,.4); border: 1px solid rgba(224,146,95,.35); z-index: 2;
    clip-path: polygon(0 8%, 4% 0, 8% 10%, 12% 0, 92% 0, 96% 10%, 100% 0, 100% 92%, 96% 100%, 92% 90%, 88% 100%, 8% 100%, 4% 90%, 0 100%); }
  .tag-foto { position: absolute; left: 1.1rem; top: 1.1rem; z-index: 2; background: rgba(255,255,255,.92); padding: .15rem .55rem; transform: rotate(-2deg); box-shadow: 0 2px 6px rgba(15,30,60,.18); }

  /* Kertas naskah: lembar berlubang, jatuh ke meja */
  .naskah { --r: .7deg; position: relative; background: linear-gradient(180deg, #fff 0%, #fffdf9 100%); transform: rotate(var(--r));
    box-shadow: 0 1px 2px rgba(15,60,130,.12), 0 22px 34px -18px rgba(15,60,130,.35); animation: jatuh .95s cubic-bezier(.2,1.25,.3,1) .45s backwards; }
  .lubang { position: absolute; left: .8rem; width: 14px; height: 14px; border-radius: 50%; background: #edf1f8; box-shadow: inset 0 2px 3px rgba(15,60,130,.35), 0 1px 0 #fff; }
  .naskah-kop { border-bottom: 4px double rgba(21,101,192,.28); }
  .cap-huruf::first-letter { float: left; font-weight: 800; font-size: 3.5rem; line-height: .78; padding: .25rem .5rem 0 0; color: #0b57c2; }

  /* Lembar sorotan: catatan ditempel paku payung, poin dicentang tangan */
  .sorot { --r: -1.3deg; position: relative; background: #fffbea; transform: rotate(var(--r)); padding: 1.5rem 1.25rem .75rem;
    box-shadow: 0 1px 2px rgba(15,60,130,.12), 0 18px 28px -16px rgba(15,60,130,.38); animation: jatuh .95s cubic-bezier(.2,1.25,.3,1) .75s backwards; transition: transform .5s cubic-bezier(.2,1.2,.3,1); }
  .sorot:hover { transform: rotate(0deg) translateY(-4px); }
  .paku { position: absolute; top: -9px; left: 50%; width: 18px; height: 18px; margin-left: -9px; border-radius: 50%;
    background: radial-gradient(circle at 35% 30%, #ff9c8a, #d65c5c 58%, #a53a3a); box-shadow: 0 5px 5px -1px rgba(0,0,0,.3); }
  .sorot li { border-bottom: 1px dashed rgba(15,60,130,.22); }
  .sorot li:last-child { border-bottom: 0; }
  .centang { flex: none; width: 1.3rem; height: 1.3rem; margin-top: .1rem; overflow: visible; }
  .centang path { fill: none; stroke: #d65c5c; stroke-width: 3.2; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 1; stroke-dashoffset: 1;
    animation: pena .5s cubic-bezier(.4,0,.2,1) calc(var(--i) * .28s + 1.5s) forwards; }
  @keyframes pena { to { stroke-dashoffset: 0; } }

  @keyframes jatuh { from { opacity: 0; transform: translateY(-46px) scale(1.06) rotate(calc(var(--r) * -3)); } to { opacity: 1; transform: rotate(var(--r)); } }


  /* ===== Arsip berita: papan kliping dengan benang merah ===== */
  .benang { position: relative; }
  @media (min-width: 768px) {
    .benang { padding-left: 3rem; }
    .benang::before { content: ''; position: absolute; left: .45rem; top: 1.2rem; bottom: 1.2rem; border-left: 2px solid #d65c5c; filter: drop-shadow(1px 2px 1px rgba(15,30,60,.25)); }
  }
  .klip { --c: #1565c0; --r: 0deg; position: relative; display: grid; grid-template-columns: 4.5rem 1fr; background: linear-gradient(180deg, #fff, #fffdf9);
    border-radius: 3px; transform: rotate(var(--r)); box-shadow: 0 1px 2px rgba(15,60,130,.12), 0 14px 22px -14px rgba(15,60,130,.35);
    transition: transform .5s cubic-bezier(.2,1.2,.3,1), box-shadow .5s ease; }
  .klip:hover { transform: rotate(0deg) translate(5px, -4px); box-shadow: 0 1px 2px rgba(15,60,130,.12), 0 22px 30px -14px color-mix(in srgb, var(--c) 45%, rgba(15,60,130,.3)); }
  .klip .pin-benang { position: absolute; left: -3.05rem; top: 1.35rem; width: 16px; height: 16px; border-radius: 50%; z-index: 2;
    background: radial-gradient(circle at 35% 30%, #ff9c8a, #d65c5c 58%, #a53a3a); box-shadow: 0 4px 4px -1px rgba(0,0,0,.3); }
  .klip .pin-benang::after { content: ''; position: absolute; left: 100%; top: 50%; width: 2.05rem; border-top: 2px solid #d65c5c; }

  /* Lembar tanggal sobek */
  .klip .tgl { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1rem .4rem; text-align: center;
    background: color-mix(in srgb, var(--c) 11%, #fff); color: var(--c); border-right: 2px dashed color-mix(in srgb, var(--c) 45%, transparent); border-radius: 3px 0 0 3px;
    transition: background .4s ease, color .4s ease; }
  .klip .tgl::before, .klip .tgl::after { content: ''; position: absolute; right: -9px; width: 16px; height: 16px; border-radius: 50%; background: #edf1f8; box-shadow: inset 0 2px 3px rgba(15,60,130,.22); }
  .klip .tgl::before { top: -8px; } .klip .tgl::after { bottom: -8px; }
  .klip:hover .tgl { background: var(--c); color: #fff; }

  .klip .klip-ikon { position: absolute; right: 1rem; bottom: .6rem; font-size: 3.6rem; color: color-mix(in srgb, var(--c) 10%, transparent); transform: rotate(-12deg);
    transition: transform .6s cubic-bezier(.2,1.2,.3,1), color .4s ease; pointer-events: none; }
  .klip:hover .klip-ikon { transform: rotate(0deg) scale(1.15); color: color-mix(in srgb, var(--c) 18%, transparent); }
  .klip h3 a::after { content: ''; position: absolute; inset: 0; border-radius: inherit; }
  .klip:hover h3 a { color: var(--c); }
  .klip .baca { color: var(--c); }
  .klip .baca i { transition: transform .3s ease; }
  .klip:hover .baca i { transform: translateX(5px); }

  /* Kartu indeks (pencarian + kategori) */
  .indeks { position: relative; background: #fffbea; transform: rotate(1deg); padding: 1.75rem 1.25rem 1rem; border-radius: 3px;
    box-shadow: 0 1px 2px rgba(15,60,130,.12), 0 18px 28px -16px rgba(15,60,130,.38); }
  .indeks .paku { position: absolute; top: -9px; left: 50%; width: 18px; height: 18px; margin-left: -9px; border-radius: 50%;
    background: radial-gradient(circle at 35% 30%, #ff9c8a, #d65c5c 58%, #a53a3a); box-shadow: 0 5px 5px -1px rgba(0,0,0,.3); }
  .indeks .cari { display: flex; align-items: center; gap: .5rem; border-bottom: 2px dashed rgba(15,60,130,.3); padding-bottom: .15rem; transition: border-color .3s ease; }
  .indeks .cari:focus-within { border-color: #1565c0; }
  .indeks .cari input { width: 100%; background: transparent; outline: none; font-family: 'Caveat', cursive; font-size: 1.4rem; color: #0b3d91; }
  .indeks .cari input::placeholder { color: rgba(15,30,60,.35); }
  .filter-btn { display: flex; align-items: center; justify-content: space-between; gap: 1rem; width: auto; padding: .15rem .25rem; color: rgba(15,30,60,.7); }
  .filter-btn .nama { font-family: 'Caveat', cursive; font-size: 1.45rem; line-height: 1.3; padding: 0 .2rem; margin: 0 -.2rem;
    background: linear-gradient(transparent 52%, rgba(224,146,95,.55) 52% 92%, transparent 92%) no-repeat 0 0 / 0% 100%; transition: background-size .45s cubic-bezier(.4,0,.2,1); }
  .filter-btn:hover .nama { background-size: 100% 100%; background-color: transparent; opacity: .75; }
  .filter-btn[aria-pressed="true"] { color: #0b3d91; }
  .filter-btn[aria-pressed="true"] .nama { background-size: 100% 100%; opacity: 1; }
  .filter-btn .jml { font-size: 11px; font-weight: 700; min-width: 1.4rem; text-align: center; padding: .1rem .35rem; border-radius: 999px; background: rgba(15,60,130,.08); }
  .filter-btn[aria-pressed="true"] .jml { background: #0b3d91; color: #fff; }
  .filter-btn:focus-visible { outline: 2px solid #1565c0; outline-offset: 2px; border-radius: 4px; }

  .ticker-track { display: flex; width: max-content; animation: ticker 55s linear infinite; }
  .ticker:hover .ticker-track { animation-play-state: paused; }
  @keyframes ticker { to { transform: translateX(-50%); } }

  @media (prefers-reduced-motion: reduce) {
    .klip, .klip .tgl, .klip .klip-ikon, .filter-btn .nama { transition: none; }
    .item-pop, .stamp, .foto-pers, .naskah, .sorot, .ticker-track { animation: none; }
    .stabilo { animation: none; background-size: 100% 100%; }
    .centang path { animation: none; stroke-dashoffset: 0; }
    .foto-pers, .sorot { transition: none; }
    .ticker { overflow-x: auto; }
  }
</style>
@endpush

@section('content')

{{-- ============ HEADER HALAMAN ============ --}}
<section class="hero relative overflow-hidden text-white pt-16 pb-28">
  <i class="fa-solid fa-gear hero-gear text-[220px] -right-10 top-8 hidden md:block"></i>
  <i class="fa-solid fa-gear hero-gear text-[110px] right-64 bottom-10 hidden md:block"></i>

  <div class="max-w-7xl mx-auto px-6 relative">
    <p class="wow animate__fadeIn text-white/70 text-sm mb-3">Beranda / Berita</p>
    <h1 class="wow animate__fadeInLeft font-heading font-bold text-3xl md:text-5xl leading-tight max-w-3xl"
        data-wow-delay=".15s" data-wow-duration=".9s">
      Catatan kegiatan kerja sama kami dengan dunia industri
    </h1>
    <p class="wow animate__fadeInUp mt-5 text-white/80 max-w-xl" data-wow-delay=".45s">
      Penandatanganan MoU, keberangkatan prakerin, bursa kerja, dan kunjungan industri, ditulis apa adanya oleh tim sekolah.
    </p>
  </div>
</section>

{{-- ============ BERITA UTAMA: meja redaksi ============ --}}
<section class="max-w-7xl mx-auto px-6 -mt-16 relative z-10">
  <article class="wow animate__fadeInUp rounded-md shadow-2xl overflow-hidden border-t-8 border-primary" data-wow-duration=".9s">
    <div id="mejaRedaksi" class="meja px-6 md:px-10 pt-5 pb-9 md:pb-10">
      <div class="relative z-10">

        {{-- Kepala halaman --}}
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-b-4 border-double border-primary/25 pb-3">
          <p class="inline-flex items-center gap-2.5 text-[11px] font-bold uppercase tracking-[.18em] text-white bg-red-600 px-2.5 py-1">
            <span class="relative flex h-2 w-2"><span class="motion-safe:animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-white"></span></span>
            Berita utama
          </p>
          <p class="label-form">SMK Kosgoro · Kabar Kerja Sama</p>
          <p class="label-form">{{ $tgl($utama['tanggal'])->translatedFormat('l, d F Y') }}</p>
        </div>

        {{-- Judul --}}
        <div class="pt-5 pb-7 max-w-4xl">
          <span class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-[.16em] text-primary">
            <span class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-[11px]"><i class="fa-solid {{ $utama['ikon'] }}"></i></span>
            {{ $utama['kategori'] }}
          </span>
          <h2 class="font-heading font-bold text-2xl md:text-[2.2rem] leading-[1.15] mt-3 text-ink">
            <a href="{{ !empty($utama['slug']) ? route('berita.detail', $utama['slug']) : '#' }}" class="hover:text-primary transition">{{ $judulAwal }} <span class="stabilo">{{ $judulSorot }}</span></a>
          </h2>
        </div>

        <div class="grid lg:grid-cols-12 gap-y-10 items-start">

          {{-- Foto pers --}}
          <figure class="lg:col-span-7 relative z-0">
            <div class="foto-pers" id="fotoPers">
              <span class="selotip-b left-10 -rotate-3" aria-hidden="true"></span>
              <span class="selotip-b right-10 rotate-2" aria-hidden="true"></span>
              <div class="jepret">
                <img src="{{ $utama['foto'] ?? asset('images/gambarsekolah.jpg') }}" alt="{{ $utama['judul'] }}">
                <span class="tag-foto label-form !text-ink/70">Foto 01</span>
              </div>
              <figcaption class="px-1 pt-2.5 pb-1 text-xs italic text-ink/60">
                <span class="not-italic font-bold uppercase tracking-wider text-ink/80">Foto:</span> halaman SMK Kosgoro, dokumentasi sekolah.
              </figcaption>

              {{-- Cap tanggal --}}
              <div class="stamp absolute bottom-14 right-3 w-20 h-20 rounded-full bg-white/95 border-4 border-accent shadow-lg flex items-center justify-center text-center">
                <div class="absolute inset-1.5 rounded-full border border-dashed border-accent"></div>
                <div class="relative">
                  <p class="font-heading font-bold text-2xl leading-none text-primary">{{ $tgl($utama['tanggal'])->format('d') }}</p>
                  <p class="text-[11px] font-medium text-ink/70 mt-1">{{ $tgl($utama['tanggal'])->translatedFormat('M Y') }}</p>
                </div>
              </div>
            </div>
          </figure>

          {{-- Naskah + sorotan, menumpuk di atas meja --}}
          <div class="lg:col-span-5 lg:-ml-12 lg:mt-8 relative z-10 space-y-7">

            <div class="naskah rounded-sm border-t-4 border-primary p-5 md:p-6 md:pl-11">
              <span class="selotip-b left-1/2 -ml-12 rotate-1" aria-hidden="true"></span>
              <span class="lubang hidden md:block" style="top: 28%" aria-hidden="true"></span>
              <span class="lubang hidden md:block" style="top: 72%" aria-hidden="true"></span>

              <div class="naskah-kop flex flex-wrap items-end justify-between gap-2 pb-3">
                <p class="label-form">SMK Kosgoro · Redaksi</p>
                <p class="rounded border border-dashed border-primary/35 px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-ink/55">No. {{ $nomorEdisi }}</p>
              </div>

              <div class="mt-3 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 text-xs text-ink/65">
                <p class="flex items-baseline gap-2">
                  <span class="label-form">Dilaporkan oleh</span>
                  <span class="tulisan-tangan text-xl leading-none text-primary-dark -rotate-1">{{ $utama['penulis'] }}</span>
                </p>
                <p class="inline-flex items-center gap-2" title="{{ $utama['baca'] }} menit baca">
                  <span class="flex gap-0.5" aria-hidden="true">
                    @for ($i = 1; $i <= 5; $i++)
                      <span class="h-3 w-1 rounded-sm {{ $i <= min($utama['baca'], 5) ? 'bg-accent' : 'bg-ink/15' }}"></span>
                    @endfor
                  </span>
                  {{ $utama['baca'] }} menit baca
                </p>
              </div>

              <p class="mt-4 text-[10px] font-bold uppercase tracking-[.16em] text-accent">{{ $tgl($utama['tanggal'])->translatedFormat('d F Y') }} —</p>
              <p class="cap-huruf mt-1.5 text-base leading-[1.65] text-ink/85">{{ $utama['ringkas'] }}</p>

              <a href="{{ !empty($utama['slug']) ? route('berita.detail', $utama['slug']) : '#' }}" class="group mt-4 inline-flex items-center gap-3 border-b-2 border-primary pb-1 font-heading text-sm font-semibold text-primary transition hover:gap-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary">
                Lanjutkan membaca <i class="fa-solid fa-arrow-right-long text-xs"></i>
              </a>
            </div>

            @if (!empty($utama['poin']))
              <aside class="sorot rounded-sm lg:ml-10">
                <span class="paku" aria-hidden="true"></span>
                <p class="inline-block bg-ink text-white text-[10px] font-bold uppercase tracking-[.2em] px-2 py-1">Sorotan</p>
                <h3 class="font-heading font-bold text-lg mt-1.5 text-ink">Isi kesepakatan</h3>
                <ol class="mt-2">
                  @foreach ($utama['poin'] as $p)
                    <li class="flex items-start gap-2.5 py-1.5">
                      <svg class="centang" viewBox="0 0 24 24" style="--i: {{ $loop->index }}" aria-hidden="true"><path pathLength="1" d="M3 13 L9.5 19 L21 4"/></svg>
                      <span class="tulisan-tangan text-[1.3rem] leading-[1.15] text-primary-dark">{{ $p }}</span>
                    </li>
                  @endforeach
                </ol>
              </aside>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Pita berita terbaru --}}
    <div class="ticker flex items-stretch bg-ink text-white overflow-hidden" aria-label="Berita lainnya">
      <span class="relative z-10 shrink-0 bg-accent px-4 flex items-center text-[11px] font-bold uppercase tracking-[.18em]">Terbaru</span>
      <div class="overflow-hidden flex-1">
        <div class="ticker-track py-3 text-sm">
          @for ($u = 0; $u < 2; $u++)
            <div class="flex shrink-0 items-center" @if ($u) aria-hidden="true" @endif>
              @foreach ($daftar as $d)
                <a href="{{ !empty($d['slug']) ? route('berita.detail', $d['slug']) : '#' }}" class="px-6 whitespace-nowrap hover:text-accent transition">{{ $d['judul'] }}</a><span class="text-accent text-xs">◆</span>
              @endforeach
            </div>
          @endfor
        </div>
      </div>
    </div>
  </article>
</section>

{{-- ============ ARSIP BERITA: papan kliping ============ --}}
@php
  $warnaKat = ['Kerja sama' => '#1565c0', 'Prakerin' => '#059669', 'Rekrutmen' => '#4f46e5', 'Kelas industri' => '#d97706'];
  $miringKlip = [-.7, .5, -.4, .6, -.5];
@endphp
<section class="max-w-7xl mx-auto px-6 pb-20 pt-6">
  <div id="mejaArsip" class="meja rounded-2xl border border-black/10 p-6 pt-8 md:p-10">
    <div class="relative z-10">

      <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2 border-b-4 border-double border-primary/25 pb-4 mb-9">
        <div>
          <p class="label-form">Arsip redaksi</p>
          <h2 class="font-heading font-bold text-2xl md:text-3xl text-ink mt-1">Berita sebelumnya</h2>
        </div>
        <p class="tulisan-tangan text-2xl text-accent -rotate-2"><span id="jumlahKliping">{{ count($daftar) }}</span> kliping tersimpan</p>
      </div>

      <div class="grid lg:grid-cols-[1fr,16rem] gap-x-12 gap-y-10">

        {{-- Daftar kliping --}}
        <div class="lg:order-1">
          <div id="daftarBerita" class="benang space-y-7">
            @foreach ($daftar as $b)
              <div class="berita-item wow animate__fadeInUp" data-kategori="{{ Str::slug($b['kategori']) }}"
                   data-judul="{{ Str::lower($b['judul']) }}" data-wow-delay="{{ ($loop->index % 3) * 0.1 }}s">
                <article class="klip" style="--c: {{ $warnaKat[$b['kategori']] ?? '#0284c7' }}; --r: {{ $miringKlip[$loop->index % 5] }}deg">
                  <span class="pin-benang hidden md:block" aria-hidden="true"></span>

                  <div class="tgl">
                    <p class="font-heading font-bold text-3xl leading-none">{{ $tgl($b['tanggal'])->format('d') }}</p>
                    <p class="text-[11px] font-bold uppercase tracking-wider mt-1.5">{{ $tgl($b['tanggal'])->translatedFormat('M') }}</p>
                    <p class="text-[10px] opacity-70">{{ $tgl($b['tanggal'])->format('Y') }}</p>
                  </div>

                  <div class="relative overflow-hidden p-5 pl-6">
                    <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[.14em]" style="color: var(--c)">
                      <i class="fa-solid {{ $b['ikon'] }}"></i> {{ $b['kategori'] }}
                    </span>
                    <h3 class="font-heading font-bold text-lg md:text-xl leading-snug mt-2 text-ink">
                      <a href="{{ !empty($b['slug']) ? route('berita.detail', $b['slug']) : '#' }}" class="transition hover:text-primary">{{ $b['judul'] }}</a>
                    </h3>
                    <p class="mt-2 text-sm text-ink/70 leading-relaxed max-w-prose pr-12">{{ $b['ringkas'] }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-ink/60">
                      <span class="flex items-baseline gap-1.5">
                        <span class="label-form">Oleh</span>
                        <span class="tulisan-tangan text-xl leading-none text-primary-dark">{{ $b['penulis'] }}</span>
                      </span>
                      <span class="inline-flex items-center gap-2">
                        <span class="flex gap-0.5" aria-hidden="true">
                          @for ($i = 1; $i <= 5; $i++)
                            <span class="h-2.5 w-1 rounded-sm {{ $i <= min($b['baca'], 5) ? 'bg-accent' : 'bg-ink/15' }}"></span>
                          @endfor
                        </span>
                        {{ $b['baca'] }} menit baca
                      </span>
                      <a href="{{ !empty($b['slug']) ? route('berita.detail', $b['slug']) : '#' }}" class="baca ml-auto font-heading font-semibold text-sm inline-flex items-center gap-2 hover:text-primary">Baca <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    </div>

                    <i class="fa-solid {{ $b['ikon'] }} klip-ikon" aria-hidden="true"></i>
                  </div>
                </article>
              </div>
            @endforeach
          </div>

          <div id="beritaKosong" class="hidden py-14 text-center">
            <p class="tulisan-tangan text-3xl text-primary-dark">Kliping tidak ditemukan</p>
            <p class="text-sm text-ink/60 mt-1">Ubah kata kunci atau pilih kategori Semua.</p>
            <button type="button" id="resetBerita" class="mt-4 text-sm font-medium text-primary underline underline-offset-4">Tampilkan semua berita</button>
          </div>

          {{-- Jika memakai paginasi Laravel: {{ $beritas->links() }} --}}
        </div>

        {{-- Kartu indeks: cari + kategori --}}
        <aside class="lg:order-2">
          <div class="lg:sticky lg:top-24 pt-2">
            <div class="indeks">
              <span class="paku" aria-hidden="true"></span>
              <p class="label-form">Cari arsip</p>
              <label class="cari mt-1">
                <input id="cariBerita" type="search" placeholder="ketik judul berita…">
                <i class="fa-solid fa-magnifying-glass text-xs text-primary/60"></i>
              </label>

              <p class="label-form mt-6 mb-1">Kategori</p>
              <div id="filterBerita" class="flex flex-wrap lg:flex-col gap-x-4 gap-y-1 lg:gap-0 lg:divide-y lg:divide-dashed lg:divide-primary/20" role="group" aria-label="Filter kategori berita">
                <button type="button" data-filter="semua" aria-pressed="true" class="filter-btn lg:w-full lg:py-1.5">
                  <span class="nama">Semua</span><span class="jml">{{ count($beritas) }}</span>
                </button>
                @foreach ($kategori as $nama => $jumlah)
                  <button type="button" data-filter="{{ Str::slug($nama) }}" aria-pressed="false" class="filter-btn lg:w-full lg:py-1.5">
                    <span class="nama">{{ $nama }}</span><span class="jml">{{ $jumlah }}</span>
                  </button>
                @endforeach
              </div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  // Meja redaksi: titik menyala mengikuti kursor + foto miring 3D
  (() => {
    const meja = document.getElementById('mejaRedaksi');
    const foto = document.getElementById('fotoPers');
    const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!meja || !fine || reduce) return;
    meja.addEventListener('mousemove', e => {
      const r = meja.getBoundingClientRect();
      meja.style.setProperty('--sx', (e.clientX - r.left) + 'px');
      meja.style.setProperty('--sy', (e.clientY - r.top) + 'px');
    });
    meja.addEventListener('mouseleave', () => { meja.style.setProperty('--sx', '-400px'); meja.style.setProperty('--sy', '-400px'); });
    if (foto) {
      foto.addEventListener('mousemove', e => {
        const r = foto.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        foto.style.setProperty('--ry', ((px - .5) * 8).toFixed(2));
        foto.style.setProperty('--rx', ((.5 - py) * 6).toFixed(2));
      });
      foto.addEventListener('mouseleave', () => { foto.style.setProperty('--rx', 0); foto.style.setProperty('--ry', 0); });
    }
  })();

  // Meja arsip: titik menyala mengikuti kursor
  (() => {
    const meja = document.getElementById('mejaArsip');
    if (!meja || !matchMedia('(hover: hover) and (pointer: fine)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    meja.addEventListener('mousemove', e => {
      const r = meja.getBoundingClientRect();
      meja.style.setProperty('--sx', (e.clientX - r.left) + 'px');
      meja.style.setProperty('--sy', (e.clientY - r.top) + 'px');
    });
    meja.addEventListener('mouseleave', () => { meja.style.setProperty('--sx', '-400px'); meja.style.setProperty('--sy', '-400px'); });
  })();

  // Filter kategori + pencarian judul
  (() => {
    const buttons = document.querySelectorAll('.filter-btn');
    const items   = document.querySelectorAll('.berita-item');
    const input   = document.getElementById('cariBerita');
    const kosong  = document.getElementById('beritaKosong');
    const reset   = document.getElementById('resetBerita');
    const jumlah  = document.getElementById('jumlahKliping');
    let kategori = 'semua';

    const tampilkan = () => {
      const q = input.value.trim().toLowerCase();
      let n = 0;
      items.forEach(el => {
        const cocok = (kategori === 'semua' || el.dataset.kategori === kategori) && el.dataset.judul.includes(q);
        el.classList.toggle('hidden', !cocok);
        el.classList.remove('item-pop');
        if (cocok) {
          el.style.animationDelay = (n++ * 0.07) + 's';
          void el.offsetWidth;
          el.classList.add('item-pop');
        }
      });
      kosong.classList.toggle('hidden', n > 0);
      if (jumlah) jumlah.textContent = n;
    };

    const pilih = (btn) => {
      kategori = btn.dataset.filter;
      buttons.forEach(b => {
        b.setAttribute('aria-pressed', b === btn);
      });
      tampilkan();
    };

    buttons.forEach(b => b.addEventListener('click', () => pilih(b)));
    input.addEventListener('input', tampilkan);
    reset.addEventListener('click', () => { input.value = ''; pilih(buttons[0]); });
  })();
</script>
@endpush