{{-- Form reusable untuk create/edit Program Kerjasama --}}
<div class="grid gap-6 lg:grid-cols-2">
    {{-- Nama program --}}
    <div class="lg:col-span-2">
        <label for="nama_program" class="mb-1.5 block text-sm font-semibold text-ink">
            Nama Program <span class="text-red-500">*</span>
        </label>
        <input type="text" id="nama_program" name="nama_program"
               value="{{ old('nama_program', $program->nama_program ?? '') }}"
               placeholder="cth. PKL Semester Ganjil 2025"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('nama_program') border-red-400 @enderror">
        @error('nama_program')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenis --}}
    <div>
        <label for="jenis" class="mb-1.5 block text-sm font-semibold text-ink">
            Jenis Program <span class="text-red-500">*</span>
        </label>
        <select id="jenis" name="jenis" required
                class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('jenis') border-red-400 @enderror">
            @foreach ($jenisOptions as $j)
                <option value="{{ $j->value }}" @selected(old('jenis', $program->jenis->value ?? '') === $j->value)>
                    {{ $j->label() }}
                </option>
            @endforeach
        </select>
        @error('jenis')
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
            @foreach ($statusOptions as $s)
                <option value="{{ $s->value }}" @selected(old('status', $program->status->value ?? 'planned') === $s->value)>
                    {{ $s->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kuota --}}
    <div>
        <label for="kuota" class="mb-1.5 block text-sm font-semibold text-ink">Kuota Peserta</label>
        <input type="number" id="kuota" name="kuota" min="1"
               value="{{ old('kuota', $program->kuota ?? '') }}"
               placeholder="Kosongkan jika tidak terbatas"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('kuota') border-red-400 @enderror">
        @error('kuota')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal mulai --}}
    <div>
        <label for="tanggal_mulai" class="mb-1.5 block text-sm font-semibold text-ink">Tanggal Mulai</label>
        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
               value="{{ old('tanggal_mulai', isset($program->tanggal_mulai) ? $program->tanggal_mulai->format('Y-m-d') : '') }}"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('tanggal_mulai') border-red-400 @enderror">
        @error('tanggal_mulai')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal selesai --}}
    <div>
        <label for="tanggal_selesai" class="mb-1.5 block text-sm font-semibold text-ink">Tanggal Selesai</label>
        <input type="date" id="tanggal_selesai" name="tanggal_selesai"
               value="{{ old('tanggal_selesai', isset($program->tanggal_selesai) ? $program->tanggal_selesai->format('Y-m-d') : '') }}"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('tanggal_selesai') border-red-400 @enderror">
        @error('tanggal_selesai')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="lg:col-span-2">
        <label for="deskripsi" class="mb-1.5 block text-sm font-semibold text-ink">
            Deskripsi <span class="text-red-500">*</span>
        </label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  placeholder="Uraian singkat program kerjasama..."
                  class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi', $program->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>
