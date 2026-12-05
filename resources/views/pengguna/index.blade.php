<x-app-layout>
    <x-slot name="title">Pengguna</x-slot>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-xl font-bold text-ink">Manajemen Pengguna</h1>
                <p class="mt-1 text-sm text-ink/60">Kelola akun admin, staff, dan perwakilan industri.</p>
            </div>
            <a href="{{ route('pengguna.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
            </a>
        </div>

        {{-- Stat chips --}}
        <div class="mt-5 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-paper px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink/50">Total</p>
                <p class="mt-1 font-heading text-2xl font-bold text-ink">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl bg-primary/10 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Admin</p>
                <p class="mt-1 font-heading text-2xl font-bold text-primary-dark">{{ $stats['admin'] }}</p>
            </div>
            <div class="rounded-xl bg-indigo-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Staff</p>
                <p class="mt-1 font-heading text-2xl font-bold text-indigo-700">{{ $stats['staff'] }}</p>
            </div>
            <div class="rounded-xl bg-amber-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-600">Industri</p>
                <p class="mt-1 font-heading text-2xl font-bold text-amber-700">{{ $stats['industri'] }}</p>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('pengguna.index') }}" class="mt-5 grid gap-3 sm:grid-cols-[1.5fr_1fr_auto]">
            <label class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-sm text-ink/40"></i>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama atau email"
                       class="w-full rounded-xl border border-black/10 bg-white py-2.5 pl-9 pr-4 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            </label>
            <select name="role" class="rounded-xl border border-black/10 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary">
                <option value="">Semua role</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->value }}" @selected($role === $r->value)>{{ $r->label() }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                Filter
            </button>
        </form>

        @if ($pengguna->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-black/10 bg-white/60 p-10 text-center">
                <i class="fa-solid fa-users text-3xl text-ink/30"></i>
                <p class="mt-3 font-heading font-semibold text-ink/70">
                    {{ $search || $role ? 'Tidak ada pengguna yang cocok dengan filter.' : 'Belum ada data pengguna.' }}
                </p>
                <p class="mt-1 text-sm text-ink/50">
                    {{ $search || $role ? 'Coba ubah kata kunci atau filter pencarian Anda.' : 'Tambahkan pengguna pertama.' }}
                </p>
                @unless ($search || $role)
                    <a href="{{ route('pengguna.create') }}"
                       class="mt-4 inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-dark">
                        <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
                    </a>
                @endunless
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-xl border border-black/5">
                <table class="min-w-full divide-y divide-black/5 text-sm">
                    <thead class="bg-paper text-xs font-semibold uppercase tracking-wide text-ink/60">
                        <tr>
                            <th class="px-4 py-3 text-start">Pengguna</th>
                            <th class="px-4 py-3 text-start">Role</th>
                            <th class="px-4 py-3 text-start">Perusahaan</th>
                            <th class="px-4 py-3 text-start">Bergabung</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5 bg-white">
                        @foreach ($pengguna as $user)
                            <tr class="hover:bg-paper/60">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-ink">{{ $user->name }}</p>
                                    <p class="text-xs text-ink/50">{{ $user->email }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $roleColor = match($user->role) {
                                            \App\Enums\Role::Admin   => 'bg-primary/10 text-primary',
                                            \App\Enums\Role::Staff   => 'bg-indigo-100 text-indigo-700',
                                            \App\Enums\Role::Industri => 'bg-amber-100 text-amber-700',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $roleColor }}">
                                        {{ $user->role->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-ink/70">
                                    {{ $user->perusahaan?->nama_perusahaan ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-ink/60 text-xs">
                                    {{ $user->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('pengguna.edit', $user) }}"
                                           class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-primary"
                                           title="Ubah" aria-label="Ubah">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('pengguna.destroy', $user) }}" method="POST"
                                                  onsubmit="return confirm('Hapus pengguna {{ $user->name }}? Tindakan tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-red-600"
                                                        title="Hapus" aria-label="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="rounded-lg p-2 text-ink/20 cursor-not-allowed" title="Tidak dapat menghapus akun sendiri">
                                                <i class="fa-solid fa-trash"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-5">
            {{ $pengguna->links() }}
        </div>
    </div>
</x-app-layout>
