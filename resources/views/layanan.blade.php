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
    ],
    [
      'id' => 'layanan-pkl',
      'ikon' => 'fa-solid fa-user-graduate',
      'judul' => 'Prakerin & Magang',
      'deskripsi' => 'Penempatan siswa di mitra industri dengan pendampingan guru pembimbing dan pemantauan kegiatan secara berkala.',
      'warna' => 'bg-emerald-100 text-emerald-600',
      'tautan' => route('kontak'),
      'aksi' => 'Tawarkan tempat PKL',
    ],
    [
      'id' => 'layanan-rekrutmen',
      'ikon' => 'fa-solid fa-briefcase',
      'judul' => 'Rekrutmen Lulusan',
      'deskripsi' => 'Fasilitasi job fair, seleksi, dan pertemuan antara mitra dengan lulusan yang sesuai dengan kebutuhan industri.',
      'warna' => 'bg-indigo-100 text-indigo-600',
      'tautan' => route('kontak'),
      'aksi' => 'Rekrut lulusan',
    ],
    [
      'id' => 'layanan-kelas-industri',
      'ikon' => 'fa-solid fa-chalkboard-user',
      'judul' => 'Kelas Industri',
      'deskripsi' => 'Penyusunan kurikulum dan praktik bersama mitra agar kompetensi siswa selaras dengan standar dunia kerja.',
      'warna' => 'bg-amber-100 text-amber-600',
      'tautan' => route('kontak'),
      'aksi' => 'Bangun kelas industri',
    ],
    [
      'id' => 'layanan-kunjungan',
      'ikon' => 'fa-solid fa-bus',
      'judul' => 'Kunjungan Industri & Guru Tamu',
      'deskripsi' => 'Kegiatan observasi lapangan dan sesi berbagi praktisi untuk memperluas wawasan siswa tentang dunia industri.',
      'warna' => 'bg-violet-100 text-violet-600',
      'tautan' => route('kontak'),
      'aksi' => 'Jadwalkan kunjungan',
    ],
    [
      'id' => 'layanan-dokumen',
      'ikon' => 'fa-regular fa-file-lines',
      'judul' => 'Dokumen & Template',
      'deskripsi' => 'Akses template pengajuan kerja sama, surat perjanjian, dan berkas pendukung lain yang siap diunduh.',
      'warna' => 'bg-sky-100 text-sky-600',
      'tautan' => route('template.index'),
      'aksi' => 'Unduh template',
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

<section id="jenis" class="max-w-7xl mx-auto px-6 py-20">
  <div class="max-w-2xl mb-12 wow animate__animated animate__fadeIn">
    <p class="font-heading font-semibold text-sm uppercase tracking-wider text-primary">Apa yang kami tawarkan</p>
    <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark mt-3">Jenis Layanan Kerja Sama</h2>
    <p class="text-ink/60 mt-4 leading-relaxed">
      Pilih bentuk kerja sama yang paling sesuai dengan tujuan mitra. Tim kami siap membantu prosesnya dari awal hingga pelaksanaan.
    </p>
  </div>

  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @foreach ($layanan as $i => $item)
      <article id="{{ $item['id'] }}"
               class="lift wow animate__animated animate__fadeInUp flex h-full flex-col rounded-2xl border border-black/5 bg-white p-7"
               data-wow-delay="{{ 0.08 * ($i + 1) }}s">
        <div class="w-12 h-12 rounded-xl {{ $item['warna'] }} flex items-center justify-center text-xl">
          <i class="{{ $item['ikon'] }} icon-pop"></i>
        </div>
        <h3 class="font-heading font-semibold text-lg text-ink mt-5">{{ $item['judul'] }}</h3>
        <p class="text-sm text-ink/65 leading-relaxed mt-3">{{ $item['deskripsi'] }}</p>
        <a href="{{ $item['tautan'] }}" class="mt-auto pt-6 inline-flex items-center gap-2 font-heading font-semibold text-sm text-primary">
          {{ $item['aksi'] }} <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </article>
    @endforeach
  </div>
</section>

<section id="contoh" class="py-20 border-y border-black/5">
  <div class="max-w-7xl mx-auto px-6">
    <div class="max-w-2xl mb-12 wow animate__animated animate__fadeIn">
      <p class="font-heading font-semibold text-sm uppercase tracking-wider text-primary">Contoh penerapan</p>
      <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark mt-3">Contoh Kebutuhan Mitra</h2>
      <p class="text-ink/60 mt-4 leading-relaxed">
        Beberapa skenario yang sering kami tangani. Pilih yang paling mendekati kebutuhan Anda, lalu ikuti langkah awalnya.
      </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
      @foreach ($contoh as $i => $item)
        <article class="wow animate__animated animate__fadeInUp rounded-2xl border border-black/5 bg-white p-7"
                 data-wow-delay="{{ 0.1 * ($i + 1) }}s">
          <p class="font-heading font-semibold text-xs uppercase tracking-wider text-primary">Kebutuhan mitra</p>
          <h3 class="font-heading font-semibold text-lg text-ink mt-2">{{ $item['kebutuhan'] }}</h3>
          <div class="mt-5 flex flex-wrap items-center gap-2">
            <span class="text-xs text-ink/50">Layanan:</span>
            <a href="{{ $item['tautan'] }}" class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-3 py-1 text-xs font-heading font-semibold text-primary hover:bg-primary/20">
              {{ $item['layanan'] }} <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
          </div>
          <p class="text-sm text-ink/60 leading-relaxed mt-4">{{ $item['langkah'] }}</p>
        </article>
      @endforeach
    </div>

    <p class="text-sm text-ink/60 mt-8 wow animate__animated animate__fadeIn">
      Belum menemukan kebutuhan Anda?
      <a href="{{ route('kontak') }}" class="font-heading font-semibold text-primary hover:underline">Hubungi tim kerja sama</a>.
    </p>
  </div>
</section>

<section id="alur" class="bg-white py-20 border-y border-black/5">
  <div class="max-w-7xl mx-auto px-6">
    <div class="max-w-2xl mb-12 wow animate__animated animate__fadeIn">
      <p class="font-heading font-semibold text-sm uppercase tracking-wider text-primary">Bagaimana prosesnya</p>
      <h2 class="font-heading font-bold text-3xl md:text-4xl text-primary-dark mt-3">Alur Pengajuan Kerja Sama</h2>
      <p class="text-ink/60 mt-4 leading-relaxed">
        Proses pengajuan sengaja dibuat sederhana agar mitra dapat segera memulai program bersama kami.
      </p>
    </div>

    <ol class="grid gap-6 md:grid-cols-4">
      @foreach ($alur as $i => $langkah)
        <li class="wow animate__animated animate__fadeInUp rounded-2xl border border-black/5 bg-paper p-6"
            data-wow-delay="{{ 0.1 * ($i + 1) }}s">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary text-white font-heading font-bold">
            {{ $i + 1 }}
          </span>
          <h3 class="font-heading font-semibold text-base text-ink mt-5">{{ $langkah['judul'] }}</h3>
          <p class="text-sm text-ink/60 leading-relaxed mt-2">{{ $langkah['deskripsi'] }}</p>
        </li>
      @endforeach
    </ol>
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
