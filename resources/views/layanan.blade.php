@extends('layouts.master')

@section('title', 'Layanan Kerja Sama | SMK Kosgoro')

@php
  $layanan = [
    [
      'id' => 'jenis-mou',
      'ikon' => 'fa-solid fa-handshake',
      'judul' => 'Perjanjian Kerja Sama',
      'deskripsi' => 'Pendampingan penyusunan, peninjauan, dan penandatanganan MoU maupun PKS antara sekolah dan mitra industri.',
      'warna' => 'bg-primary/10 text-primary',
      'tautan' => route('kontak'),
      'aksi' => 'Konsultasikan MoU',
      'hex' => '#0b61c1',
    ],
    [
      'id' => 'layanan-pkl',
      'ikon' => 'fa-solid fa-user-graduate',
      'judul' => 'Prakerin & Magang',
      'deskripsi' => 'Penempatan siswa di mitra industri dengan pendampingan guru pembimbing dan pemantauan kegiatan secara berkala.',
      'warna' => 'bg-emerald-100 text-emerald-600',
      'tautan' => route('kontak'),
      'aksi' => 'Tawarkan tempat PKL',
      'hex' => '#0f9d6b',
    ],
    [
      'id' => 'layanan-rekrutmen',
      'ikon' => 'fa-solid fa-briefcase',
      'judul' => 'Rekrutmen Lulusan',
      'deskripsi' => 'Fasilitasi job fair, seleksi, dan pertemuan antara mitra dengan lulusan yang sesuai dengan kebutuhan industri.',
      'warna' => 'bg-indigo-100 text-indigo-600',
      'tautan' => route('kontak'),
      'aksi' => 'Rekrut lulusan',
      'hex' => '#5b4bd6',
    ],
    [
      'id' => 'layanan-kelas-industri',
      'ikon' => 'fa-solid fa-chalkboard-user',
      'judul' => 'Kelas Industri',
      'deskripsi' => 'Penyusunan kurikulum dan praktik bersama mitra agar kompetensi siswa selaras dengan standar dunia kerja.',
      'warna' => 'bg-amber-100 text-amber-600',
      'tautan' => route('kontak'),
      'aksi' => 'Bangun kelas industri',
      'hex' => '#d9740f',
    ],
    [
      'id' => 'layanan-kunjungan',
      'ikon' => 'fa-solid fa-bus',
      'judul' => 'Kunjungan Industri & Guru Tamu',
      'deskripsi' => 'Kegiatan observasi lapangan dan sesi berbagi praktisi untuk memperluas wawasan siswa tentang dunia industri.',
      'warna' => 'bg-violet-100 text-violet-600',
      'tautan' => route('kontak'),
      'aksi' => 'Jadwalkan kunjungan',
      'hex' => '#8a4fd1',
    ],
    [
      'id' => 'layanan-dokumen',
      'ikon' => 'fa-regular fa-file-lines',
      'judul' => 'Dokumen & Template',
      'deskripsi' => 'Akses template pengajuan kerja sama, surat perjanjian, dan berkas pendukung lain yang siap diunduh.',
      'warna' => 'bg-sky-100 text-sky-600',
      'tautan' => route('template.index'),
      'aksi' => 'Unduh template',
      'hex' => '#0e8fc4',
    ],
  ];

  $alur = [
    ['judul' => 'Hubungi tim kerja sama', 'deskripsi' => 'Sampaikan rencana kerja sama melalui halaman kontak atau datang ke Direktorat Kerja Sama.'],
    ['judul' => 'Diskusi kebutuhan mitra', 'deskripsi' => 'Kami mendiskusikan tujuan, bentuk kegiatan, serta kesiapan sumber daya dari kedua belah pihak.'],
    ['judul' => 'Siapkan dokumen', 'deskripsi' => 'Draft MoU atau PKS dan lampiran teknis disusun bersama menggunakan template yang tersedia.'],
    ['judul' => 'Tandatangani dan jalankan', 'deskripsi' => 'Dokumen ditandatangani, program dilaksanakan, dan hasilnya dievaluasi secara berkala.'],
  ];

  $contoh = [
    [
      'kebutuhan' => 'Ingin menerima siswa prakerin',
      'layanan' => 'Prakerin & Magang',
      'langkah' => 'Sampaikan kuota, periode, dan bidang kerja yang tersedia. Guru pembimbing akan mendampingi siswa selama penempatan.',
      'tautan' => '#layanan-pkl',
    ],
    [
      'kebutuhan' => 'Mencari lulusan siap kerja',
      'layanan' => 'Rekrutmen Lulusan',
      'langkah' => 'Sebutkan kualifikasi yang dibutuhkan, lalu ikut job fair atau proses seleksi bersama tim BKK.',
      'tautan' => '#layanan-rekrutmen',
    ],
    [
      'kebutuhan' => 'Mengikat komitmen kerja sama jangka panjang',
      'layanan' => 'Perjanjian Kerja Sama',
      'langkah' => 'Konsultasikan draft MoU atau PKS dengan tim kami, lalu jadwalkan penandatanganan.',
      'tautan' => '#jenis-mou',
    ],
    [
      'kebutuhan' => 'Menyelaraskan pembelajaran dengan industri',
      'layanan' => 'Kelas Industri',
      'langkah' => 'Susun kurikulum dan praktik bersama, lalu jadwalkan guru tamu atau kunjungan ke mitra.',
      'tautan' => '#layanan-kelas-industri',
    ],
  ];
@endphp

