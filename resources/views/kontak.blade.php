@extends('layouts.master')

@section('title', 'Kontak | SMK Kosgoro')

@php
  // Ubah data di bawah ini sesuai data resmi sekolah/BKK.
  $kontak = [
    'alamat'   => "Jl. Raya Pajajaran No.217 A, RT.02/RW.11\nBantarjati, Kec. Bogor Utara\nKota Bogor, Jawa Barat 16153",
    'telepon'  => '[0xx-xxxx-xxxx]',
    'whatsapp' => '[62812xxxxxxxx]',      // format internasional tanpa + dan spasi
    'email'    => 'bkk@[domain-sekolah].sch.id',
    'jam'      => 'Senin–Jumat, 07.30–15.00 WIB',
  ];

  // Peta: dicari lewat nama sekolah + alamat lengkap
  $qPeta     = "SMK Kosgoro 78, Jl. Raya Pajajaran No.217 A, RT.02/RW.11, Bantarjati, Kec. Bogor Utara, Kota Bogor, Jawa Barat 16153";
  $embedPeta = 'https://www.google.com/maps?q=' . rawurlencode($qPeta) . '&z=16&hl=id&output=embed';
  $urlPeta   = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($qPeta);
  $urlArah   = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($qPeta);
  $keperluan = ['Kerja sama / MoU', 'Rekrutmen siswa dan lulusan', 'Praktik kerja industri (PKL)', 'Informasi lainnya'];

  $tanggal  = now()->locale('id')->translatedFormat('j F Y');
  $tglCap   = now()->locale('id')->translatedFormat('d M');
  $tahunCap = now()->format('Y');

  // Garis isian ala surat: hanya garis bawah, tulisan tangan
  $garis = 'w-full bg-transparent border-0 border-b px-1 pt-1 pb-0.5 font-hand text-[1.5rem] leading-9 text-[#1b2a4a] outline-none transition placeholder:text-ink/25 focus:border-primary focus:bg-primary/5';
@endphp

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
<style>
  .font-hand  { font-family: 'Caveat', 'Segoe Print', cursive; }
  .font-mesin { font-family: 'Courier Prime', 'Courier New', monospace; }

  /* Cap pos: satu-satunya momen animasi di halaman ini */
  @keyframes capPos {
    from { opacity: 0; transform: rotate(-32deg) scale(1.7); }
    to   { opacity: 1; transform: rotate(-12deg) scale(1); }
  }
  .cap-pos { transform: rotate(-12deg); animation: capPos .6s cubic-bezier(.2,.9,.3,1.15) .5s both; }
  @media (prefers-reduced-motion: reduce) { .cap-pos { animation: none; } }

  /* Kertas bergaris untuk isi surat */
  .kertas-garis {
    line-height: 2rem;
    background-image: repeating-linear-gradient(to bottom, transparent 0, transparent calc(2rem - 1px), rgba(11,87,194,.28) calc(2rem - 1px), rgba(11,87,194,.28) 2rem);
    background-attachment: local;
  }
</style>
@endpush

@section('content')

