{{-- Kartu template dokumen, dipakai halaman publik dan dashboard.
     Opsional: @include('template._daftar', ['ofset' => true]) agar kolom tengah sedikit turun (dipakai di halaman publik). --}}
@once
<style>
  /* ===== Kartu template: lembar dokumen berlipat sudut, ikon dibingkai kurung siku ===== */
  .dk-grid { display: grid; gap: 1.5rem 1.25rem; grid-template-columns: 1fr; }
  @media (min-width: 640px)  { .dk-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (min-width: 1280px) { .dk-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } .dk-ofset .dk:nth-child(3n+2) { margin-top: 1.75rem; } }

  .dk { --ac: #e0925f; position: relative; filter: drop-shadow(0 1px 1px rgba(15,60,130,.14)) drop-shadow(0 14px 16px rgba(15,60,130,.1));
    transition: transform .5s cubic-bezier(.2,.8,.2,1), filter .5s ease; }
  .dk:hover, .dk:focus-within { transform: translateY(-7px); filter: drop-shadow(0 1px 1px rgba(15,60,130,.16)) drop-shadow(0 26px 22px rgba(15,60,130,.2)); }

  /* lembar: sudut kanan atas terlipat, lipatan membesar saat disorot */
  .dk-sheet { position: relative; display: flex; flex-direction: column; height: 100%; overflow: hidden; padding: 1.15rem 1.35rem 1.35rem 1.65rem; background: #fff;
    clip-path: polygon(0 0, calc(100% - 26px) 0, 100% 26px, 100% 100%, 0 100%); transition: clip-path .45s cubic-bezier(.2,.8,.2,1); }
  .dk:hover .dk-sheet, .dk:focus-within .dk-sheet { clip-path: polygon(0 0, calc(100% - 46px) 0, 100% 46px, 100% 100%, 0 100%); }
  .dk-sheet::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--ac); }
  .dk-sheet::after { content: ''; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .3s ease;
    background: radial-gradient(230px circle at var(--mx, 50%) var(--my, 50%), color-mix(in srgb, var(--ac) 15%, transparent), transparent 70%); }
  .dk:hover .dk-sheet::after { opacity: 1; }
  .dk-fold { position: absolute; top: 0; right: 0; z-index: 1; width: 26px; height: 26px; pointer-events: none; transition: width .45s cubic-bezier(.2,.8,.2,1), height .45s cubic-bezier(.2,.8,.2,1);
    background: linear-gradient(to top right, #c9d5e8 50%, transparent 50%); }
  .dk:hover .dk-fold, .dk:focus-within .dk-fold { width: 46px; height: 46px; }

  .dk-top { display: flex; align-items: center; gap: .6rem; padding-right: 2.2rem; }
  .dk-no { font-size: .7rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: rgba(15,60,130,.45); }
  .dk-fmt { padding: .05rem .45rem; border-radius: .3rem; background: #0b61c1; color: #fff; font-weight: 700; font-size: .68rem; }

  /* ikon dalam kurung siku: kurung merapat saat disorot */
  .dk-ico { position: relative; display: grid; place-items: center; width: 4.6rem; height: 3.6rem; margin-top: 1.1rem; font-size: 1.6rem; color: #0f3c82; }
  .dk-ico::before, .dk-ico::after { content: ''; position: absolute; top: 0; bottom: 0; width: .8rem; border: 4px solid var(--ac); transition: transform .5s cubic-bezier(.34,1.5,.5,1); }
  .dk-ico::before { left: 0; border-right: 0; border-radius: .35rem 0 0 .35rem; }
  .dk-ico::after { right: 0; border-left: 0; border-radius: 0 .35rem .35rem 0; }
  .dk:hover .dk-ico::before, .dk:focus-within .dk-ico::before { transform: translateX(.45rem); }
  .dk:hover .dk-ico::after, .dk:focus-within .dk-ico::after { transform: translateX(-.45rem); }
  .dk-ico i { transition: transform .5s cubic-bezier(.34,1.56,.64,1), color .3s ease; }
  .dk:hover .dk-ico i, .dk:focus-within .dk-ico i { transform: scale(1.15) rotate(-6deg); color: var(--ac); }

  .dk-h { margin: 1rem 0 0; font-weight: 700; font-size: 1.05rem; line-height: 1.3; color: #17233c; }
  .dk-p { margin: .4rem 0 0; flex: 1; font-size: .875rem; line-height: 1.65; color: rgba(23,35,60,.62); }

  /* contoh isian: [KURUNG] berganti jadi data saat disorot */
  .dk-prev { display: grid; gap: .45rem; margin-top: 1rem; padding-top: .9rem; border-top: 1px dashed rgba(15,60,130,.24); }
  .dk-ln { height: 5px; border-radius: 3px; background: #dbe3f0; } .dk-ln.s { width: 62%; }
  .dk-tk { display: inline-grid; justify-self: start; margin-top: .1rem; font-weight: 700; font-size: .74rem; }
  .dk-tk > span { grid-area: 1 / 1; padding: .15rem .45rem; border-radius: .25rem; white-space: nowrap; transition: opacity .35s ease, transform .35s cubic-bezier(.2,.8,.2,1); }
  .dk-tk .a { background: rgba(224,146,95,.38); color: #0f3c82; }
  .dk-tk .b { background: rgba(11,97,193,.12); color: #0b61c1; opacity: 0; transform: translateY(7px); }
  .dk:hover .dk-tk .a, .dk:focus-within .dk-tk .a { opacity: 0; transform: translateY(-7px); }
  .dk:hover .dk-tk .b, .dk:focus-within .dk-tk .b { opacity: 1; transform: none; }
  @media (hover: none) {                                   /* layar sentuh: berganti sendiri */
    .dk-tk .a { animation: dkA 6s infinite; } .dk-tk .b { animation: dkB 6s infinite; transform: none; }
    @keyframes dkA { 0%, 40% { opacity: 1; } 50%, 90% { opacity: 0; } 100% { opacity: 1; } }
    @keyframes dkB { 0%, 40% { opacity: 0; } 50%, 90% { opacity: 1; } 100% { opacity: 0; } }
  }

  /* tombol unduh: terisi dari bawah, panah jatuh ke nampan */
  .dk-dl { position: relative; z-index: 2; isolation: isolate; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-top: 1.1rem;
    padding: .6rem .7rem .6rem 1.1rem; border: 2px solid #0f3c82; border-radius: 999px; color: #0f3c82; font-weight: 700; font-size: .875rem; transition: color .35s ease; }
  .dk-dl::before { content: ''; position: absolute; inset: 0; z-index: -1; background: #0f3c82; transform: translateY(101%); transition: transform .45s cubic-bezier(.2,.8,.2,1); }
  .dk:hover .dk-dl, .dk-dl:focus-visible { color: #fff; }
  .dk:hover .dk-dl::before, .dk-dl:focus-visible::before { transform: none; }
  .dk-dl:focus-visible { outline: 3px solid #0b61c1; outline-offset: 3px; }
  .dk-dl .ik { position: relative; display: grid; place-items: center; width: 1.8rem; height: 1.8rem; overflow: hidden; border-radius: 50%; background: #e0925f; color: #fff; font-size: .75rem; }
  .dk-dl .ik .ok, .dk-dl .t2 { display: none; }
  .dk-dl:hover .ik .dn { animation: dkTurun .85s ease-in infinite; }
  @keyframes dkTurun { 0% { transform: translateY(-120%); } 60%, 100% { transform: translateY(0); } }
  .dk-dl.is-load .t1, .dk-dl.is-load .ik .dn { display: none; } .dk-dl.is-load .t2, .dk-dl.is-load .ik .ok { display: inline; }

  .dk-kosong { grid-column: 1 / -1; padding: 2.5rem 1rem; text-align: center; border: 2px dashed rgba(15,60,130,.25); border-radius: 1rem; color: rgba(23,35,60,.6); }

  /* kartu "jatuh" berurutan saat daftar terlihat */
  @media (scripting: enabled) { .dk-grid:not(.in) .dk { opacity: 0; transform: translateY(28px); } }
  .dk-grid.in .dk { animation: dkMasuk .75s cubic-bezier(.2,.8,.2,1) backwards; animation-delay: var(--d, 0s); }
  @keyframes dkMasuk { from { opacity: 0; transform: translateY(28px); } }

  @media (prefers-reduced-motion: reduce) {
    .dk, .dk *, .dk *::before, .dk *::after { transition: none !important; animation: none !important; }
    .dk-grid:not(.in) .dk { opacity: 1; transform: none; }
  }
</style>
@endonce

@php $warnaDk = ['#e0925f', '#0b61c1', '#0f3c82']; @endphp
<div class="dk-grid {{ !empty($ofset) ? 'dk-ofset' : '' }}" data-dk-grid>
    @forelse ($templates as $template)
        <article class="dk" style="--ac: {{ $warnaDk[$loop->index % 3] }}; --d: {{ ($loop->index % 3) * 0.12 }}s">
            <div class="dk-sheet">
                <span class="dk-fold" aria-hidden="true"></span>

                <div class="dk-top">
                    <span class="dk-no">No. {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="dk-fmt">DOCX</span>
                </div>

                <div class="dk-ico" aria-hidden="true"><i class="{{ $template->ikon() }}"></i></div>

                <h2 class="dk-h font-heading">{{ $template->label() }}</h2>
                <p class="dk-p">{{ $template->deskripsi() }}</p>

                <div class="dk-prev" aria-hidden="true">
                    <span class="dk-ln"></span><span class="dk-ln s"></span>
                    <span class="dk-tk"><span class="a">[NAMA_PERUSAHAAN]</span><span class="b">PT Maju Bersama</span></span>
                </div>

                <a href="{{ route('template.unduh', $template) }}" class="dk-dl" aria-label="Unduh {{ $template->label() }} (DOCX)">
                    <span class="t1">Unduh template</span><span class="t2">Mengunduh…</span>
                    <span class="ik"><i class="fa-solid fa-download dn"></i><i class="fa-solid fa-check ok"></i></span>
                </a>
            </div>
        </article>
    @empty
        <p class="dk-kosong">Belum ada template yang tersedia.</p>
    @endforelse
</div>

@once
<script>
  (() => {
    const init = () => document.querySelectorAll('[data-dk-grid]:not([data-dk-init])').forEach(g => {
      g.dataset.dkInit = '1';
      if ('IntersectionObserver' in window) {
        new IntersectionObserver((es, o) => { if (es[0].isIntersecting) { g.classList.add('in'); o.disconnect(); } }, { threshold: .1 }).observe(g);
      } else g.classList.add('in');
    });
    // cahaya mengikuti kursor di lembar yang disorot
    document.addEventListener('pointermove', e => {
      const s = e.target.closest && e.target.closest('.dk-sheet'); if (!s) return;
      const r = s.getBoundingClientRect();
      s.style.setProperty('--mx', (e.clientX - r.left) + 'px'); s.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });
    // umpan balik saat unduh (tautan tetap berjalan normal)
    document.addEventListener('click', e => {
      const a = e.target.closest && e.target.closest('.dk-dl'); if (!a) return;
      a.classList.add('is-load'); setTimeout(() => a.classList.remove('is-load'), 2400);
    });
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
  })();
</script>
@endonce