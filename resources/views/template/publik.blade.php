@extends('layouts.master')

@section('title', 'Dokumen & Template — Kerja Sama Industri SMK Kosgoro')

@push('styles')
<style>
  /* ===== HERO: simulasi "Cari & Ganti" (Ctrl + H) yang bisa dicoba ===== */
  .chip { padding: .05em .45em; border-radius: .3em; background: #0b61c1; color: #fff; font-weight: 700; font-size: .78rem; }
  .kb { display: inline-block; padding: .05em .5em; border-radius: .35em; background: #fff; color: #0f3c82; font-weight: 700; font-size: .78rem; box-shadow: 0 2px 0 rgba(0,0,0,.35); }

  /* judul: tanda kurung siku "terisi" saat simulasi selesai */
  .brk { white-space: nowrap; }
  .brk-l, .brk-r { display: inline-block; overflow: hidden; vertical-align: bottom; max-width: 1em; font-weight: 300; color: #e0925f;
    transition: max-width .7s cubic-bezier(.2,.8,.2,1), opacity .5s ease, margin .7s ease; }
  .brk-l { margin-right: .12em; } .brk-r { margin-left: .04em; }
  .hl2 { padding: 0 .05em; background: linear-gradient(#e0925f, #e0925f) no-repeat 0 90% / 0% .3em; transition: background-size .9s cubic-bezier(.2,.8,.2,1) .2s; }
  .is-done .brk-l, .is-done .brk-r { max-width: 0; opacity: 0; margin: 0; }
  .is-done .hl2 { background-size: 100% .3em; }

  /* langkah: ikut berganti mengikuti simulasi, bisa diklik */
  .stp { list-style: none; margin: 2.25rem 0 0; padding: 0; display: grid; gap: .3rem; max-width: 31rem; }
  .stp-b { display: flex; gap: 1rem; align-items: flex-start; width: 100%; padding: .75rem .9rem; border-radius: 1rem; text-align: left; color: inherit; cursor: pointer;
    background: transparent; border: 1px solid transparent; transition: background .4s ease, border-color .4s ease; }
  .stp-b:hover { background: rgba(255,255,255,.05); }
  .stp-b:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }
  .stp-i[data-s="on"] .stp-b { background: rgba(255,255,255,.09); border-color: rgba(255,255,255,.2); }
  .stp-no { position: relative; flex: none; display: grid; place-items: center; width: 2rem; height: 2rem; border-radius: 50%; font-weight: 700; font-size: .9rem; color: #fff;
    background: rgba(255,255,255,.16); transition: background .4s ease, color .4s ease, box-shadow .4s ease, scale .5s cubic-bezier(.34,1.56,.64,1); }
  .stp-no > * { grid-area: 1 / 1; transition: opacity .3s ease, scale .4s cubic-bezier(.34,1.56,.64,1); }
  .stp-no .ck { opacity: 0; scale: .3; font-size: .8rem; }
  .stp-i[data-s="on"] .stp-no { background: #e0925f; color: #0a2c60; box-shadow: 0 0 0 5px rgba(224,146,95,.28); scale: 1.1; }
  .stp-i[data-s="done"] .stp-no { background: #0b61c1; }
  .stp-i[data-s="done"] .stp-no .n { opacity: 0; scale: .3; } .stp-i[data-s="done"] .stp-no .ck { opacity: 1; scale: 1; }
  .stp-i small { display: block; }

  /* ruang kerja: jendela dokumen + dialog Cari & Ganti, dibingkai kurung siku */
  .ws { position: relative; width: 100%; max-width: 38rem; margin-inline: auto; padding: 1.5rem 2.25rem 5.75rem; }
  .ws-br { position: absolute; top: .5rem; bottom: 4.5rem; width: 1.5rem; border: 6px solid rgba(224,146,95,.85); pointer-events: none; transition: transform 1s cubic-bezier(.34,1.4,.5,1); }
  .ws-br.l { left: 0; border-right: 0; border-radius: .6rem 0 0 .6rem; } .ws-br.r { right: 0; border-left: 0; border-radius: 0 .6rem .6rem 0; }
  .ws[data-p="2"] .ws-br.l { transform: translateX(.55rem); } .ws[data-p="2"] .ws-br.r { transform: translateX(-.55rem); }

  .ws-win { position: relative; overflow: hidden; border-radius: 1rem; background: #fff; color: #17233c; transform: rotate(-1.2deg);
    box-shadow: 0 40px 70px -26px rgba(3,12,32,.8), 0 0 0 1px rgba(255,255,255,.12); animation: wsMasuk 1s cubic-bezier(.2,.8,.2,1) both; }
  @keyframes wsMasuk { from { opacity: 0; transform: translateY(26px) rotate(2deg); } }
  .ws-bar { display: flex; align-items: center; gap: .6rem; padding: .7rem 1rem; background: #eef3fb; border-bottom: 1px solid rgba(15,60,130,.1); }
  .ws-dots { display: flex; gap: .35rem; } .ws-dots i { width: .62rem; height: .62rem; border-radius: 50%; background: #cdd7e8; }
  .ws-name { font-size: .78rem; font-weight: 600; color: #0f3c82; }
  .ws-chip { margin-left: auto; padding: .1rem .5rem; border: 1.5px solid #0b61c1; border-radius: .3rem; color: #0b61c1; font-weight: 800; font-size: .66rem; }
  .ws-page { position: relative; min-height: 21rem; padding: 1.5rem 1.75rem 1.75rem; }
  .ws-title { font-weight: 700; font-size: 1.2rem; color: #0f3c82; margin: 0 0 1rem; }
  .ln { height: 6px; border-radius: 3px; background: #dbe3f0; margin-bottom: .6rem; }
  .ws-rows { display: grid; gap: .85rem; margin: 1.25rem 0 0; }
  .ws-rows dt { font-size: .7rem; color: #6b7a96; } .ws-rows dd { margin: .15rem 0 0; font-weight: 600; font-size: .9rem; }

  /* teks dalam kurung siku → data perusahaan */
  .tk { display: inline-grid; font-weight: 700; font-size: .88rem; }
  .tk > span { grid-area: 1 / 1; padding: .2rem .5rem; border-radius: .3rem; white-space: nowrap; }
  .tk-a { background: rgba(224,146,95,.34); color: #0f3c82; transition: opacity .3s ease; }
  .tk-b { color: #0b61c1; background: rgba(11,97,193,.12); opacity: 0; }
  .tk.active .tk-a { background: rgba(224,146,95,.72); box-shadow: 0 0 0 2px #e0925f; animation: tkPulse 1.1s ease-in-out infinite; }
  @keyframes tkPulse { 50% { box-shadow: 0 0 0 6px rgba(224,146,95,.3); } }
  .tk.filled .tk-a { opacity: 0; animation: none; } .tk.filled .tk-b { opacity: 1; animation: tkFlash .8s ease; }
  @keyframes tkFlash { 0% { background: #e0925f; color: #fff; transform: scale(1.08); } }

  .ws-sign { margin-top: 1.5rem; display: grid; justify-items: end; gap: .35rem; }
  .ws-sign svg { width: 7.5rem; height: 2.1rem; fill: none; stroke: #0f3c82; stroke-width: 2; stroke-linecap: round; border-bottom: 1px solid rgba(23,35,60,.4); }
  .ink { stroke-dasharray: 1; stroke-dashoffset: 1; transition: stroke-dashoffset 1.7s ease .5s; }
  .ws[data-p="2"] .ink { stroke-dashoffset: 0; }
  .ws-stamp { position: absolute; right: 1.4rem; top: 4.4rem; padding: .25rem .7rem; border: 3px solid #c97c47; border-radius: .4rem; color: #c97c47; font-weight: 800; font-size: .95rem; letter-spacing: .08em; text-transform: uppercase;
    opacity: 0; transform: rotate(-12deg) scale(2.2); transition: opacity .2s ease, transform .5s cubic-bezier(.2,.9,.3,1.3); }
  .ws[data-p="2"] .ws-stamp { opacity: .92; transform: rotate(-12deg) scale(1); transition-delay: 1s; }

  /* kotak unduhan (langkah 1) */
  .ws-dl { position: absolute; z-index: 4; right: 1.2rem; top: .15rem; display: flex; flex-direction: column; gap: .45rem; min-width: 14.5rem; padding: .7rem .95rem; border-radius: .85rem;
    background: #0f3c82; color: #fff; font-size: .8rem; font-weight: 600; box-shadow: 0 18px 30px -12px rgba(3,12,32,.7); transform: rotate(2deg); transition: opacity .4s ease, transform .6s cubic-bezier(.34,1.4,.5,1); }
  .ws:not([data-p="0"]) .ws-dl { opacity: 0; transform: translateY(-14px) rotate(2deg); pointer-events: none; }
  .dl-t { display: grid; } .dl-t > span { grid-area: 1 / 1; } .dl-b { opacity: 0; }
  .ws[data-p="0"] .dl-a { animation: dlOut .3s ease 1.7s forwards; } .ws[data-p="0"] .dl-b { animation: dlIn .3s ease 1.8s forwards; }
  .dl-bar { height: 5px; border-radius: 3px; background: rgba(255,255,255,.2); overflow: hidden; }
  .dl-bar::after { content: ''; display: block; height: 100%; width: 0; background: #e0925f; }
  .ws[data-p="0"] .dl-bar::after { animation: dlBar 1.6s cubic-bezier(.4,0,.2,1) .15s forwards; }
  @keyframes dlBar { to { width: 100%; } } @keyframes dlOut { to { opacity: 0; } } @keyframes dlIn { to { opacity: 1; } }

  /* dialog Cari & Ganti (langkah 2) → kartu selesai (langkah 3) */
  .ws-dlg { position: absolute; left: .75rem; bottom: 0; z-index: 3; width: min(20.5rem, calc(100% - 1.5rem)); display: grid; border-radius: 1rem; background: #fff; color: #17233c; transform: rotate(1.4deg);
    box-shadow: 0 34px 56px -20px rgba(3,12,32,.85), 0 0 0 1px rgba(15,60,130,.14); transition: opacity .5s ease, transform .7s cubic-bezier(.34,1.4,.5,1); }
  .ws[data-p="0"] .ws-dlg { opacity: 0; visibility: hidden; transform: translateY(34px) scale(.94); transition: opacity .3s ease, transform .4s ease, visibility 0s linear .4s; }
  .ws-dlg > div { grid-area: 1 / 1; padding: 1rem 1.15rem 1.1rem; transition: opacity .35s ease, visibility 0s; }
  .dlg-selesai { opacity: 0; visibility: hidden; }
  .ws[data-p="2"] .dlg-ganti { opacity: 0; visibility: hidden; } .ws[data-p="2"] .dlg-selesai { opacity: 1; visibility: visible; }
  .dlg-h { display: flex; align-items: center; gap: .5rem; font-weight: 700; font-size: .85rem; color: #0f3c82; }
  .kcap { display: inline-block; margin-left: .25rem; padding: .05em .5em; border-radius: .35em; background: #fff; color: #0f3c82; font-weight: 700; font-size: .72rem; border: 1px solid rgba(15,60,130,.25); box-shadow: 0 2px 0 rgba(15,60,130,.3); }
  .ws[data-p="1"] .kcap { animation: kcapTekan .8s ease .35s both; }
  @keyframes kcapTekan { 30%, 60% { transform: translateY(2px); box-shadow: 0 0 0 rgba(15,60,130,.3); background: #e0925f; color: #0a2c60; } }
  .dlg-l { display: block; margin: .85rem 0 .25rem; font-size: .68rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #6b7a96; }
  .dlg-find { padding: .45rem .65rem; border-radius: .5rem; background: rgba(224,146,95,.32); color: #0f3c82; font-weight: 700; font-size: .85rem; }
  .dlg-in { width: 100%; padding: .45rem .65rem; border-radius: .5rem; border: 1.5px solid rgba(15,60,130,.25); background: #fff; font: inherit; font-weight: 600; font-size: .85rem; color: #17233c; transition: border-color .25s ease, box-shadow .25s ease; }
  .dlg-in:focus { outline: none; border-color: #0b61c1; box-shadow: 0 0 0 3px rgba(11,97,193,.2); }
  .dlg-in::placeholder { color: #9aa7bf; font-weight: 500; }
  .dlg-f { display: flex; align-items: center; justify-content: space-between; margin-top: .95rem; font-size: .75rem; color: #6b7a96; }
  .dlg-btn { padding: .5rem 1rem; border: 0; border-radius: 999px; background: #e0925f; color: #fff; font-weight: 700; font-size: .8rem; cursor: pointer; transition: background .25s ease, transform .15s ease; }
  .dlg-btn:hover { background: #c97c47; } .dlg-btn.press { transform: scale(.92); background: #c97c47; }
  .dlg-btn:focus-visible, .dlg-go:focus-visible, .dlg-ulang:focus-visible { outline: 2px solid #0b61c1; outline-offset: 3px; }
  .dlg-hint { display: none; margin: .6rem 0 0; font-size: .72rem; color: #0b61c1; font-weight: 600; } .ws.manual .dlg-hint { display: block; }
  .dlg-go { display: inline-flex; align-items: center; gap: .55rem; margin-top: .9rem; padding: .55rem 1.1rem; border-radius: 999px; background: #e0925f; color: #fff; font-weight: 700; font-size: .85rem; transition: background .25s ease; }
  .dlg-go:hover { background: #c97c47; }
  .dlg-ulang { display: block; margin-top: .6rem; padding: 0; border: 0; background: none; font-size: .75rem; color: #6b7a96; text-decoration: underline; cursor: pointer; }

  @media (prefers-reduced-motion: reduce) {
    .hero *, .hero *::before, .hero *::after { transition: none !important; animation: none !important; }
    .ink { stroke-dashoffset: 0; }
  }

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
    .folder, .f-paper { transition: none; }
  }
</style>
@endpush

@section('content')
<!-- ============ HERO ============ -->
<section id="hero" class="hero relative text-white overflow-hidden">
  <i class="fa-solid fa-gear hero-gear text-[220px] -right-10 -top-16 rotate-12"></i>
  <i class="fa-solid fa-gear hero-gear text-[140px] right-40 bottom-0 -rotate-12"></i>

  <div class="max-w-7xl mx-auto px-6 pt-20 pb-32 relative grid lg:grid-cols-[1fr_1.1fr] gap-12 lg:gap-16 items-center">

    <div>
      <h1 class="font-heading font-bold text-4xl md:text-5xl leading-[1.1] tracking-tight">
        Dokumen kerja sama,<br>
        <span class="brk"><b class="brk-l" aria-hidden="true">[</b><span class="hl2">tinggal diisi.</span><b class="brk-r" aria-hidden="true">]</b></span>
      </h1>
      <p class="mt-6 max-w-lg text-lg leading-relaxed text-white/80">
        Format baku kerja sama dengan SMK Kosgoro. Unduh, lengkapi dengan data perusahaan Anda, lalu kirim kepada kami.
      </p>

      <!-- Tiga langkah: ikut berganti saat simulasi berjalan, bisa diklik -->
      <ol class="stp" id="stp">
        <li class="stp-i" data-s="on" data-p="0">
          <button type="button" class="stp-b" aria-label="Langkah 1: Unduh template Word">
            <span class="stp-no"><span class="n">1</span><i class="ck fa-solid fa-check"></i></span>
            <span>
              <span class="block font-semibold">Unduh template Word</span>
              <small class="text-sm text-white/65">Berkas <span class="chip">.docx</span> yang bisa diedit sepenuhnya.</small>
            </span>
          </button>
        </li>
        <li class="stp-i" data-s="idle" data-p="1">
          <button type="button" class="stp-b" aria-label="Langkah 2: Ganti teks dalam kurung siku">
            <span class="stp-no"><span class="n">2</span><i class="ck fa-solid fa-check"></i></span>
            <span>
              <span class="block font-semibold">Ganti teks dalam kurung siku</span>
              <small class="text-sm text-white/65">Tekan <kbd class="kb">Ctrl</kbd> <kbd class="kb">H</kbd> agar semua terisi sekaligus.</small>
            </span>
          </button>
        </li>
        <li class="stp-i" data-s="idle" data-p="2">
          <button type="button" class="stp-b" aria-label="Langkah 3: Kirim lewat halaman Kontak">
            <span class="stp-no"><span class="n">3</span><i class="ck fa-solid fa-check"></i></span>
            <span>
              <span class="block font-semibold">Kirim lewat halaman Kontak</span>
              <small class="text-sm text-white/65">Lampirkan dokumen yang sudah terisi.</small>
            </span>
          </button>
        </li>
      </ol>

      <div class="flex flex-wrap gap-4 mt-9">
        <a href="#daftar-dokumen" class="bg-accent hover:bg-[#c97c47] text-white font-heading font-semibold px-7 py-3.5 rounded-full transition">
          Pilih dokumen
        </a>
        <a href="{{ route('kontak') }}" class="border border-white/40 hover:bg-white/10 font-heading font-semibold px-7 py-3.5 rounded-full transition">
          Ke halaman Kontak
        </a>
      </div>
    </div>

    <!-- Ruang kerja: coba sendiri Cari & Ganti -->
    <div class="ws" id="ws" data-p="0">
      <span class="ws-br l" aria-hidden="true"></span><span class="ws-br r" aria-hidden="true"></span>

      <div class="ws-win">
        <div class="ws-bar">
          <span class="ws-dots" aria-hidden="true"><i></i><i></i><i></i></span>
          <span class="ws-name">perjanjian-kerja-sama.docx</span>
          <span class="ws-chip" aria-hidden="true">DOCX</span>
        </div>
        <div class="ws-page">
          <span class="ws-stamp" aria-hidden="true">Siap dikirim</span>
          <p class="ws-title">Perjanjian Kerja Sama</p>
          <div class="ln w-full"></div><div class="ln w-4/5"></div>

          <dl class="ws-rows">
            <div><dt>Pihak Pertama</dt><dd>SMK Kosgoro</dd></div>
            <div><dt>Pihak Kedua</dt><dd><span class="tk"><span class="tk-a">[NAMA_PERUSAHAAN]</span><span class="tk-b" aria-live="polite"></span></span></dd></div>
            <div><dt>Alamat</dt><dd><span class="tk"><span class="tk-a">[ALAMAT]</span><span class="tk-b" aria-live="polite"></span></span></dd></div>
          </dl>

          <div class="ln w-full mt-6"></div><div class="ln w-[90%]"></div><div class="ln w-[95%]"></div>

          <div class="ws-sign">
            <svg viewBox="0 0 120 34" aria-hidden="true"><path class="ink" pathLength="1" d="M4 24 C14 4 20 4 18 20 C17 30 26 10 34 14 C40 18 32 28 44 20 C52 14 56 24 66 18 C76 12 80 26 94 16 L116 14"/></svg>
            <span class="tk"><span class="tk-a">[NAMA_PIMPINAN]</span><span class="tk-b" aria-live="polite"></span></span>
          </div>
        </div>
      </div>

      <div class="ws-dl" aria-hidden="true">
        <span class="dl-t"><span class="dl-a"><i class="fa-solid fa-download mr-1.5"></i>Mengunduh template…</span><span class="dl-b"><i class="fa-solid fa-circle-check mr-1.5 text-accent"></i>perjanjian-kerja-sama.docx</span></span>
        <span class="dl-bar"></span>
      </div>

      <div class="ws-dlg" role="group" aria-label="Simulasi Cari dan Ganti (Ctrl + H)">
        <div class="dlg-ganti">
          <div class="dlg-h"><i class="fa-solid fa-magnifying-glass text-xs"></i> Cari &amp; Ganti <span class="ml-auto"><kbd class="kcap">Ctrl</kbd><kbd class="kcap">H</kbd></span></div>
          <span class="dlg-l">Cari</span>
          <div class="dlg-find" id="dlgFind">[NAMA_PERUSAHAAN]</div>
          <label class="dlg-l" for="dlgInput">Ganti dengan</label>
          <input id="dlgInput" class="dlg-in" type="text" maxlength="48" autocomplete="off" placeholder="mis. PT Maju Bersama">
          <div class="dlg-f"><span id="dlgCount">Teks 1 dari 3</span><button type="button" id="dlgBtn" class="dlg-btn">Ganti semua</button></div>
          <p class="dlg-hint">Mode coba sendiri: ketik, lalu tekan Enter.</p>
        </div>
        <div class="dlg-selesai">
          <p class="font-heading font-bold text-lg text-primary-dark"><i class="fa-solid fa-circle-check text-accent mr-1.5"></i>Dokumen terisi!</p>
          <p class="mt-1 text-sm text-ink/65">Tinggal kirim lewat halaman Kontak.</p>
          <a href="{{ route('kontak') }}" class="dlg-go">Buka halaman Kontak <i class="fa-solid fa-arrow-right text-xs"></i></a>
          <button type="button" id="dlgUlang" class="dlg-ulang">Ulangi simulasi</button>
        </div>
      </div>
    </div>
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

    @include('template._daftar', ['ofset' => true])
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

@push('scripts')
<script>
  // Hero: simulasi Cari & Ganti. Berjalan sendiri; fokus ke kolom isian = pengunjung mencoba sendiri.
  (() => {
    const hero = document.getElementById('hero'), ws = document.getElementById('ws');
    if (!hero || !ws) return;
    const tokens = [...ws.querySelectorAll('.tk')], steps = [...hero.querySelectorAll('.stp-i')];
    const dlgFind = document.getElementById('dlgFind'), input = document.getElementById('dlgInput'), btn = document.getElementById('dlgBtn'), count = document.getElementById('dlgCount');
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const T = [
      { k: '[NAMA_PERUSAHAAN]', s: 'PT Maju Bersama' },
      { k: '[ALAMAT]',          s: 'Jl. Industri No. 12, Bekasi' },
      { k: '[NAMA_PIMPINAN]',   s: 'Budi Santoso' }
    ];
    let phase = 0, idx = 0, auto = true, timers = [];
    const stop  = () => { timers.forEach(clearTimeout); timers = []; };
    const later = (fn, ms) => timers.push(setTimeout(fn, ms));

    const resetTokens = () => tokens.forEach(t => { t.classList.remove('filled', 'active'); t.querySelector('.tk-b').textContent = ''; });
    const fill = (i, v) => { const t = tokens[i]; t.querySelector('.tk-b').textContent = v; t.classList.remove('active'); t.classList.add('filled'); };
    const showToken = i => {
      idx = i; tokens.forEach((t, j) => t.classList.toggle('active', j === i));
      dlgFind.textContent = T[i].k; count.textContent = `Teks ${i + 1} dari ${T.length}`;
      input.value = ''; input.placeholder = 'mis. ' + T[i].s;
    };
    const commit = v => { fill(idx, v || T[idx].s); if (idx + 1 < T.length) { showToken(idx + 1); if (auto) typeSample(); } else setPhase(2); };

    const typeSample = () => {
      const txt = T[idx].s; let n = 0;
      const tick = () => {
        if (!auto) return;
        input.value = txt.slice(0, ++n);
        if (n < txt.length) later(tick, 55);
        else later(() => { btn.classList.add('press'); later(() => { btn.classList.remove('press'); commit(txt); }, 170); }, 450);
      };
      later(tick, 700);
    };

    const setPhase = (p) => {
      stop(); phase = p; ws.dataset.p = p;
      hero.classList.toggle('is-done', p === 2);
      steps.forEach((el, i) => el.dataset.s = i < p ? 'done' : (i === p ? 'on' : 'idle'));
      if (p <= 1) resetTokens();
      if (p === 0 && auto) later(() => setPhase(1), 2800);
      if (p === 1) { showToken(0); if (auto) typeSample(); }
      if (p === 2 && auto) later(() => setPhase(0), 7000);
    };

    // pengunjung mencoba sendiri
    input.addEventListener('focus', () => { if (auto) { auto = false; stop(); input.value = ''; ws.classList.add('manual'); } });
    input.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); if (phase === 1) commit(input.value.trim()); } });
    btn.addEventListener('click', () => { if (phase === 1) { if (auto) { auto = false; stop(); ws.classList.add('manual'); } commit(input.value.trim()); } });
    steps.forEach(el => el.querySelector('.stp-b').addEventListener('click', () => { auto = !reduce; ws.classList.remove('manual'); setPhase(+el.dataset.p); }));
    document.getElementById('dlgUlang').addEventListener('click', () => { auto = !reduce; ws.classList.remove('manual'); setPhase(0); });

    if (reduce) {                                    // tanpa gerak: tampilkan hasil akhir, langkah tetap bisa diklik
      auto = false; T.forEach((t, i) => fill(i, t.s)); setPhase(2);
    } else if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(es => { if (es[0].isIntersecting) { io.disconnect(); setPhase(0); } }, { threshold: .35 });
      io.observe(ws);
    } else setPhase(0);
  })();
</script>
@endpush