{{-- ============ HEADER HALAMAN ============ --}}
<section class="hero relative overflow-hidden text-white pt-16 pb-28">
  <i class="fa-solid fa-gear hero-gear text-[220px] -right-10 top-8 hidden md:block"></i>
  <i class="fa-solid fa-gear hero-gear text-[110px] right-64 bottom-10 hidden md:block"></i>

  <div class="max-w-7xl mx-auto px-6 relative">
    <p class="wow animate__fadeIn text-white/70 text-sm mb-3">
      <a href="{{ route('beranda') }}" class="hover:underline">Beranda</a> / Kontak
    </p>
    <h1 class="wow animate__fadeInLeft font-heading font-bold text-3xl md:text-5xl leading-tight max-w-3xl"
        data-wow-delay=".15s" data-wow-duration=".9s">
      Ada rencana kerja sama? Mulai dari sini.
    </h1>
    <p class="wow animate__fadeInUp mt-5 text-white/80 max-w-xl" data-wow-delay=".45s">
      Tim BKK menerima pertanyaan dari industri mitra, orang tua, dan alumni. Tulis surat singkat di bawah, kami balas lewat email.
    </p>
  </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 -mt-16 pb-24 relative z-10">

  {{-- ============ AMPLOP POS UDARA ============ --}}
  <div class="relative z-10 rounded-lg p-2.5 sm:p-3 shadow-xl"
       style="background:repeating-linear-gradient(-45deg,#D7263D 0 16px,#fff 16px 32px,#0B57C2 32px 48px,#fff 48px 64px);">
    <div class="relative overflow-hidden rounded bg-[#F5F0E4] px-5 py-7 sm:px-10 sm:py-10">

      {{-- Lipatan amplop --}}
      <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 100 L50 58 L100 100" fill="none" stroke="rgba(14,26,51,.08)" stroke-width="1" vector-effect="non-scaling-stroke"/>
        <path d="M0 0 L50 46 L100 0" fill="none" stroke="rgba(14,26,51,.06)" stroke-width="1" vector-effect="non-scaling-stroke"/>
      </svg>

      {{-- Perangko --}}
      <div class="absolute top-5 right-5 sm:top-8 sm:right-10 w-24 h-[7.5rem] sm:w-32 sm:h-40 drop-shadow-md" aria-hidden="true">
        <svg viewBox="0 0 120 150" class="absolute inset-0 w-full h-full">
          <rect width="120" height="150" fill="#fff"/>
          <rect x="12" y="12" width="96" height="126" fill="#0B57C2"/>
          <rect x="18" y="18" width="84" height="114" fill="none" stroke="#fff" stroke-opacity=".45" stroke-width="1"/>
          <rect width="120" height="150" fill="none" stroke="#F5F0E4" stroke-width="9" stroke-dasharray="0 12" stroke-linecap="round"/>
        </svg>
        <div class="relative h-full flex flex-col items-center justify-center text-white">
          <i class="fa-solid fa-handshake text-2xl sm:text-4xl text-accent"></i>
          <p class="mt-2 font-heading font-bold text-lg sm:text-2xl leading-none">BKK</p>
          <p class="mt-1 font-mesin text-[10px] sm:text-xs text-white/80">{{ $tahunCap }}</p>
        </div>
      </div>

      {{-- Cap pos --}}
      <div class="cap-pos absolute top-12 right-16 sm:top-[4.5rem] sm:right-28 w-32 sm:w-44 pointer-events-none" style="mix-blend-mode:multiply" aria-hidden="true">
        <svg viewBox="0 0 220 120" class="w-full h-auto" fill="none" stroke="#1b2a4a" stroke-opacity=".72">
          <defs><path id="jalurCap" d="M17 60 a43 43 0 1 1 86 0 a43 43 0 1 1 -86 0"/></defs>
          <circle cx="60" cy="60" r="52" stroke-width="3"/>
          <circle cx="60" cy="60" r="34" stroke-width="1.5"/>
          <text fill="#1b2a4a" fill-opacity=".72" stroke="none" font-family="'Courier Prime', monospace" font-weight="700" font-size="10.5">
            <textPath href="#jalurCap" textLength="262" lengthAdjust="spacing">BKK SMK KOSGORO '78 · KERJA SAMA · </textPath>
          </text>
          <text x="60" y="58" text-anchor="middle" fill="#1b2a4a" fill-opacity=".72" stroke="none" font-family="'Courier Prime', monospace" font-weight="700" font-size="13">{{ $tglCap }}</text>
          <text x="60" y="74" text-anchor="middle" fill="#1b2a4a" fill-opacity=".72" stroke="none" font-family="'Courier Prime', monospace" font-weight="700" font-size="13">{{ $tahunCap }}</text>
          <g stroke-width="3" stroke-linecap="round">
            <path d="M114 36 q10 -8 20 0 t20 0 t20 0 t20 0"/>
            <path d="M114 53 q10 -8 20 0 t20 0 t20 0 t20 0"/>
            <path d="M114 70 q10 -8 20 0 t20 0 t20 0 t20 0"/>
            <path d="M114 87 q10 -8 20 0 t20 0 t20 0 t20 0"/>
          </g>
        </svg>
      </div>

      <div class="relative pr-28 sm:pr-44">
        <span class="inline-block -rotate-2 border-2 border-[#D7263D] px-3 py-1 font-heading font-bold text-xs text-[#D7263D]">Via udara</span>

        {{-- Alamat tujuan --}}
        <div class="mt-8 sm:mt-14 sm:pl-10">
          <p class="font-hand text-2xl text-ink/55">Kepada Yth.</p>
          <address class="not-italic font-hand text-[1.9rem] sm:text-[2.4rem] leading-tight text-[#1b2a4a]">
            Tim Hubungan Industri &amp; BKK<br>SMK Kosgoro '78
          </address>
          <p class="mt-2 font-hand text-2xl sm:text-[1.7rem] leading-snug whitespace-pre-line text-[#1b2a4a]/85">{{ $kontak['alamat'] }}</p>
        </div>
      </div>

      {{-- Label kontak cepat, seperti stiker diketik mesin tik --}}
      <div class="relative mt-9 max-w-xl bg-white/90 border border-dashed border-ink/30 px-5 py-4 shadow-sm" style="transform:rotate(-.8deg)">
        <dl class="font-mesin text-sm text-ink/85 grid sm:grid-cols-2 gap-x-8 gap-y-3">
          <div>
            <dt class="text-ink/50">Telepon</dt>
            <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $kontak['telepon']) }}" class="font-bold hover:text-primary hover:underline underline-offset-4">{{ $kontak['telepon'] }}</a></dd>
          </div>
          <div>
            <dt class="text-ink/50">WhatsApp</dt>
            <dd><a href="https://wa.me/{{ preg_replace('/\D/', '', $kontak['whatsapp']) }}" target="_blank" rel="noopener" class="font-bold hover:text-primary hover:underline underline-offset-4">Chat dengan BKK</a></dd>
          </div>
          <div class="min-w-0">
            <dt class="text-ink/50">Email</dt>
            <dd class="break-words"><a href="mailto:{{ $kontak['email'] }}" class="font-bold hover:text-primary hover:underline underline-offset-4">{{ $kontak['email'] }}</a></dd>
          </div>
          <div>
            <dt class="text-ink/50">Jam layanan</dt>
            <dd class="font-bold">{{ $kontak['jam'] }}</dd>
          </div>
        </dl>
        <a href="#peta" class="mt-3 inline-block font-mesin text-sm font-bold text-primary hover:underline underline-offset-4">Lihat peta lokasi</a>
      </div>
    </div>
  </div>

  {{-- ============ SURAT (FORMULIR) ============ --}}
  <div class="relative z-20 mx-auto -mt-8 sm:-mt-10 w-[95%] sm:w-[88%] bg-[#FFFEFB] shadow-2xl px-6 py-10 sm:px-14 sm:py-14"
       style="transform:rotate(-.35deg)">

    {{-- Bekas lipatan surat --}}
    <div class="absolute inset-x-0 top-1/3 h-8 -translate-y-1/2 pointer-events-none" style="background:linear-gradient(to bottom,transparent,rgba(14,26,51,.035),transparent)" aria-hidden="true"></div>
    <div class="absolute inset-x-0 top-2/3 h-8 -translate-y-1/2 pointer-events-none" style="background:linear-gradient(to bottom,transparent,rgba(14,26,51,.035),transparent)" aria-hidden="true"></div>

    <div class="relative">
      @if (session('sukses'))
        <div class="mb-9 flex flex-wrap items-center gap-x-5 gap-y-3" role="status">
          <span class="shrink-0 border-4 border-double border-[#D7263D] rounded-md px-4 py-1.5 font-heading font-bold text-xl text-[#D7263D] opacity-90" style="transform:rotate(-6deg)">Terkirim</span>
          <p class="font-mesin text-sm text-ink/80 max-w-md">{{ session('sukses') }}</p>
        </div>
      @endif

      <p class="font-mesin text-sm text-ink/55 sm:text-right">{{ $tanggal }}</p>

      <p class="mt-5 font-mesin text-[15px] text-ink/85">Kepada Yth. Tim BKK SMK Kosgoro '78,</p>
      <p class="mt-1 font-mesin text-[15px] text-ink/85">Dengan hormat, izinkan saya menyampaikan hal berikut.</p>

      <form method="POST" action="{{ route('kontak.kirim') }}" id="formKontak" class="mt-9 grid gap-x-10 gap-y-6 sm:grid-cols-2">
        @csrf

        <div>
          <label for="nama" class="font-mesin text-xs text-ink/60">Nama</label>
          <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autocomplete="name" placeholder="Nama lengkap"
                 class="{{ $garis }} {{ $errors->has('nama') ? 'border-red-500' : 'border-ink/30' }}"
                 @error('nama') aria-invalid="true" @enderror>
          @error('nama')<p class="mt-1 font-mesin text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="instansi" class="font-mesin text-xs text-ink/60">Perusahaan / instansi (opsional)</label>
          <input id="instansi" name="instansi" type="text" value="{{ old('instansi') }}" autocomplete="organization"
                 class="{{ $garis }} {{ $errors->has('instansi') ? 'border-red-500' : 'border-ink/30' }}"
                 @error('instansi') aria-invalid="true" @enderror>
          @error('instansi')<p class="mt-1 font-mesin text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="email" class="font-mesin text-xs text-ink/60">Email untuk balasan</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@perusahaan.com"
                 class="{{ $garis }} {{ $errors->has('email') ? 'border-red-500' : 'border-ink/30' }}"
                 @error('email') aria-invalid="true" @enderror>
          @error('email')<p class="mt-1 font-mesin text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="telepon" class="font-mesin text-xs text-ink/60">Telepon / WhatsApp (opsional)</label>
          <input id="telepon" name="telepon" type="tel" value="{{ old('telepon') }}" autocomplete="tel"
                 class="{{ $garis }} {{ $errors->has('telepon') ? 'border-red-500' : 'border-ink/30' }}"
                 @error('telepon') aria-invalid="true" @enderror>
          @error('telepon')<p class="mt-1 font-mesin text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="sm:col-span-2">
          <label for="keperluan" class="font-mesin text-xs text-ink/60">Perihal</label>
          <select id="keperluan" name="keperluan" required
                  class="{{ $garis }} {{ $errors->has('keperluan') ? 'border-red-500' : 'border-ink/30' }}"
                  @error('keperluan') aria-invalid="true" @enderror>
            <option value="" disabled @selected(! old('keperluan'))>Pilih salah satu</option>
            @foreach ($keperluan as $opsi)
              <option value="{{ $opsi }}" @selected(old('keperluan') === $opsi)>{{ $opsi }}</option>
            @endforeach
          </select>
          @error('keperluan')<p class="mt-1 font-mesin text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="sm:col-span-2">
          <label for="pesan" class="font-mesin text-xs text-ink/60">Isi surat</label>
          <textarea id="pesan" name="pesan" rows="6" required
                    placeholder="Tulis kebutuhan Anda, misalnya bidang usaha dan jurusan yang dicari."
                    class="kertas-garis mt-1 w-full bg-transparent border-0 px-1 font-hand text-[1.5rem] text-[#1b2a4a] outline-none resize-y placeholder:text-ink/25 focus:bg-primary/5"
                    @error('pesan') aria-invalid="true" @enderror>{{ old('pesan') }}</textarea>
          @error('pesan')<p class="mt-1 font-mesin text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        {{-- Jebakan bot: manusia tidak akan mengisinya --}}
        <div class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
          <label for="website">Kosongkan kolom ini</label>
          <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>

        {{-- Penutup surat --}}
        <div class="sm:col-span-2 mt-2 flex flex-wrap items-end justify-between gap-x-8 gap-y-6">
          <div>
            <p class="font-mesin text-[15px] text-ink/85">Hormat saya,</p>
            <p id="tandaTangan" class="mt-1 min-h-[3.25rem] min-w-[12rem] border-b border-ink/30 font-hand text-[2.6rem] leading-[3.25rem] text-primary" style="transform:rotate(-3deg);transform-origin:left bottom" aria-hidden="true"></p>
          </div>

          <div class="sm:text-right">
            <button type="submit" id="kirimKontak"
                    class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark disabled:opacity-70 disabled:cursor-wait text-white text-sm font-heading font-semibold px-7 py-3 rounded-full transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              Kirim surat <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
            <p class="mt-2 font-mesin text-xs text-ink/50">Surat diteruskan ke BKK lewat email.</p>
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- ============ PETA LIPAT ============ --}}
  <div id="peta" class="mt-20 scroll-mt-24">
    <h2 class="font-heading font-bold text-2xl md:text-3xl text-ink">Datang langsung ke sekolah</h2>
    <p class="mt-2 max-w-xl text-ink/70">SMK Kosgoro '78 berada di Jalan Raya Pajajaran, Bogor Utara. Gunakan peta ini untuk mencari rute.</p>

    <div class="mt-8 grid items-stretch gap-6 lg:grid-cols-[1fr,19rem]">

      {{-- Lembar peta --}}
      <figure class="m-0 bg-[#F5F0E4] p-2.5 sm:p-3.5 shadow-xl border border-ink/10">
        <div class="relative h-[22rem] sm:h-[29rem] overflow-hidden border-2 border-[#1b2a4a]/70 bg-[#E4E9DA]">
          <iframe src="{{ $embedPeta }}" title="Peta lokasi SMK Kosgoro '78"
                  class="absolute inset-0 h-full w-full border-0" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>

          {{-- Bekas lipatan peta (tidak menghalangi klik) --}}
          <div class="absolute inset-0 pointer-events-none" aria-hidden="true"
               style="background:linear-gradient(90deg,transparent calc(33.33% - 14px),rgba(14,26,51,.08) 33.33%,transparent calc(33.33% + 14px),transparent calc(66.66% - 14px),rgba(14,26,51,.08) 66.66%,transparent calc(66.66% + 14px));"></div>

          {{-- Mata angin --}}
          <svg class="absolute top-3 right-3 w-14 sm:w-16 pointer-events-none drop-shadow" viewBox="0 0 64 64" aria-hidden="true">
            <circle cx="32" cy="32" r="29" fill="#F5F0E4" fill-opacity=".92" stroke="#1b2a4a" stroke-opacity=".7" stroke-width="1.5"/>
            <path d="M32 16 L37.5 32 L32 29 L26.5 32 Z" fill="#D7263D"/>
            <path d="M32 48 L26.5 32 L32 35 L37.5 32 Z" fill="#1b2a4a" fill-opacity=".55"/>
            <text x="32" y="12.5" text-anchor="middle" font-family="'Courier Prime', monospace" font-weight="700" font-size="9" fill="#D7263D">U</text>
          </svg>
        </div>
        <figcaption class="mt-2.5 flex flex-wrap justify-between gap-x-4 font-mesin text-xs text-ink/60">
          <span>Peta lokasi SMK Kosgoro '78</span>
          <span>Bogor Utara, Kota Bogor</span>
        </figcaption>
      </figure>

      {{-- Keterangan peta --}}
      <aside class="bg-[#F5F0E4] p-2.5 sm:p-3.5 shadow-xl border border-ink/10" aria-labelledby="judulKeterangan">
        <div class="flex h-full flex-col border-2 border-[#1b2a4a]/70 p-5">
          <h3 id="judulKeterangan" class="font-heading font-bold text-lg">Keterangan</h3>

          <ul class="mt-5 space-y-5 text-sm">
            <li class="flex gap-3">
              <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#D7263D] text-xs text-white"><i class="fa-solid fa-school"></i></span>
              <div>
                <p class="font-semibold">SMK Kosgoro '78</p>
                <p class="mt-0.5 whitespace-pre-line text-ink/70">{{ $kontak['alamat'] }}</p>
              </div>
            </li>
            <li class="flex gap-3">
              <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary text-xs text-white"><i class="fa-solid fa-road"></i></span>
              <div>
                <p class="font-semibold">Jalan utama</p>
                <p class="mt-0.5 text-ink/70">Jl. Raya Pajajaran</p>
              </div>
            </li>
            <li class="flex gap-3">
              <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ink/70 text-xs text-white"><i class="fa-solid fa-clock"></i></span>
              <div>
                <p class="font-semibold">Jam layanan</p>
                <p class="mt-0.5 text-ink/70">{{ $kontak['jam'] }}</p>
              </div>
            </li>
          </ul>

          <div class="mt-auto grid gap-2.5 pt-7">
            <a href="{{ $urlArah }}" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-heading font-semibold text-white transition hover:bg-primary-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              <i class="fa-solid fa-route text-xs"></i> Petunjuk arah
            </a>
            <a href="{{ $urlPeta }}" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 rounded-full border border-primary px-5 py-2.5 text-sm font-heading font-semibold text-primary transition hover:bg-primary/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              <i class="fa-solid fa-map-location-dot text-xs"></i> Buka di Google Maps
            </a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  (() => {
    const form = document.getElementById('formKontak');
    const btn  = document.getElementById('kirimKontak');
    const nama = document.getElementById('nama');
    const ttd  = document.getElementById('tandaTangan');

    // Tanda tangan ikut terisi dari kolom nama
    const salin = () => { ttd.textContent = nama.value.trim(); };
    nama.addEventListener('input', salin);
    salin();

    // Cegah klik ganda saat surat dikirim
    form.addEventListener('submit', () => {
      if (form.checkValidity()) btn.disabled = true;
    });
  })();
</script>
@endpush