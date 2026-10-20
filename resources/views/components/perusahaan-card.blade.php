@props(['perusahaan', 'showActions' => false])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-black/5 bg-white p-5 shadow-[0_10px_30px_-24px_rgba(11,62,133,.5)]']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <x-perusahaan-logo :perusahaan="$perusahaan" size="h-11 w-11 shrink-0 rounded-xl" />
            <div class="min-w-0">
                <p class="truncate font-heading font-semibold text-ink">{{ $perusahaan->nama_perusahaan }}</p>
                <p class="truncate text-xs text-ink/50">{{ $perusahaan->email ?: '—' }}</p>
            </div>
        </div>
        <span class="inline-flex shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $perusahaan->status->value === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
            {{ $perusahaan->status->label() }}
        </span>
    </div>

    <ul class="mt-4 space-y-1.5 text-sm text-ink/60">
        <li class="flex items-center gap-2">
            <i class="fa-solid fa-briefcase w-4 text-center text-ink/40"></i>
            {{ $perusahaan->bidang_usaha }}
        </li>
        <li class="flex items-center gap-2">
            <i class="fa-solid fa-location-dot w-4 text-center text-ink/40"></i>
            {{ $perusahaan->kota }}{{ $perusahaan->provinsi ? ', '.$perusahaan->provinsi : '' }}
        </li>
        <li class="flex items-center gap-2">
            <i class="fa-solid fa-file-signature w-4 text-center text-ink/40"></i>
            {{ $perusahaan->mous_count ?? 0 }} MoU
        </li>
    </ul>

    @if ($showActions)
        <div class="mt-4 flex items-center justify-end gap-2 border-t border-black/5 pt-3">
            <a href="{{ route('perusahaan.show', $perusahaan) }}"
               class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-primary" title="Lihat">
                <i class="fa-solid fa-eye"></i>
            </a>
            <a href="{{ route('perusahaan.edit', $perusahaan) }}"
               class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-primary" title="Ubah">
                <i class="fa-solid fa-pen"></i>
            </a>
            <form action="{{ route('perusahaan.status', $perusahaan) }}" method="POST" onsubmit="return confirm('Ubah status perusahaan ini?')">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $perusahaan->status->value === 'aktif' ? 'non-aktif' : 'aktif' }}">
                <button type="submit" class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-amber-600" title="Ubah Status">
                    <i class="fa-solid fa-power-off"></i>
                </button>
            </form>
            <form action="{{ route('perusahaan.destroy', $perusahaan) }}" method="POST" onsubmit="return confirm('Hapus perusahaan ini? Tindakan tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg p-2 text-ink/60 transition hover:bg-paper hover:text-red-600" title="Hapus">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
        </div>
    @else
        <div class="mt-4 border-t border-black/5 pt-3">
            <a href="{{ route('perusahaan.show', $perusahaan) }}"
               class="inline-flex items-center gap-1 text-sm font-medium text-primary transition hover:text-primary-dark">
                Lihat detail <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    @endif
</div>
