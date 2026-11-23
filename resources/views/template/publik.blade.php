@extends('layouts.master')

@section('title', 'Dokumen & Template — Kerja Sama Industri SMK Kosgoro')

@push('styles')
<style>
  /* Garis penunjuk digambar satu per satu, lalu nomornya muncul (sekali saat halaman dibuka) */
  .ld { stroke-dasharray: 1; stroke-dashoffset: 1; animation: ldraw .7s ease-out forwards; animation-delay: calc(.5s + var(--k) * .5s); }
  .cd { opacity: 0; animation: cfade .3s ease-out forwards; animation-delay: calc(1.15s + var(--k) * .5s); }
  @keyframes ldraw { to { stroke-dashoffset: 0; } }
  @keyframes cfade { to { opacity: 1; } }

  .no { display: inline-flex; flex: none; align-items: center; justify-content: center; width: 1.9rem; height: 1.9rem; border-radius: 50%;
    background: #fff; color: #0f3c82; font-weight: 700; font-size: .9rem; box-shadow: 0 0 0 2px #e0925f; }

  /* Contoh nyata di tiap langkah ringkasan */
  .tok { padding: .1em .35em; border-radius: .25em; font-weight: 600; color: #0f3c82; background: rgba(224,146,95,.42); }
  .key { display: inline-flex; align-items: center; justify-content: center; min-width: 2.5rem; height: 2.5rem; padding: 0 .75rem; border-radius: .6rem;
    background: #fff; border: 1px solid rgba(15,60,130,.25); box-shadow: 0 3px 0 rgba(15,60,130,.25); font-weight: 700; color: #0f3c82; }

  /* Map berkas: kertas contoh meluncur keluar saat disorot */
  .folder { position: relative; height: 15rem; filter: drop-shadow(0 12px 14px rgba(15,60,130,.2));
    transition: transform .5s cubic-bezier(.2,.8,.2,1), filter .5s ease; }
  .folder:hover, .folder:focus-within { transform: translateY(-6px); filter: drop-shadow(0 22px 20px rgba(15,60,130,.3)); }
  .f-tab { position: absolute; top: 2rem; left: var(--tx); width: 38%; height: 2rem; border-radius: .6rem .6rem 0 0; background: var(--b); }
  .f-back { position: absolute; left: 0; right: 0; bottom: 0; height: 11rem; border-radius: 0 1rem 1rem 1rem; background: var(--b); }
  .f-paper { position: absolute; left: 1rem; right: 1rem; top: 5.25rem; height: 9.4rem; padding-top: 1.25rem; border-radius: .5rem .5rem 0 0;
    background: #fff; box-shadow: 0 0 0 1px rgba(15,60,130,.12); transition: transform .6s cubic-bezier(.34,1.35,.64,1); }
  .f-paper::before { content: ''; position: absolute; left: .9rem; right: 3rem; top: .5rem; height: 5px; border-radius: 3px; background: #dbe3f0; }
  .f-spec { height: 4.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem; text-align: center; }
  .folder:hover .f-paper, .folder:focus-within .f-paper { transform: translateY(-72px); }
  .f-front { position: absolute; left: 0; right: 0; bottom: 0; height: 8.5rem; padding: 1rem 1.25rem; border-radius: .5rem .5rem 1rem 1rem;
    background: var(--f); color: var(--t); box-shadow: inset 0 1px 0 rgba(255,255,255,.25); }
  @media (hover: none) { .f-paper { transform: translateY(-72px); } }

  html { scroll-behavior: smooth; }
  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .ld { animation: none; stroke-dashoffset: 0; }
    .cd { animation: none; opacity: 1; }
    .folder, .f-paper { transition: none; }
  }
</style>
@endpush

@section('content')
<!-- ============ HERO ============ -->
<section class="hero relative text-white overflow-hidden">
  <i class="fa-solid fa-gear hero-gear text-[220px] -right-10 -top-16 rotate-12"></i>
  <i class="fa-solid fa-gear hero-gear text-[140px] right-40 bottom-0 -rotate-12"></i>

  <div class="max-w-7xl mx-auto px-6 pt-20 pb-28 relative grid lg:grid-cols-2 gap-16 items-center">

    <div>
      <h1 class="font-heading font-bold text-4xl md:text-5xl leading-tight">
        Dokumen kerja sama, siap pakai.
      </h1>
      <p class="mt-5 max-w-xl text-lg leading-relaxed text-white/80">
        Format baku kerja sama dengan SMK Kosgoro. Unduh, isi dengan data perusahaan Anda, lalu kirim kepada kami.
      </p>

      <!-- Keterangan gambar: nomor sama dengan penanda di ilustrasi -->
      <ol class="mt-8 space-y-3 max-w-lg">
        <li class="flex items-start gap-3"><span class="no">1</span><span class="pt-0.5">Unduh template dalam format Word (.docx).</span></li>
        <li class="flex items-start gap-3"><span class="no">2</span><span class="pt-0.5">Ganti semua teks dalam kurung siku dengan data Anda.</span></li>
        <li class="flex items-start gap-3"><span class="no">3</span><span class="pt-0.5">Kirim dokumen yang sudah terisi lewat halaman Kontak.</span></li>
      </ol>

      <div class="flex flex-wrap gap-4 mt-9">
        <a href="#daftar-dokumen" class="bg-accent hover:bg-[#c97c47] text-white font-heading font-semibold px-6 py-3 rounded-full transition">
          Pilih dokumen
        </a>
        <a href="{{ route('kontak') }}" class="border border-white/40 hover:bg-white/10 font-heading font-semibold px-6 py-3 rounded-full transition">
          Ke halaman Kontak
        </a>
      </div>
    </div>

    <!-- Gambar kerja: dokumen dengan penanda langkah -->
    <svg viewBox="0 0 520 430" class="w-full max-w-md lg:max-w-none mx-auto" role="img"
         aria-label="Ilustrasi dokumen perjanjian dengan tiga penanda: format Word, bagian isian dalam kurung siku, dan kolom tanda tangan">
      <!-- lembar di belakang -->
      <path d="M130 10 H400 V350" fill="none" stroke="#fff" stroke-opacity=".4"/>
      <path d="M110 30 H380 V370" fill="none" stroke="#fff" stroke-opacity=".55"/>
      <!-- lembar depan -->
      <rect x="90" y="50" width="270" height="340" fill="#fff"/>
      <text x="225" y="100" text-anchor="middle" font-size="16" font-weight="700" fill="#0f3c82">Perjanjian Kerja Sama</text>
      <rect x="114" y="118" width="222" height="5" fill="#dbe3f0"/>
      <rect x="114" y="132" width="170" height="5" fill="#dbe3f0"/>

      <rect x="114" y="154" width="152" height="22" fill="#e0925f" fill-opacity=".42"/>
      <text x="120" y="170" font-size="12" font-weight="700" fill="#0f3c82">[NAMA_PERUSAHAAN]</text>
      <rect x="274" y="160" width="62" height="5" fill="#dbe3f0"/>

      <rect x="114" y="188" width="222" height="5" fill="#dbe3f0"/>
      <rect x="114" y="202" width="130" height="5" fill="#dbe3f0"/>
      <rect x="114" y="222" width="66" height="22" fill="#e0925f" fill-opacity=".42"/>
      <text x="119" y="238" font-size="12" font-weight="700" fill="#0f3c82">[ALAMAT]</text>
      <rect x="188" y="228" width="100" height="5" fill="#dbe3f0"/>

      <rect x="114" y="258" width="222" height="5" fill="#dbe3f0"/>
      <rect x="114" y="272" width="190" height="5" fill="#dbe3f0"/>
      <rect x="114" y="286" width="210" height="5" fill="#dbe3f0"/>

      <line x1="214" y1="352" x2="336" y2="352" stroke="#17233c" stroke-opacity=".5"/>
      <rect x="222" y="358" width="108" height="22" fill="#e0925f" fill-opacity=".42"/>
      <text x="227" y="374" font-size="11" font-weight="700" fill="#0f3c82">[NAMA_PIMPINAN]</text>

      <!-- lencana format -->
      <rect x="290" y="62" width="52" height="20" rx="3" fill="#0b61c1"/>
      <text x="316" y="76" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">DOCX</text>

      <!-- garis ukuran -->
      <g stroke="#fff" stroke-opacity=".6" fill="none">
        <line x1="90" y1="394" x2="90" y2="420"/><line x1="360" y1="394" x2="360" y2="420"/>
        <line x1="90" y1="414" x2="360" y2="414"/>
      </g>
      <text x="225" y="408" text-anchor="middle" font-size="11" fill="#fff" fill-opacity=".85">A4, 210 mm</text>

      <!-- garis penunjuk + nomor -->
      <g stroke="#e0925f" stroke-width="1.5" fill="none">
        <line class="ld" pathLength="1" style="--k:0" x1="342" y1="72" x2="449" y2="72"/>
        <line class="ld" pathLength="1" style="--k:1" x1="47" y1="165" x2="114" y2="165"/>
        <line class="ld" pathLength="1" style="--k:2" x1="330" y1="369" x2="449" y2="369"/>
      </g>
      <g font-size="14" font-weight="700" text-anchor="middle" fill="#0f3c82">
        <g class="cd" style="--k:0"><circle cx="462" cy="72" r="14" fill="#fff" stroke="#e0925f" stroke-width="2"/><text x="462" y="77">1</text></g>
        <g class="cd" style="--k:1"><circle cx="34" cy="165" r="14" fill="#fff" stroke="#e0925f" stroke-width="2"/><text x="34" y="170">2</text></g>
        <g class="cd" style="--k:2"><circle cx="462" cy="369" r="14" fill="#fff" stroke="#e0925f" stroke-width="2"/><text x="462" y="374">3</text></g>
      </g>
    </svg>
  </div>
</section>

<!-- ============ RINGKASAN: map berkas ============ -->
<section class="max-w-7xl mx-auto px-6 -mt-8 relative z-10">
  <div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">

    <div class="folder" style="--f:#0f3c82;--b:#0a2c60;--t:#fff;--tx:6%">
      <span class="f-tab"></span><div class="f-back"></div>
      <div class="f-paper"><div class="f-spec">
        <i class="fa-solid fa-file-word text-2xl text-primary"></i>
        <span class="text-xs text-ink/60">perjanjian-kerja-sama.docx</span>
      </div></div>
      <div class="f-front">
        <p class="text-sm opacity-80">Format</p>
        <p class="mt-0.5 font-heading font-bold text-xl leading-snug">Word (.docx)</p>
        <p class="mt-1 text-sm opacity-80">Bisa diedit sepenuhnya.</p>
      </div>
    </div>

    <div class="folder" style="--f:#e0925f;--b:#c97c47;--t:#0f3c82;--tx:30%">
      <span class="f-tab"></span><div class="f-back"></div>
      <div class="f-paper"><div class="f-spec">
        <span class="tok">[NAMA_PERUSAHAAN]</span>
        <span class="text-xs text-ink/60">menjadi <strong class="text-primary-dark">PT Maju Bersama</strong></span>
      </div></div>
      <div class="f-front">
        <p class="text-sm opacity-80">Bagian isian</p>
        <p class="mt-0.5 font-heading font-bold text-xl leading-snug">Dalam kurung siku [ … ]</p>
        <p class="mt-1 text-sm opacity-80">Ganti dengan data Anda.</p>
      </div>
    </div>

    <div class="folder" style="--f:#0b61c1;--b:#0850a0;--t:#fff;--tx:54%">
      <span class="f-tab"></span><div class="f-back"></div>
      <div class="f-paper"><div class="f-spec">
        <p class="flex items-center gap-2"><kbd class="key">Ctrl</kbd><span class="text-ink/50">+</span><kbd class="key">H</kbd></p>
      </div></div>
      <div class="f-front">
        <p class="text-sm opacity-80">Cara mengganti</p>
        <p class="mt-0.5 font-heading font-bold text-xl leading-snug">Find &amp; Replace, Ctrl + H</p>
        <p class="mt-1 text-sm opacity-80">Sekali ganti, semua terisi.</p>
      </div>
    </div>

    <div class="folder" style="--f:#0f3c82;--b:#0a2c60;--t:#fff;--tx:18%">
      <span class="f-tab"></span><div class="f-back"></div>
      <div class="f-paper"><div class="f-spec">
        <a href="{{ route('kontak') }}" class="inline-flex items-center gap-2 rounded-full bg-accent px-4 py-2 text-sm font-heading font-semibold text-white transition hover:bg-[#c97c47]">
          <i class="fa-solid fa-paper-plane"></i> Buka Kontak
        </a>
      </div></div>
      <div class="f-front">
        <p class="text-sm opacity-80">Dikirim ke</p>
        <p class="mt-0.5 font-heading font-bold text-xl leading-snug">Halaman Kontak</p>
        <p class="mt-1 text-sm opacity-80">Lampirkan dokumen Anda.</p>
      </div>
    </div>

  </div>
</section>

<!-- ============ DAFTAR DOKUMEN ============ -->
<section id="daftar-dokumen" class="py-24 scroll-mt-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="mb-10 max-w-xl">
      <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark">Daftar dokumen</h2>
      <p class="mt-3 text-ink/65">
        Bagian yang perlu diisi ditulis seperti
        <code class="rounded bg-accent/25 px-1.5 py-0.5 text-sm font-semibold text-primary-dark">[NAMA_PERUSAHAAN]</code>.
      </p>
    </div>

    @include('template._daftar')
  </div>
</section>

<!-- ============ PENGIRIMAN ============ -->
<section class="max-w-5xl mx-auto px-6 pb-24">
  <div class="grid md:grid-cols-[1fr_auto] gap-px overflow-hidden rounded-xl border border-primary-dark/25 bg-primary-dark/25">
    <div class="bg-white px-8 py-8 md:px-10">
      <h2 class="font-heading font-bold text-2xl md:text-3xl text-primary-dark">Sudah terisi? Kirim kepada kami.</h2>
      <p class="mt-2 max-w-xl text-ink/65">Lampirkan dokumen lewat halaman Kontak. Tim kerja sama SMK Kosgoro yang menindaklanjuti.</p>
    </div>
    <div class="bg-primary-dark px-8 py-8 md:px-10 flex items-center justify-center">
      <a href="{{ route('kontak') }}" class="bg-accent hover:bg-[#c97c47] text-white font-heading font-semibold px-7 py-3.5 rounded-full transition whitespace-nowrap">
        Buka halaman Kontak
      </a>
    </div>
  </div>
</section>
@endsection