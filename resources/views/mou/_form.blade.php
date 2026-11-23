{{-- Form reusable untuk create/edit MoU --}}
<div class="grid gap-6 lg:grid-cols-2">
    {{-- Perusahaan --}}
    <div class="lg:col-span-2">
        <label for="perusahaan_id" class="mb-1.5 block text-sm font-semibold text-ink">
            Perusahaan Mitra <span class="text-red-500">*</span>
        </label>
        <select id="perusahaan_id" name="perusahaan_id" required
                class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('perusahaan_id') border-red-400 @enderror">
            <option value="">— Pilih perusahaan —</option>
            @foreach ($perusahaans as $p)
                <option value="{{ $p->id }}" @selected(old('perusahaan_id', $mou->perusahaan_id ?? '') == $p->id)>
                    {{ $p->nama_perusahaan }}
                </option>
            @endforeach
        </select>
        @error('perusahaan_id')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nomor MoU --}}
    <div>
        <label for="nomor_mou" class="mb-1.5 block text-sm font-semibold text-ink">
            Nomor MoU <span class="text-red-500">*</span>
        </label>
        <input type="text" id="nomor_mou" name="nomor_mou"
               value="{{ old('nomor_mou', $mou->nomor_mou ?? '') }}"
               placeholder="cth. MoU/001/2025"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('nomor_mou') border-red-400 @enderror">
        @error('nomor_mou')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label for="status" class="mb-1.5 block text-sm font-semibold text-ink">
            Status <span class="text-red-500">*</span>
        </label>
        <select id="status" name="status" required
                class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('status') border-red-400 @enderror">
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected(old('status', $mou->status->value ?? 'draft') === $s->value)>
                    {{ $s->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Judul --}}
    <div class="lg:col-span-2">
        <label for="judul" class="mb-1.5 block text-sm font-semibold text-ink">
            Judul MoU <span class="text-red-500">*</span>
        </label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $mou->judul ?? '') }}"
               placeholder="cth. Kerja Sama Praktik Kerja Lapangan (PKL)"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('judul') border-red-400 @enderror">
        @error('judul')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal mulai --}}
    <div>
        <label for="tanggal_mulai" class="mb-1.5 block text-sm font-semibold text-ink">
            Tanggal Mulai <span class="text-red-500">*</span>
        </label>
        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
               value="{{ old('tanggal_mulai', isset($mou->tanggal_mulai) ? $mou->tanggal_mulai->format('Y-m-d') : '') }}"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('tanggal_mulai') border-red-400 @enderror">
        @error('tanggal_mulai')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal berakhir --}}
    <div>
        <label for="tanggal_berakhir" class="mb-1.5 block text-sm font-semibold text-ink">
            Tanggal Berakhir <span class="text-red-500">*</span>
        </label>
        <input type="date" id="tanggal_berakhir" name="tanggal_berakhir"
               value="{{ old('tanggal_berakhir', isset($mou->tanggal_berakhir) ? $mou->tanggal_berakhir->format('Y-m-d') : '') }}"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('tanggal_berakhir') border-red-400 @enderror">
        @error('tanggal_berakhir')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="lg:col-span-2">
        <label for="deskripsi" class="mb-1.5 block text-sm font-semibold text-ink">
            Deskripsi <span class="text-red-500">*</span>
        </label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  placeholder="Uraian singkat tujuan dan lingkup kerja sama..."
                  class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi', $mou->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Catatan --}}
    <div class="lg:col-span-2">
        <label for="catatan" class="mb-1.5 block text-sm font-semibold text-ink">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3"
                  placeholder="Catatan internal (opsional)..."
                  class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('catatan') border-red-400 @enderror">{{ old('catatan', $mou->catatan ?? '') }}</textarea>
        @error('catatan')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>
