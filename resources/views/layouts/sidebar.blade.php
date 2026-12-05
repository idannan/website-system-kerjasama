{{-- Sidebar utama dashboard (biru) --}}
<aside class="fixed inset-y-0 start-0 z-40 flex w-64 flex-col bg-primary text-white transition-transform duration-200 lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

    {{-- Brand --}}
    <a href="{{ route('beranda') }}" class="flex items-center gap-3 border-b border-white/15 px-5 py-5">
        <img src="{{ asset('images/logo-doang.png') }}" alt="Logo SMK Kosgoro" class="h-11 w-auto shrink-0 object-contain">
        <span class="leading-tight">
            <span class="block font-heading text-xl font-extrabold tracking-wide">
                <span class="text-white">SMK</span> <span class="text-[#FDB827]">KOSGORO</span>
            </span>
            <span class="block font-heading text-xs font-medium text-white/70">Sistem Kerjasama</span>
        </span>
    </a>

    {{-- Navigasi --}}
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5 text-sm">
        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/50">Menu</p>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-gauge w-4 text-center"></i> Dashboard
        </a>

        @if (Auth::user()->isAdmin())
            <a href="{{ route('pengguna.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('pengguna.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-users w-4 text-center"></i> Pengguna
            </a>
        @endif

        @if (Auth::user()->isAdmin() || Auth::user()->isStaff())
            <a href="{{ route('perusahaan.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('perusahaan.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-building w-4 text-center"></i> Perusahaan Mitra
            </a>

            <a href="{{ route('dokumen.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('dokumen.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-folder-open w-4 text-center"></i> Dokumen
            </a>

            <a href="{{ route('template.kelola') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('template.kelola') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-file-lines w-4 text-center"></i> Template Dokumen
            </a>

            <a href="{{ route('testimoni.kelola') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('testimoni.kelola') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-comments w-4 text-center"></i> Testimoni
                @php
                    $pendingTestimoniCount = \App\Models\Testimoni::where('status', \App\Enums\TestimoniStatus::Pending)->count();
                @endphp
                @if ($pendingTestimoniCount > 0)
                    <span class="ms-auto rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-bold text-ink">
                        {{ $pendingTestimoniCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('berita.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('berita.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-newspaper w-4 text-center"></i> Berita
            </a>
        @endif

        <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-white/50">Kerja Sama</p>

        <a href="{{ route('mou.index') }}"
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('mou.*') || request()->routeIs('program.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-gears w-4 text-center"></i> Program Kerjasama
        </a>

        <a href="{{ route('rekrutmen.index') }}"
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('rekrutmen.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-briefcase w-4 text-center"></i> Rekrutmen
        </a>

        <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-white/50">Akun</p>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('profile.*') ? 'bg-white text-primary-dark shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-user-gear w-4 text-center"></i> Profil Saya
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg bg-red-600 px-3 py-2.5 text-start font-medium text-white shadow-sm transition hover:bg-red-700">
                <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Keluar
            </button>
        </form>
    </nav>

    {{-- Footer sidebar --}}
    <div class="border-t border-white/15 px-6 py-4 text-xs text-white/60">
        &copy; {{ date('Y') }} BKK SMK Kosgoro '78
    </div>
</aside>