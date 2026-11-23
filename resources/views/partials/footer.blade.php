<!-- ============ FOOTER / KONTAK ============ -->
<footer id="kontak" class="bg-primary-dark text-white/80">

  <div class="max-w-7xl mx-auto px-6 pt-16 pb-10 grid md:grid-cols-2 lg:grid-cols-5 gap-10">
    <div class="lg:col-span-2">
      <a href="#beranda" class="inline-flex items-center gap-3 mb-5">
        <img src="{{ asset('images/logo-doang.png') }}" alt="Logo SMK Kosgoro" class="h-14 w-auto object-contain shrink-0">
        <span class="leading-tight">
          <span class="block font-heading font-extrabold text-3xl tracking-wide">
            <span class="text-white">SMK</span> <span class="text-[#FDB827]">KOSGORO</span>
          </span>
          <span class="block font-heading font-semibold text-xs tracking-wide text-white/60">Sekolah Berwawasan Kebangsaan</span>
        </span>
      </a>
      <p class="text-sm leading-relaxed max-w-sm">Direktorat Kerja Sama, Hubungan Industri &amp; Alumni SMK Kosgoro — menjembatani lulusan vokasi dengan dunia usaha dan industri.</p>
      <div class="flex items-center gap-3 mt-6">
        <a href="#" aria-label="Instagram" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="YouTube" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent flex items-center justify-center transition"><i class="fa-brands fa-youtube"></i></a>
        <a href="#" aria-label="WhatsApp" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent flex items-center justify-center transition"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="#" aria-label="Facebook" class="w-10 h-10 rounded-full bg-white/10 hover:bg-accent flex items-center justify-center transition"><i class="fa-brands fa-facebook-f"></i></a>
      </div>
    </div>

    <div>
      <p class="font-heading font-semibold text-white mb-4">Tautan</p>
      <ul class="space-y-2.5 text-sm">
        <li><a href="#" class="hover:text-white hover:pl-1 inline-block transition-all">Profil Sekolah</a></li>
        <li><a href="#" class="hover:text-white hover:pl-1 inline-block transition-all">Struktur Organisasi</a></li>
        <li><a href="{{ route('layanan') }}" class="hover:text-white hover:pl-1 inline-block transition-all">Layanan Kerja Sama</a></li>
        <li><a href="{{ route('mitra') }}" class="hover:text-white hover:pl-1 inline-block transition-all">Mitra Industri</a></li>
        <li><a href="{{ route('berita') }}" class="hover:text-white hover:pl-1 inline-block transition-all">Berita &amp; Artikel</a></li>
      </ul>
    </div>

    <div>
      <p class="font-heading font-semibold text-white mb-4">Layanan</p>
      <ul class="space-y-2.5 text-sm">
        <li><a href="{{ route('kontak') }}" class="hover:text-white hover:pl-1 inline-block transition-all">Ajukan Kerja Sama</a></li>
        <li><a href="{{ route('layanan') }}#layanan-pkl" class="hover:text-white hover:pl-1 inline-block transition-all">Sistem Penempatan PKL</a></li>
        <li><a href="{{ route('template.index') }}" class="hover:text-white hover:pl-1 inline-block transition-all">Dokumen &amp; Template</a></li>
        <li><a href="{{ route('layanan') }}#jenis" class="hover:text-white hover:pl-1 inline-block transition-all">Jenis Kerja Sama</a></li>
      </ul>
    </div>

    <div>
      <p class="font-heading font-semibold text-white mb-4">Kontak</p>
      <ul class="space-y-3.5 text-sm">
        <li class="flex gap-3"><i class="fa-solid fa-location-dot mt-1 text-accent"></i> Jl. Pendidikan No. 1, Jakarta</li>
        <li class="flex gap-3"><i class="fa-solid fa-phone mt-1 text-accent"></i> (021) 000-0000</li>
        <li class="flex gap-3"><i class="fa-solid fa-envelope mt-1 text-accent"></i> kerjasama@smkkosgoro.sch.id</li>
        <li class="flex gap-3"><i class="fa-regular fa-clock mt-1 text-accent"></i> 07.30–15.30 WIB, Senin–Jumat</li>
      </ul>
    </div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6 pt-6 pb-8 border-t border-white/10 text-xs text-white/50 text-center">
    <p>© 2026 SMK Kosgoro — Direktorat Kerja Sama. Seluruh hak cipta dilindungi.</p>
  </div>
</footer>

<!-- ============ TOMBOL KEMBALI KE ATAS ============ -->
<button id="backToTop" aria-label="Kembali ke atas"
  class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-primary hover:bg-primary-dark text-white shadow-lg flex items-center justify-center opacity-0 translate-y-4 pointer-events-none transition-all duration-300">
  <i class="fa-solid fa-arrow-up"></i>
</button>