@push('styles')
<style>
  /* ===== Jenis layanan: kompas kerja sama (satu keluarga dengan jam "Misi Kami" di beranda) ===== */
  .kp { --kp-navy: #0f3c82; --kp-blue: #0b61c1; --kp-accent: #e0925f; --kp-ink: #17233c;
    --wd: min(86vw, 340px); --nd: 52px; --R: calc(var(--wd) / 2 - var(--nd) / 2 - 24px); --L: calc(var(--R) - var(--nd) * .5 - 10px); }
  @media (min-width: 768px)  { .kp { --wd: 440px; --nd: 68px; } }
  @media (min-width: 1024px) { .kp { --wd: 520px; --nd: 76px; } }
  @media (min-width: 1280px) { .kp { --wd: 560px; } }

  .kp-grid { display: grid; gap: 2.5rem; grid-template-areas: "wheel" "items"; }
  @media (min-width: 1024px) { .kp-grid { grid-template-columns: minmax(0, 1fr) var(--wd); grid-template-areas: "items wheel"; column-gap: 3.5rem; align-items: center; } }
  .kp-items { grid-area: items; }

  /* daftar layanan (juga penunjuk kompas) */
  .kp-list { list-style: none; margin: 0; padding: 0; border-top: 1px solid rgba(15,60,130,.14); }
  .kp-row { position: relative; border-bottom: 1px solid rgba(15,60,130,.14); scroll-margin-top: 7rem; }
  .kp-rowbtn { position: relative; display: grid; grid-template-columns: 3.25rem 1fr 2.6rem; align-items: center; gap: .5rem; width: 100%; padding: .8rem .35rem; border: 0; background: none; text-align: left; cursor: pointer; font: inherit; }
  .kp-rowbtn::before { content: ''; position: absolute; inset: 0; opacity: 0; transition: opacity .35s ease; background: linear-gradient(90deg, rgba(11,97,193,.1), transparent 85%); }
  .kp-row.on .kp-rowbtn::before, .kp-rowbtn:hover::before { opacity: 1; }
  .kp-rowbtn:focus-visible { outline: 3px solid var(--kp-blue); outline-offset: -3px; }
  .kp-rn { position: relative; font-weight: 800; font-size: 1.4rem; line-height: 1; color: rgba(15,60,130,.2); font-variant-numeric: tabular-nums; transform-origin: 0 50%; transition: color .3s ease, scale .5s cubic-bezier(.34,1.56,.64,1); }
  .kp-row.on .kp-rn { color: var(--kp-accent); scale: 1.18; }
  .kp-rt { position: relative; font-weight: 600; font-size: clamp(1.02rem, .92rem + .45vw, 1.3rem); line-height: 1.25; color: rgba(23,35,60,.5); transition: color .3s ease, translate .45s cubic-bezier(.2,.8,.2,1); }
  .kp-row.on .kp-rt, .kp-rowbtn:hover .kp-rt { color: var(--kp-navy); translate: 8px 0; }
  .kp-ri { position: relative; display: grid; place-items: center; width: 2.6rem; height: 2.6rem; border-radius: 50%; font-size: .95rem; color: var(--kp-blue); background: #fff;
    box-shadow: inset 0 0 0 1.5px rgba(15,60,130,.14); transition: background .35s ease, color .35s ease, box-shadow .35s ease, rotate .5s cubic-bezier(.34,1.56,.64,1), scale .5s cubic-bezier(.34,1.56,.64,1); }
  .kp-row.on .kp-ri { color: #fff; background: linear-gradient(145deg, #f0a373, #c97c47); box-shadow: 0 10px 18px -8px rgba(201,124,71,.85); rotate: -8deg; scale: 1.1; }
  .kp-rowbar { position: absolute; left: 0; right: 0; bottom: -1px; height: 3px; pointer-events: none; }
  .kp-rowbar::after { content: ''; position: absolute; inset: 0; background: var(--kp-accent); transform-origin: 0 50%; transform: scaleX(0); }
  .kp-grid:not(.playing) .kp-row.on .kp-rowbar::after { transform: scaleX(1); }
  .kp-grid.playing .kp-row.on .kp-rowbar::after { animation: kpFill 6s linear forwards; }
  .kp-grid.playing.paused .kp-row.on .kp-rowbar::after { animation-play-state: paused; }
  @keyframes kpFill { to { transform: scaleX(1); } }

  /* penjelasan layanan aktif (ditumpuk dalam satu sel agar tata letak tidak melompat) */
  .kp-detail { position: relative; display: grid; margin-top: 1.5rem; padding: 1.15rem 1.35rem 1.25rem 1.6rem; border-radius: 1rem; background: #fff;
    box-shadow: 0 20px 36px -26px rgba(15,60,130,.5), inset 0 0 0 1px rgba(15,60,130,.08); }
  .kp-detail::before { content: ''; position: absolute; left: 0; top: 16px; bottom: 16px; width: 4px; border-radius: 4px; background: var(--kp-accent); }
  .kp-d { grid-area: 1 / 1; display: flex; flex-direction: column; align-items: flex-start; opacity: 0; visibility: hidden; translate: 0 10px;
    transition: opacity .3s ease, translate .4s cubic-bezier(.2,.8,.2,1), visibility 0s linear .3s; }
  .kp-d.on { opacity: 1; visibility: visible; translate: 0 0; transition: opacity .5s ease .15s, translate .6s cubic-bezier(.2,.8,.2,1) .15s, visibility 0s; }
  .kp-dl { display: block; margin-bottom: .3rem; font-weight: 700; font-size: .78rem; color: var(--kp-accent); }
  .kp-d p { margin: 0; font-size: 1.02rem; line-height: 1.75; color: rgba(23,35,60,.76); }
  .kp-go { display: inline-flex; align-items: center; gap: .55rem; margin-top: .9rem; padding-bottom: .15rem; border-bottom: 2px solid var(--kp-blue); font-weight: 600; font-size: .9rem; color: var(--kp-blue); transition: gap .3s ease; }
  .kp-go:hover { gap: .85rem; } .kp-go:focus-visible { outline: 3px solid var(--kp-blue); outline-offset: 4px; }

  /* --- kompas --- */
  .kp-wheel { grid-area: wheel; position: relative; width: var(--wd); max-width: 100%; aspect-ratio: 1; justify-self: center; align-self: center; transition: opacity 1s ease, scale 1.4s cubic-bezier(.2,.8,.2,1); }
  .kp-wheel::before { content: ''; position: absolute; inset: 0; border-radius: 50%;
    background: radial-gradient(circle at 50% 38%, #ffffff 0, #f1f6fd 62%, #e3edf9 100%);
    box-shadow: 0 0 0 9px var(--kp-navy), 0 0 0 11px var(--kp-accent), 0 0 0 15px rgba(15,60,130,.14), 0 44px 60px -32px rgba(7,63,134,.7), inset 0 0 34px rgba(15,60,130,.14); }
  /* skala derajat: 72 garis kecil, 12 garis besar, 4 mata angin beraksen */
  .kp-ticks, .kp-hours, .kp-card { position: absolute; inset: 0; border-radius: 50%; }
  .kp-ticks { background: repeating-conic-gradient(from -.35deg, rgba(15,60,130,.4) 0 .7deg, transparent .7deg 5deg);
    -webkit-mask-image: radial-gradient(closest-side, transparent calc(100% - 11px), #000 calc(100% - 10px), #000 calc(100% - 3px), transparent calc(100% - 2px));
            mask-image: radial-gradient(closest-side, transparent calc(100% - 11px), #000 calc(100% - 10px), #000 calc(100% - 3px), transparent calc(100% - 2px)); }
  .kp-hours { background: repeating-conic-gradient(from -.9deg, var(--kp-navy) 0 1.8deg, transparent 1.8deg 30deg);
    -webkit-mask-image: radial-gradient(closest-side, transparent calc(100% - 19px), #000 calc(100% - 18px), #000 calc(100% - 3px), transparent calc(100% - 2px));
            mask-image: radial-gradient(closest-side, transparent calc(100% - 19px), #000 calc(100% - 18px), #000 calc(100% - 3px), transparent calc(100% - 2px)); }
  .kp-card { background: repeating-conic-gradient(from -1.5deg, var(--kp-accent) 0 3deg, transparent 3deg 90deg);
    -webkit-mask-image: radial-gradient(closest-side, transparent calc(100% - 27px), #000 calc(100% - 26px), #000 calc(100% - 3px), transparent calc(100% - 2px));
            mask-image: radial-gradient(closest-side, transparent calc(100% - 27px), #000 calc(100% - 26px), #000 calc(100% - 3px), transparent calc(100% - 2px)); }
  /* mawar kompas */
  .kp-rose { position: absolute; left: 50%; top: 50%; translate: -50% -50%; width: calc(var(--wd) - var(--nd) * 2 - 56px); aspect-ratio: 1; }
  .kp-rose svg { width: 100%; height: 100%; display: block; overflow: visible; }
  .kp-orbit { position: absolute; inset: calc(var(--nd) / 2 + 24px); border-radius: 50%; border: 1.5px dashed rgba(15,60,130,.24); animation: kpSpin 160s linear infinite; }
  @keyframes kpSpin { to { transform: rotate(360deg); } }
  /* permata penyambung di antara dua layanan */
  .kp-gem { position: absolute; z-index: 1; left: 50%; top: 50%; width: 0; height: 0; transform: rotate(var(--phi)) translateX(var(--R)); }
  .kp-gem::before { content: ''; position: absolute; left: -5px; top: -5px; width: 10px; height: 10px; background: var(--kp-accent); rotate: 45deg; box-shadow: 0 0 0 3px #fff, 0 0 0 4px rgba(224,146,95,.5); }

  /* jarum kompas: menunjuk layanan aktif, bergerak memantul lalu bergetar mereda */
  .kp-ring { position: absolute; inset: 0; }
  .kp-hand { position: absolute; left: 50%; top: 50%; width: 0; height: 0; z-index: 2; transform: rotate(calc(var(--s) * var(--st) - 90deg)); transition: transform 1.1s cubic-bezier(.34,1.5,.5,1); }
  .kp-nw { position: absolute; left: 0; top: 0; width: 0; height: 0; }
  .kp-nw.settle { animation: kpGetar 1.4s ease-out .5s both; }
  @keyframes kpGetar { 0% { rotate: 0deg; } 18% { rotate: -5deg; } 38% { rotate: 3.5deg; } 58% { rotate: -2deg; } 78% { rotate: 1deg; } 100% { rotate: 0deg; } }
  .kp-nw::before { content: ''; position: absolute; left: 0; top: -9px; width: var(--L); height: 18px; clip-path: polygon(0 50%, 16% 6%, 100% 50%, 16% 94%);
    background: linear-gradient(180deg, #f6b185 50%, #c97c47 50%); filter: drop-shadow(0 4px 3px rgba(15,60,130,.35)); }
  .kp-nw::after { content: ''; position: absolute; left: calc(var(--L) * -.36); top: -8px; width: calc(var(--L) * .36); height: 16px; clip-path: polygon(100% 50%, 84% 6%, 0 50%, 84% 94%);
    background: linear-gradient(180deg, #2c5aa3 50%, #0a2a5e 50%); }

  /* penanda layanan */
  .kp-node { position: absolute; z-index: 3; left: 50%; top: 50%; width: 0; height: 0; transform: rotate(var(--phi)) translateX(var(--R)); }
  .kp-in { position: absolute; left: calc(var(--nd) / -2); top: calc(var(--nd) / -2); width: var(--nd); height: var(--nd); transform: rotate(calc(var(--phi) * -1)); }
  .kp-btn { position: relative; display: grid; place-items: center; width: 100%; height: 100%; border: 0; border-radius: 50%; cursor: pointer; font-size: 1.1rem; color: var(--kp-blue); background: #fff;
    box-shadow: 0 12px 26px -12px rgba(15,60,130,.55), inset 0 0 0 1.5px rgba(15,60,130,.12);
    transition: scale .55s cubic-bezier(.34,1.56,.64,1), background .4s ease, color .4s ease, box-shadow .4s ease; }
  @media (min-width: 768px) { .kp-btn { font-size: 1.4rem; } }
  .kp-btn:hover { scale: 1.1; } .kp-btn:focus-visible { outline: 3px solid var(--kp-blue); outline-offset: 4px; }
  .kp-node.on .kp-btn { scale: 1.22; color: #fff; background: linear-gradient(145deg, #f0a373, #c97c47); box-shadow: 0 0 0 6px rgba(224,146,95,.22), 0 18px 34px -10px rgba(201,124,71,.85); }
  .kp-node.on .kp-btn::after { content: ''; position: absolute; inset: -6px; border-radius: 50%; border: 2px solid rgba(224,146,95,.65); animation: kpPulse 2.2s ease-out infinite; }
  @keyframes kpPulse { from { transform: scale(1); opacity: .9; } to { transform: scale(1.5); opacity: 0; } }
  .kp-tip { position: absolute; left: 50%; bottom: calc(100% + 12px); translate: -50% 6px; opacity: 0; pointer-events: none; white-space: nowrap; padding: .3rem .75rem; border-radius: 999px;
    background: var(--kp-navy); color: #fff; font-weight: 600; font-size: .75rem; transition: opacity .25s ease, translate .25s ease; }
  .kp-btn:hover + .kp-tip, .kp-btn:focus-visible + .kp-tip { opacity: 1; translate: -50% 0; }
  .kp-node.on .kp-tip { display: none; }
  .kp-node.flash .kp-btn { animation: kpKedip 1.3s ease; }
  @keyframes kpKedip { 0%, 50% { box-shadow: 0 0 0 10px rgba(224,146,95,.45), 0 18px 34px -10px rgba(201,124,71,.85); } }

  /* pusat kompas */
  .kp-core { position: absolute; z-index: 4; left: 50%; top: 50%; translate: -50% -50%; width: calc(var(--wd) * .25); aspect-ratio: 1; border-radius: 50%; display: grid; place-content: center; text-align: center; color: #fff;
    background: linear-gradient(150deg, #0b61c1, #073f86); box-shadow: 0 24px 40px -20px rgba(7,63,134,.9), 0 0 0 6px #fff, 0 0 0 8px rgba(15,60,130,.18); }
  .kp-n { display: block; font-weight: 800; font-size: clamp(1.9rem, calc(var(--wd) * .08), 2.9rem); line-height: 1; }
  .kp-n.pop { animation: kpPop .6s cubic-bezier(.34,1.56,.64,1); }
  @keyframes kpPop { from { transform: scale(.6) rotate(-14deg); opacity: 0; } to { transform: none; opacity: 1; } }
  .kp-of { display: block; margin-top: .35rem; font-size: .7rem; opacity: .8; }

  /* animasi masuk */
  .kp-row { transition: opacity .7s ease calc(.3s + var(--k, 0) * .09s), translate .9s cubic-bezier(.2,.8,.2,1) calc(.3s + var(--k, 0) * .09s); }
  .kp-detail { transition: opacity .7s ease .85s, translate .9s cubic-bezier(.2,.8,.2,1) .85s, scale .9s cubic-bezier(.2,.8,.2,1) .85s; }
  .kp-ticks, .kp-hours, .kp-card { transition: rotate 1.8s cubic-bezier(.2,.8,.2,1) .25s, opacity 1s ease .25s; }
  .kp-hours { transition-delay: .5s; }
  .kp-rose { transition: rotate 2s cubic-bezier(.2,.8,.2,1) .4s, scale 1.4s cubic-bezier(.2,.8,.2,1) .4s, opacity .9s ease .4s; }
  .kp-orbit { transition: scale 1.2s cubic-bezier(.2,.8,.2,1) .4s, opacity .8s ease .4s; }
  .kp-gem::before { transition: scale .6s cubic-bezier(.34,1.56,.64,1) calc(1.1s + var(--k, 0) * .1s); }
  .kp-in { transition: scale .7s cubic-bezier(.34,1.56,.64,1) calc(.85s + var(--k, 0) * .13s), opacity .4s ease calc(.85s + var(--k, 0) * .13s); }
  .kp-hand { rotate: 0deg; transition: transform 1.1s cubic-bezier(.34,1.5,.5,1), rotate 1.9s cubic-bezier(.3,1.25,.4,1) 1.1s, opacity .5s ease 1.1s; }
  .kp-core { transition: scale .8s cubic-bezier(.34,1.56,.64,1) .55s, opacity .5s ease .55s; }
  @media (scripting: enabled) {
    .kp-grid:not(.in) .kp-wheel { opacity: 0; scale: .82; }
    .kp-grid:not(.in) .kp-row { opacity: 0; translate: -30px 0; }
    .kp-grid:not(.in) .kp-detail { opacity: 0; translate: 0 30px; scale: .96; }
    .kp-grid:not(.in) .kp-ticks { opacity: 0; rotate: -40deg; }
    .kp-grid:not(.in) .kp-hours { opacity: 0; rotate: 30deg; }
    .kp-grid:not(.in) .kp-card { opacity: 0; rotate: 50deg; }
    .kp-grid:not(.in) .kp-rose { opacity: 0; rotate: -70deg; scale: .6; }
    .kp-grid:not(.in) .kp-orbit { opacity: 0; scale: .7; }
    .kp-grid:not(.in) .kp-gem::before { scale: 0; }
    .kp-grid:not(.in) .kp-in { opacity: 0; scale: 0; }
    .kp-grid:not(.in) .kp-hand { rotate: -360deg; opacity: 0; }
    .kp-grid:not(.in) .kp-core { opacity: 0; scale: .3; }
  }
  @media (prefers-reduced-motion: reduce) {
    .kp *, .kp *::before, .kp *::after { transition: none !important; animation: none !important; }
    .kp-grid:not(.in) .kp-wheel { opacity: 1; scale: 1; }
  }

  /* ===== Contoh kebutuhan: poster geometris yang melebar ===== */
  .kbwrap { display: flex; flex-direction: column; gap: .75rem; }
  @media (min-width: 1024px) { .kbwrap { flex-direction: row; height: 26rem; } }
  .kb { --bg: #0b61c1; --fg: #fff; --a1: #e0925f; --a2: rgba(255,255,255,.14); --a3: rgba(10,42,94,.5);
    position: relative; overflow: hidden; isolation: isolate; border-radius: 1.5rem; background: var(--bg); color: var(--fg);
    box-shadow: 0 18px 30px -22px rgba(10,42,94,.55); transition: flex-grow .85s cubic-bezier(.2,.8,.2,1), box-shadow .5s ease; }
  @media (min-width: 1024px) { .kb { flex: 1 1 0; min-width: 0; } .kb.on { flex-grow: 4.6; } }
  .kb.on { box-shadow: 0 30px 44px -26px rgba(10,42,94,.7); }

  /* Karya seni: bergerak saat panel dibuka */
  .kb-art { position: absolute; z-index: 0; right: -2rem; top: -2rem; width: 17rem; height: 17rem; pointer-events: none; opacity: .55; transition: opacity .6s ease; }
  .kb-art svg { width: 100%; height: 100%; overflow: visible; }
  .kb.on .kb-art { opacity: 1; }
  @media (min-width: 1024px) { .kb-art { right: -3rem; top: -3.5rem; width: 27rem; height: 27rem; opacity: .4; } .kb.on .kb-art { opacity: 1; } }
  .kb-art [class^="a-"] { transition: transform 1.3s cubic-bezier(.34,1.3,.5,1); }
  /* 1. pelajar melangkah masuk ke pintu */
  .a-walk { transform: translateX(150px); } .kb.on .a-walk { transform: none; }
  /* 2. lulusan mengorbit target */
  .a-orbit { transform-origin: 250px 160px; transition-duration: 2.2s !important; } .kb.on .a-orbit { transform: rotate(200deg); }
  /* 3. dua lingkaran bertemu */
  .a-left { transform: translateX(-70px); } .a-right { transform: translateX(70px); mix-blend-mode: screen; }
  .kb.on .a-left, .kb.on .a-right { transform: none; }
  .a-pair { isolation: isolate; }
  /* 4. ubin berputar bergantian */
  .a-tile { transform-box: fill-box; transform-origin: center; transform: rotate(var(--r)); }
  .kb-art .a-tile { transition-delay: calc(var(--i) * 70ms); }
  .kb.on .a-tile { transform: rotate(calc(var(--r) + 90deg)); }

  /* Rel (keadaan menutup) = tombol pembuka */
  .kb-toggle { position: relative; z-index: 2; display: flex; align-items: center; gap: 1rem; width: 100%; padding: 1.25rem 1.35rem; text-align: left; color: inherit; background: none; border: 0; cursor: pointer; }
  .kb-toggle:focus-visible { outline: 3px solid currentColor; outline-offset: -6px; border-radius: 1.5rem; }
  .kb-no { font-weight: 700; font-size: 1.75rem; line-height: 1; font-variant-numeric: tabular-nums; opacity: .85; }
  .kb-judul { flex: 1; font-weight: 600; font-size: 1.05rem; line-height: 1.3; }
  .kb-plus { position: relative; flex: none; width: 2.4rem; height: 2.4rem; border-radius: 50%; border: 1.5px solid currentColor; transition: transform .5s cubic-bezier(.34,1.56,.64,1), background .3s ease, color .3s ease; }
  .kb-plus::before, .kb-plus::after { content: ''; position: absolute; left: 50%; top: 50%; background: currentColor; border-radius: 2px; transform: translate(-50%, -50%); transition: transform .4s ease; }
  .kb-plus::before { width: 12px; height: 2px; } .kb-plus::after { width: 2px; height: 12px; }
  .kb.on .kb-plus::after { transform: translate(-50%, -50%) scaleY(0); }
  .kb-toggle:hover .kb-plus { transform: rotate(90deg) scale(1.1); background: var(--fg); color: var(--bg); }
  @media (min-width: 1024px) {
    .kb-toggle { position: absolute; inset: 0; flex-direction: column; justify-content: space-between; align-items: center; padding: 1.5rem 0; transition: opacity .35s ease; }
    .kb-judul { flex: none; max-height: 15rem; writing-mode: vertical-rl; transform: rotate(180deg); text-wrap: balance; font-size: 1.2rem; text-align: center; }
    .kb.on .kb-toggle { opacity: 0; pointer-events: none; }
  }

  /* Isi panel terbuka */
  .kb-full { display: grid; grid-template-rows: 0fr; visibility: hidden; position: relative; z-index: 1; transition: grid-template-rows .6s cubic-bezier(.2,.8,.2,1), visibility 0s linear .6s; }
  .kb.on .kb-full { grid-template-rows: 1fr; visibility: visible; transition: grid-template-rows .6s cubic-bezier(.2,.8,.2,1), visibility 0s; }
  .kb-inner { overflow: hidden; min-height: 0; }
  .kb-open { padding: .25rem 1.35rem 1.5rem; max-width: 26rem; }
  @media (min-width: 1024px) {
    .kb-full { position: absolute; inset: 0; display: block; opacity: 0; transition: opacity .3s ease, visibility 0s linear .3s; }
    .kb.on .kb-full { opacity: 1; transition: opacity .5s ease .35s, visibility 0s; }
    .kb-inner { overflow: visible; height: 100%; }
    .kb-open { position: absolute; left: 2.25rem; bottom: 2rem; width: 22rem; padding: 0; }
  }
  .kb-label { font-size: 11px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; opacity: .75; }
  .kb-chip { display: inline-flex; align-items: center; gap: .55rem; margin-top: 1.1rem; padding: .5rem 1rem; border-radius: 999px; border: 1.5px solid currentColor; font-size: .8125rem; font-weight: 600;
    transition: background .3s ease, color .3s ease, border-color .3s ease; }
  .kb-chip i { transition: transform .3s ease; }
  .kb-chip:hover { background: var(--fg); color: var(--bg); border-color: var(--fg); } .kb-chip:hover i { transform: translateX(4px); }
  .kb-chip:focus-visible { outline: 2px solid currentColor; outline-offset: 3px; }

  @media (scripting: enabled) { .kbwrap:not(.in) .kb { opacity: 0; } }
  .kbwrap.in .kb { animation: kbMasuk .8s cubic-bezier(.2,.8,.2,1) backwards; animation-delay: var(--d, 0s); }
  @keyframes kbMasuk { from { opacity: 0; transform: translateY(26px); } }
  @media (prefers-reduced-motion: reduce) {
    .kb, .kb-art, .kb-art [class^="a-"], .kb-full, .kb-plus, .kb-plus::after, .kb-chip i { transition: none !important; }
    .kbwrap.in .kb { animation: none; }
  }
  /* ===== Alur pengajuan: pesawat kertas menyusuri rute ===== */
  .al { position: relative; }
  .al-svg { position: absolute; left: 0; top: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; z-index: 1; }
  .al-rail { fill: none; stroke: rgba(15,60,130,.32); stroke-width: 4; stroke-linecap: round; stroke-dasharray: .1 12; }
  .al-trail { fill: none; stroke: #e0925f; stroke-width: 4; stroke-linecap: round; filter: drop-shadow(0 0 6px rgba(224,146,95,.65)); }
  .al-plane { position: absolute; left: 0; top: 0; width: 44px; height: 44px; margin: -22px 0 0 -22px; z-index: 4; pointer-events: none; will-change: transform;
    filter: drop-shadow(0 10px 8px rgba(15,60,130,.35)); }
  .al-plane svg { width: 100%; height: 100%; display: block; }

  .al-step { position: relative; display: grid; grid-template-columns: 4rem 1fr; align-items: center; column-gap: .75rem; padding: 1.4rem 0; }
  .al-mk { grid-column: 1; grid-row: 1; position: relative; z-index: 3; justify-self: center; display: grid; place-items: center; width: 3.25rem; height: 3.25rem; border-radius: 50%;
    background: #fff; color: #0f3c82; border: 2px dashed rgba(15,60,130,.4); font-weight: 700; font-size: 1.15rem;
    transition: transform .7s cubic-bezier(.34,1.56,.64,1), background .5s ease, color .4s ease, border-color .4s ease, box-shadow .6s ease; }
  .al-mk > * { grid-area: 1 / 1; transition: opacity .35s ease, transform .6s cubic-bezier(.34,1.56,.64,1); }
  .al-mk .al-ico { opacity: 0; transform: scale(.3) rotate(-60deg); font-size: 1.1rem; }
  .al-step.on .al-mk { transform: scale(1.1); border-color: transparent; color: #fff; background: linear-gradient(145deg, #2f86f0, #0f3c82);
    box-shadow: 0 0 0 7px rgba(11,97,193,.13), 0 18px 28px -12px rgba(15,60,130,.75); }
  .al-step.on .al-mk .al-num { opacity: 0; transform: scale(.3); }
  .al-step.on .al-mk .al-ico { opacity: 1; transform: none; }
  .al-step:last-child.on .al-mk { background: linear-gradient(145deg, #f0a373, #c97c47); box-shadow: 0 0 0 7px rgba(224,146,95,.2), 0 18px 28px -12px rgba(201,124,71,.85); }
  .al-konfeti { position: absolute; left: 50%; top: 50%; width: 9px; height: 9px; z-index: 6; pointer-events: none; }

  .al-card { grid-column: 2; grid-row: 1; position: relative; z-index: 0; padding: 1.35rem 1.5rem; border-radius: 1.25rem; background: #fff; border: 1px solid rgba(15,60,130,.1);
    transition: opacity .6s ease, transform .85s cubic-bezier(.2,.9,.3,1.1), box-shadow .6s ease, border-color .5s ease; }
  .al-step.on .al-card { box-shadow: 0 24px 40px -28px rgba(15,60,130,.55); border-color: rgba(224,146,95,.45); }
  .al-ghost { position: absolute; right: 1rem; top: -.55rem; z-index: -1; font-weight: 800; font-size: 5.5rem; line-height: 1; pointer-events: none;
    color: transparent; -webkit-text-stroke: 2px rgba(15,60,130,.12); transition: -webkit-text-stroke-color .6s ease, transform .8s cubic-bezier(.34,1.56,.64,1); }
  .al-step.on .al-ghost { -webkit-text-stroke-color: rgba(224,146,95,.55); transform: translateY(-6px) rotate(-4deg); }
  .al-kicker { font-size: 11px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: rgba(15,60,130,.55); transition: color .5s ease; }
  .al-step.on .al-kicker { color: #c97c47; }
  @media (scripting: enabled) { .al-step:not(.on) .al-card { opacity: .38; transform: translateX(22px); } }

  @media (min-width: 768px) {
    .al-step { grid-template-columns: 1fr 8rem 1fr; column-gap: 0; padding: 1.6rem 0; }
    .al-mk { grid-column: 2; width: 4.5rem; height: 4.5rem; font-size: 1.45rem; }
    .al-mk .al-ico { font-size: 1.45rem; }
    .al-card { max-width: 26rem; padding: 1.6rem 1.75rem; }
    .al-step.kiri .al-card { grid-column: 1; justify-self: end; text-align: right; }
    .al-step.kanan .al-card { grid-column: 3; justify-self: start; }
    .al-step.kiri .al-ghost { right: auto; left: 1rem; }
    .al-step.kiri .al-card::after, .al-step.kanan .al-card::after { content: ''; position: absolute; top: 50%; width: 1.75rem; border-top: 2px dashed rgba(15,60,130,.3); transition: border-color .5s ease; }
    .al-step.kiri .al-card::after { right: -1.75rem; } .al-step.kanan .al-card::after { left: -1.75rem; }
    .al-step.on .al-card::after { border-top-style: solid; border-color: #e0925f; }
    .al-ghost { font-size: 6.5rem; }
  }
  @media (min-width: 768px) and (scripting: enabled) { .al-step.kiri:not(.on) .al-card { transform: translateX(-26px); } }

  @media (prefers-reduced-motion: reduce) {
    .al-mk, .al-mk > *, .al-card, .al-ghost { transition: none; }
    .al-plane { display: none; }
  }
</style>
@endpush

@section('content')
<section class="hero relative overflow-hidden text-white pt-16 pb-28">
  <i class="fa-solid fa-gear hero-gear text-[220px] -right-10 top-8 hidden md:block"></i>
  <i class="fa-solid fa-gear hero-gear text-[110px] right-64 bottom-10 hidden md:block"></i>

  <div class="max-w-7xl mx-auto px-6 relative">
    <p class="wow animate__fadeIn text-white/70 text-sm mb-3">
      <a href="{{ url('/') }}" class="hover:text-white">Beranda</a> / Layanan Kerja Sama
    </p>
    <h1 class="wow animate__fadeInLeft font-heading font-bold text-3xl md:text-5xl leading-tight max-w-3xl"
        data-wow-delay=".15s" data-wow-duration=".9s">
      Layanan kerja sama untuk mitra industri dan dunia usaha
    </h1>
    <p class="wow animate__fadeInUp mt-5 text-white/80 max-w-2xl" data-wow-delay=".45s">
      SMK Kosgoro menyediakan berbagai bentuk kolaborasi yang dapat disesuaikan dengan kebutuhan mitra,
      mulai dari perjanjian kerja sama, penempatan siswa, hingga pengembangan kompetensi lulusan.
    </p>
    <div class="wow animate__fadeInUp mt-8 flex flex-wrap gap-4" data-wow-delay=".6s">
      <a href="{{ route('kontak') }}" class="bg-accent hover:bg-[#c97c47] text-white font-heading font-semibold px-6 py-3 rounded-full transition">
        Ajukan Kerja Sama
      </a>
      <a href="#jenis" class="border border-white/40 hover:bg-white/10 font-heading font-semibold px-6 py-3 rounded-full transition">
        Lihat Layanan
      </a>
    </div>
  </div>
</section>

<section id="jenis" class="kp max-w-7xl mx-auto px-6 py-20">
  <div class="max-w-2xl mb-12 wow animate__animated animate__fadeIn">
    <p class="font-heading font-semibold text-sm uppercase tracking-wider text-primary">Apa yang kami tawarkan</p>
    <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark mt-3">Jenis Layanan Kerja Sama</h2>
    <p class="text-ink/60 mt-4 leading-relaxed">
      Enam bentuk kerja sama dalam satu kompas. Arahkan kursor atau pilih salah satu layanan, jarum kompas akan menunjuknya. Tim kami siap membantu dari awal hingga pelaksanaan.
    </p>
  </div>

  @php
    $jml = count($layanan); $sudut = 360 / $jml;
  @endphp

  <div id="kp" class="kp-grid">

    {{-- Daftar layanan + penjelasan --}}
    <div class="kp-items">
      <ul class="kp-list" aria-label="Daftar {{ $jml }} jenis layanan">
        @foreach ($layanan as $i => $item)
          <li id="{{ $item['id'] }}" class="kp-row {{ $i === 0 ? 'on' : '' }}" style="--k: {{ $i }}">
            <button type="button" class="kp-rowbtn" aria-label="Layanan {{ $i + 1 }}: {{ $item['judul'] }}" @if ($i === 0) aria-current="true" @endif>
              <span class="kp-rn font-heading" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="kp-rt font-heading">{{ $item['judul'] }}</span>
              <span class="kp-ri" aria-hidden="true"><i class="{{ $item['ikon'] }}"></i></span>
            </button>
            <span class="kp-rowbar" aria-hidden="true"></span>
          </li>
        @endforeach
      </ul>

      <div class="kp-detail" aria-live="polite">
        @foreach ($layanan as $i => $item)
          <div class="kp-d {{ $i === 0 ? 'on' : '' }}">
            <span class="kp-dl">Layanan {{ $i + 1 }} dari {{ $jml }}</span>
            <p>{{ $item['deskripsi'] }}</p>
            <a href="{{ $item['tautan'] }}" class="kp-go">{{ $item['aksi'] }} <i class="fa-solid fa-arrow-right text-xs"></i></a>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Kompas --}}
    <div class="kp-wheel" role="group" aria-label="Kompas {{ $jml }} jenis layanan">
      <span class="kp-ticks" aria-hidden="true"></span>
      <span class="kp-hours" aria-hidden="true"></span>
      <span class="kp-card" aria-hidden="true"></span>

      <span class="kp-rose" aria-hidden="true">
        <svg viewBox="-100 -100 200 200">
          <circle r="97" fill="none" stroke="rgba(15,60,130,.16)" stroke-width="1"/>
          <circle r="62" fill="none" stroke="rgba(15,60,130,.12)" stroke-width="1" stroke-dasharray="2 5"/>
          <g transform="rotate(45)"><polygon points="0,-64 9,-9 64,0 9,9 0,64 -9,9 -64,0 -9,-9" fill="rgba(224,146,95,.34)"/>
            <polygon points="0,-64 9,-9 0,0" fill="rgba(224,146,95,.6)"/><polygon points="64,0 9,9 0,0" fill="rgba(224,146,95,.6)"/><polygon points="0,64 -9,9 0,0" fill="rgba(224,146,95,.6)"/><polygon points="-64,0 -9,-9 0,0" fill="rgba(224,146,95,.6)"/></g>
          <polygon points="0,-97 14,-14 97,0 14,14 0,97 -14,14 -97,0 -14,-14" fill="rgba(15,60,130,.13)"/>
          <polygon points="0,-97 14,-14 0,0" fill="rgba(15,60,130,.3)"/><polygon points="97,0 14,14 0,0" fill="rgba(15,60,130,.3)"/><polygon points="0,97 -14,14 0,0" fill="rgba(15,60,130,.3)"/><polygon points="-97,0 -14,-14 0,0" fill="rgba(15,60,130,.3)"/>
        </svg>
      </span>

      <span class="kp-orbit" aria-hidden="true"></span>
      @foreach ($layanan as $i => $item)
        <span class="kp-gem" style="--phi: {{ -90 + ($i + .5) * $sudut }}deg; --k: {{ $i }}" aria-hidden="true"></span>
      @endforeach

      <div class="kp-ring" id="kpRing" style="--s: 0; --st: {{ $sudut }}deg">
        <span class="kp-hand" aria-hidden="true"><span class="kp-nw"></span></span>
        @foreach ($layanan as $i => $item)
          <div class="kp-node {{ $i === 0 ? 'on' : '' }}" style="--phi: {{ -90 + $i * $sudut }}deg; --k: {{ $i }}">
            <div class="kp-in">
              <button type="button" class="kp-btn" aria-label="Layanan {{ $i + 1 }}: {{ $item['judul'] }}" @if ($i === 0) aria-current="true" @endif><i class="{{ $item['ikon'] }}" aria-hidden="true"></i></button>
              <span class="kp-tip font-heading" aria-hidden="true">{{ $item['judul'] }}</span>
            </div>
          </div>
        @endforeach
      </div>

      <div class="kp-core" aria-hidden="true"><span class="kp-n font-heading" id="kpN">1</span><span class="kp-of">dari {{ $jml }} layanan</span></div>
    </div>
  </div>
</section>

<section id="contoh" class="py-20 border-y border-black/5">
  @php
    // Warna dan karya seni tiap panel: urutan mengikuti $contoh
    $poster = [
      ['bg' => '#0b61c1', 'fg' => '#ffffff', 'a1' => '#e0925f', 'a2' => 'rgba(255,255,255,.16)', 'a3' => 'rgba(10,42,94,.55)'],
      ['bg' => '#e0925f', 'fg' => '#0a2a5e', 'a1' => '#0f3c82', 'a2' => 'rgba(15,60,130,.14)',   'a3' => '#ffffff'],
      ['bg' => '#0f3c82', 'fg' => '#ffffff', 'a1' => '#e0925f', 'a2' => '#0b61c1',               'a3' => '#ffffff'],
      ['bg' => '#f3e4cf', 'fg' => '#0a2a5e', 'a1' => '#0f3c82', 'a2' => '#e0925f',               'a3' => '#0b61c1'],
    ];
    $putarUbin = [0, 90, 180, 270, 90, 0, 270, 180, 0];
  @endphp
  <div class="max-w-7xl mx-auto px-6">
    <div class="max-w-2xl mb-12 wow animate__animated animate__fadeIn">
      <p class="font-heading font-semibold text-sm uppercase tracking-wider text-primary">Contoh penerapan</p>
      <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark mt-3">Contoh Kebutuhan Mitra</h2>
      <p class="text-ink/60 mt-4 leading-relaxed">
        Beberapa skenario yang sering kami tangani. Arahkan kursor atau ketuk panel yang paling mendekati kebutuhan Anda, lalu ikuti langkah awalnya.
      </p>
    </div>

    <div id="kbwrap" class="kbwrap">
      @foreach ($contoh as $i => $item)
        @php $no = str_pad($i + 1, 2, '0', STR_PAD_LEFT); $w = $poster[$i % 4]; @endphp
        <article class="kb {{ $i === 0 ? 'on' : '' }}" data-on="{{ $i === 0 ? 'true' : 'false' }}"
                 style="--bg: {{ $w['bg'] }}; --fg: {{ $w['fg'] }}; --a1: {{ $w['a1'] }}; --a2: {{ $w['a2'] }}; --a3: {{ $w['a3'] }}; --d: {{ $i * 0.12 }}s">

          <div class="kb-art" aria-hidden="true">
            <svg viewBox="0 0 400 400">
              @if ($i % 4 === 0)
                {{-- Pintu & pelajar --}}
                <path d="M400 0H240A160 160 0 0 0 400 160Z" fill="var(--a2)"/>
                <path d="M100 400V215a100 100 0 0 1 200 0V400Z" fill="var(--a2)"/>
                <path d="M140 400V218a60 60 0 0 1 120 0V400Z" fill="var(--a3)"/>
                <g class="a-walk"><circle cx="200" cy="232" r="20" fill="var(--a1)"/><rect x="178" y="258" width="44" height="150" rx="22" fill="var(--a1)"/></g>
                @for ($d = 0; $d < 15; $d++)<circle cx="{{ 24 + ($d % 5) * 20 }}" cy="{{ 240 + intdiv($d, 5) * 20 }}" r="3" fill="var(--a2)"/>@endfor
              @elseif ($i % 4 === 1)
                {{-- Target & orbit --}}
                <circle cx="250" cy="160" r="160" fill="var(--a2)"/>
                <circle cx="250" cy="160" r="112" fill="var(--a2)"/>
                <circle cx="250" cy="160" r="64" fill="var(--a1)"/>
                <circle cx="250" cy="160" r="22" fill="var(--a3)"/>
                <g class="a-orbit">
                  <circle cx="250" cy="160" r="136" fill="none" stroke="var(--a1)" stroke-width="2" stroke-dasharray="3 9"/>
                  <circle cx="386" cy="160" r="12" fill="var(--a1)"/><circle cx="154" cy="68" r="8" fill="var(--a1)"/><circle cx="182" cy="262" r="6" fill="var(--a1)"/>
                </g>
              @elseif ($i % 4 === 2)
                {{-- Dua lingkaran bertemu --}}
                <g class="a-pair">
                  <circle class="a-left" cx="160" cy="175" r="112" fill="var(--a2)"/>
                  <circle class="a-right" cx="260" cy="175" r="112" fill="var(--a1)"/>
                </g>
                <circle cx="210" cy="175" r="5" fill="var(--a3)"/>
                <path d="M0 330H400" stroke="var(--a2)" stroke-width="2" stroke-dasharray="2 10"/>
              @else
                {{-- Ubin seperempat lingkaran --}}
                @foreach (range(0, 8) as $t)
                  <g transform="translate({{ 70 + ($t % 3) * 100 }} {{ 30 + intdiv($t, 3) * 100 }})">
                    <path class="a-tile" style="--r: {{ $putarUbin[$t] }}deg; --i: {{ $t }}" d="M0 100A100 100 0 0 1 100 0V100Z" fill="var({{ ['--a1', '--a2', '--a3'][($t * 2) % 3] }})"/>
                  </g>
                @endforeach
              @endif
            </svg>
          </div>

          <button type="button" class="kb-toggle" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="kb-{{ $i }}">
            <span class="kb-no">{{ $no }}</span>
            <span class="kb-judul">{{ $item['kebutuhan'] }}</span>
            <span class="kb-plus" aria-hidden="true"></span>
          </button>

          <div id="kb-{{ $i }}" class="kb-full" role="region" aria-label="{{ $item['kebutuhan'] }}">
            <div class="kb-inner">
              <div class="kb-open">
                <p class="kb-label">Kebutuhan mitra · {{ $no }}</p>
                <h3 class="font-heading font-bold text-2xl lg:text-[1.65rem] leading-tight mt-2">{{ $item['kebutuhan'] }}</h3>
                <p class="text-sm leading-relaxed mt-3 opacity-85">{{ $item['langkah'] }}</p>
                <a href="{{ $item['tautan'] }}" class="kb-chip">Layanan: {{ $item['layanan'] }} <i class="fa-solid fa-arrow-right text-[11px]"></i></a>
              </div>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <p class="text-sm text-ink/60 mt-8 wow animate__animated animate__fadeIn">
      Belum menemukan kebutuhan Anda?
      <a href="{{ route('kontak') }}" class="font-heading font-semibold text-primary hover:underline">Hubungi tim kerja sama</a>.
    </p>
  </div>
</section>

<section id="alur" class="relative overflow-hidden bg-white py-20 border-y border-black/5">
  @php $ikonAlur = ['fa-envelope-open-text', 'fa-comments', 'fa-file-signature', 'fa-flag-checkered']; @endphp
  <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-primary/5 blur-3xl" aria-hidden="true"></div>
  <div class="absolute bottom-10 -left-24 w-72 h-72 rounded-full bg-accent/10 blur-3xl" aria-hidden="true"></div>

  <div class="max-w-6xl mx-auto px-6 relative">
    <div class="max-w-2xl mb-12 wow animate__animated animate__fadeIn">
      <p class="font-heading font-semibold text-sm uppercase tracking-wider text-primary">Bagaimana prosesnya</p>
      <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark mt-3">Alur Pengajuan Kerja Sama</h2>
      <p class="text-ink/60 mt-4 leading-relaxed">
        Proses pengajuan sengaja dibuat sederhana agar mitra dapat segera memulai program bersama kami. Gulir halaman dan ikuti pesawat kertas dari langkah pertama hingga kerja sama berjalan.
      </p>
    </div>

    <div id="alurRute" class="al">
      <svg id="alSvg" class="al-svg" aria-hidden="true">
        <path id="alRail" class="al-rail"/>
        <path id="alTrail" class="al-trail"/>
      </svg>
      <div id="alPlane" class="al-plane" aria-hidden="true">
        <svg viewBox="0 0 44 44">
          <path d="M4 9 L40 22 L4 35 L12 22 Z" fill="#e0925f"/>
          <path d="M4 9 L12 22 L40 22 Z" fill="#f4bd96"/>
          <path d="M12 22 L40 22 L4 35 Z" fill="#c97c47"/>
        </svg>
      </div>

      <ol class="relative list-none m-0 p-0">
        @foreach ($alur as $i => $langkah)
          <li class="al-step {{ $i % 2 === 0 ? 'kiri' : 'kanan' }}">
            <div class="al-mk" aria-hidden="true">
              <span class="al-num">{{ $i + 1 }}</span>
              <i class="al-ico fa-solid {{ $ikonAlur[$i % 4] }}"></i>
            </div>
            <div class="al-card">
              <span class="al-ghost" aria-hidden="true">{{ $i + 1 }}</span>
              <p class="al-kicker">Langkah {{ $i + 1 }}</p>
              <h3 class="font-heading font-semibold text-xl text-ink mt-1.5">{{ $langkah['judul'] }}</h3>
              <p class="text-sm text-ink/65 leading-relaxed mt-2">{{ $langkah['deskripsi'] }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">
  <div class="wow animate__animated animate__fadeIn bg-primary rounded-3xl px-8 md:px-16 py-14 text-center text-white relative overflow-hidden">
    <i class="fa-solid fa-gear absolute text-[180px] opacity-10 -left-10 -bottom-14"></i>
    <h2 class="font-heading font-bold text-3xl relative">Siap menjadi mitra kerja sama kami?</h2>
    <p class="text-white/80 mt-3 max-w-xl mx-auto relative">
      Mari berkolaborasi menyiapkan lulusan SMK Kosgoro yang siap kerja dan berdaya saing.
    </p>
    <div class="relative mt-7 flex flex-wrap justify-center gap-4">
      <a href="{{ route('kontak') }}" class="inline-block bg-accent hover:bg-[#c97c47] font-heading font-semibold px-7 py-3.5 rounded-full transition">
        Hubungi Tim Kerja Sama
      </a>
      <a href="{{ route('template.index') }}" class="inline-block border border-white/40 hover:bg-white/10 font-heading font-semibold px-7 py-3.5 rounded-full transition">
        Lihat Dokumen &amp; Template
      </a>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  // Jenis layanan: kompas kerja sama
  (() => {
    const kp = document.getElementById('kp');
    if (!kp) return;
    const ring = document.getElementById('kpRing'), numEl = document.getElementById('kpN'), nw = kp.querySelector('.kp-nw');
    const rows = [...kp.querySelectorAll('.kp-row')], descs = [...kp.querySelectorAll('.kp-d')], nodes = [...kp.querySelectorAll('.kp-node')];
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const N = rows.length;
    let step = 0, cur = 0, locked = false, hov = false, foc = false, away = true;

    const sync = () => { kp.classList.toggle('playing', !reduce && !locked); kp.classList.toggle('paused', hov || foc || away); };
    const mark = (el, on) => { const b = el.querySelector('.kp-btn, .kp-rowbtn'); if (on) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); };
    const setStep = (s, first) => {
      step = s; cur = ((s % N) + N) % N;
      ring.style.setProperty('--s', s);
      rows.forEach((el, i) => { el.classList.toggle('on', i === cur); mark(el, i === cur); });
      descs.forEach((el, i) => el.classList.toggle('on', i === cur));
      nodes.forEach((el, i) => { el.classList.toggle('on', i === cur); mark(el, i === cur); });
      numEl.textContent = cur + 1;
      if (!first) {
        numEl.classList.remove('pop'); void numEl.offsetWidth; numEl.classList.add('pop');
        nw.classList.remove('settle'); void nw.offsetWidth; nw.classList.add('settle');   // jarum bergetar mereda
      }
    };
    const goTo = i => { let d = i - cur; if (d > N / 2) d -= N; if (d < -N / 2) d += N; if (d) setStep(step + d); };   // selalu lewat jalur terpendek
    const pick = fn => { locked = true; fn(); sync(); };
    const arrowTo = (e, i, list) => {
      const to = (e.key === 'ArrowRight' || e.key === 'ArrowDown') ? (i + 1) % N : (e.key === 'ArrowLeft' || e.key === 'ArrowUp') ? (i + N - 1) % N : null;
      if (to === null) return;
      e.preventDefault(); pick(() => goTo(to)); list[to].querySelector('.kp-btn, .kp-rowbtn').focus();
    };

    nodes.forEach((nd, i) => {
      const btn = nd.querySelector('.kp-btn');
      btn.addEventListener('click', () => pick(() => goTo(i)));
      btn.addEventListener('keydown', e => arrowTo(e, i, nodes));
    });
    rows.forEach((rw, i) => {
      const btn = rw.querySelector('.kp-rowbtn');
      btn.addEventListener('click', () => pick(() => goTo(i)));
      btn.addEventListener('keydown', e => arrowTo(e, i, rows));
      rw.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') goTo(i); });   // menyorot baris sudah menggerakkan jarum
    });
    kp.addEventListener('animationend', e => { if (e.animationName === 'kpFill') setStep(step + 1); });   // putar otomatis tiap 6 detik
    kp.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') { hov = true; sync(); } });
    kp.addEventListener('pointerleave', () => { hov = false; sync(); });
    kp.addEventListener('focusin', () => { foc = true; sync(); });
    kp.addEventListener('focusout', () => { foc = false; sync(); });

    setStep(0, true);
    if (reduce) { kp.classList.add('in'); away = false; }
    else if ('IntersectionObserver' in window) {
      new IntersectionObserver(es => { away = !es[0].isIntersecting; if (!away) kp.classList.add('in'); sync(); }, { threshold: .3 }).observe(kp);
    } else { kp.classList.add('in'); away = false; }
    sync();

    // Tautan dari "Contoh Kebutuhan Mitra" (#layanan-pkl, dst.) membuat jarum menunjuk layanan itu
    const dariHash = () => {
      const id = decodeURIComponent(location.hash.slice(1)), i = rows.findIndex(r => r.id === id);
      if (i < 0) return;
      pick(() => goTo(i));
      const nd = nodes[i]; nd.classList.remove('flash'); void nd.offsetWidth; nd.classList.add('flash');
    };
    addEventListener('hashchange', dariHash);
    dariHash();
  })();

  // Contoh kebutuhan: panel poster melebar mengikuti kursor / ketukan
  (() => {
    const wrap = document.getElementById('kbwrap');
    if (!wrap) return;
    const panels = [...wrap.querySelectorAll('.kb')];
    const hoverMode = matchMedia('(min-width: 1024px) and (hover: hover) and (pointer: fine)');
    let tunda;

    const buka = k => panels.forEach(p => {
      const on = p === k;
      p.classList.toggle('on', on); p.dataset.on = on;
      p.querySelector('.kb-toggle').setAttribute('aria-expanded', on);
    });
    panels.forEach(k => {
      k.querySelector('.kb-toggle').addEventListener('click', () => buka(k));
      k.addEventListener('pointerenter', e => {
        if (e.pointerType !== 'mouse' || !hoverMode.matches) return;
        clearTimeout(tunda); tunda = setTimeout(() => buka(k), 90);   // jeda singkat agar tidak berkedip saat kursor melintas
      });
      k.addEventListener('pointerleave', () => clearTimeout(tunda));
    });

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(es => { if (es[0].isIntersecting) { wrap.classList.add('in'); io.disconnect(); } }, { threshold: .15 });
      io.observe(wrap);
    } else wrap.classList.add('in');
  })();

  // Alur pengajuan: pesawat kertas terbang menyusuri rute mengikuti scroll
  (() => {
    const root = document.getElementById('alurRute');
    if (!root) return;
    const svg = document.getElementById('alSvg'), rail = document.getElementById('alRail'), trail = document.getElementById('alTrail'), plane = document.getElementById('alPlane');
    const steps = [...root.querySelectorAll('.al-step')];
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let L = 0, table = [], mkLen = [], cur = 0, raf = null, visible = false, meledak = false;

    const lenFromY = y => {                         // y rute selalu naik, jadi cukup pencarian biner
      let lo = 0, hi = table.length - 1;
      if (y <= table[0][1]) return 0; if (y >= table[hi][1]) return L;
      while (hi - lo > 1) { const mid = (lo + hi) >> 1; if (table[mid][1] < y) lo = mid; else hi = mid; }
      const [l0, y0] = table[lo], [l1, y1] = table[hi];
      return l0 + (l1 - l0) * ((y - y0) / ((y1 - y0) || 1));
    };

    const build = () => {
      const R = root.getBoundingClientRect(); if (!R.width) return;
      svg.setAttribute('viewBox', `0 0 ${R.width} ${R.height}`);
      const pts = steps.map(st => { const m = st.querySelector('.al-mk').getBoundingClientRect(); return { x: m.left - R.left + m.width / 2, y: m.top - R.top + m.height / 2 }; });
      const amp = R.width >= 768 ? 58 : 16;
      const all = [{ x: pts[0].x, y: 0 }, ...pts];
      let d = `M${all[0].x} ${all[0].y}`;
      for (let k = 1; k < all.length; k++) {         // kelok bergantian kiri-kanan, sambungan tetap mulus
        const a = all[k - 1], b = all[k], h = b.y - a.y, sg = k % 2 ? 1 : -1;
        d += ` C${a.x + sg * amp} ${a.y + h * .35}, ${b.x + sg * amp} ${b.y - h * .35}, ${b.x} ${b.y}`;
      }
      rail.setAttribute('d', d); trail.setAttribute('d', d);
      L = rail.getTotalLength(); table = [];
      for (let l = 0; l < L; l += 4) table.push([l, rail.getPointAtLength(l).y]);
      table.push([L, rail.getPointAtLength(L).y]);
      mkLen = pts.map(p => lenFromY(p.y));
      draw(cur);
    };

    const draw = len => {
      const p = rail.getPointAtLength(len), a = rail.getPointAtLength(Math.max(0, len - 3)), b = rail.getPointAtLength(Math.min(L, len + 3));
      const ang = Math.atan2(b.y - a.y, b.x - a.x) * 180 / Math.PI + (reduce ? 0 : Math.sin(performance.now() / 260) * 4);
      plane.style.transform = `translate3d(${p.x}px, ${p.y}px, 0) rotate(${ang}deg)`;
      trail.setAttribute('stroke-dasharray', `${len} ${L + 10}`);
      steps.forEach((st, i) => { const on = len >= mkLen[i] - 6; if (on !== st.classList.contains('on')) st.classList.toggle('on', on); });
      if (!meledak && !reduce && len >= mkLen[mkLen.length - 1] - 6) { meledak = true; burst(); }
    };

    const burst = () => {                           // percikan geometris saat tiba di tujuan
      const m = steps[steps.length - 1].querySelector('.al-mk'), warna = ['#e0925f', '#0b61c1', '#34d399', '#fbbf24', '#8f96ff', '#0f3c82'];
      for (let n = 0; n < 24; n++) {
        const el = document.createElement('i'); el.className = 'al-konfeti';
        el.style.background = warna[n % warna.length];
        const bentuk = n % 3; if (bentuk === 0) el.style.borderRadius = '50%'; else if (bentuk === 2) el.style.clipPath = 'polygon(50% 0, 100% 100%, 0 100%)';
        m.appendChild(el);
        const ang = Math.random() * Math.PI * 2, jarak = 70 + Math.random() * 110;
        el.animate([
          { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
          { transform: `translate(calc(-50% + ${Math.cos(ang) * jarak}px), calc(-50% + ${Math.sin(ang) * jarak + 50}px)) rotate(${Math.random() * 540}deg) scale(.5)`, opacity: 0 }
        ], { duration: 900 + Math.random() * 600, easing: 'cubic-bezier(.2,.8,.3,1)' }).onfinish = () => el.remove();
      }
    };

    const frame = () => {
      const R = root.getBoundingClientRect();
      const target = Math.max(0, Math.min(L, lenFromY(innerHeight * .6 - R.top)));
      cur += (target - cur) * .1;
      draw(cur);
      raf = visible ? requestAnimationFrame(frame) : null;
    };

    build();
    if (reduce) { cur = L; draw(L); return; }
    if ('ResizeObserver' in window) new ResizeObserver(build).observe(root); else addEventListener('resize', build);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(es => { visible = es[0].isIntersecting; if (visible && !raf) raf = requestAnimationFrame(frame); }, { rootMargin: '120px 0px' }).observe(root);
    } else { visible = true; raf = requestAnimationFrame(frame); }
  })();
</script>
@endpush