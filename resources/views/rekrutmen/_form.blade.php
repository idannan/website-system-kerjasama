{{-- Form reusable untuk create/edit Rekrutmen --}}
<div class="grid gap-6 lg:grid-cols-2">
    {{-- Judul Lowongan --}}
    <div class="lg:col-span-2">
        <label for="judul_lowongan" class="mb-1.5 block text-sm font-semibold text-ink">
            Judul Lowongan <span class="text-red-500">*</span>
        </label>
        <input type="text" id="judul_lowongan" name="judul_lowongan"
               value="{{ old('judul_lowongan', $rekrutmen->judul_lowongan ?? '') }}"
               placeholder="cth. Teknisi Jaringan / Frontend Developer"
               required
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('judul_lowongan') border-red-400 @enderror">
        @error('judul_lowongan')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Perusahaan Mitra --}}
    <div>
        <label for="perusahaan_id" class="mb-1.5 block text-sm font-semibold text-ink">
            Perusahaan Mitra <span class="text-red-500">*</span>
        </label>
        @if ($isIndustri)
            @php
                $perusahaanNama = $perusahaans->firstWhere('id', $defaultPerusahaanId)?->nama_perusahaan ?? 'Perusahaan Anda';
            @endphp
            <input type="hidden" name="perusahaan_id" value="{{ $defaultPerusahaanId }}">
            <input type="text" value="{{ $perusahaanNama }}" disabled
                   class="w-full rounded-xl border border-black/10 bg-black/5 px-3 py-2.5 text-sm text-ink/70 cursor-not-allowed">
            <p class="mt-1 text-xs text-ink/50">Terkunci ke akun perusahaan Anda.</p>
        @else
            <select id="perusahaan_id" name="perusahaan_id" required
                    class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('perusahaan_id') border-red-400 @enderror">
                <option value="">— Pilih Perusahaan —</option>
                @foreach ($perusahaans as $p)
                    <option value="{{ $p->id }}" @selected(old('perusahaan_id', $rekrutmen->perusahaan_id ?? '') == $p->id)>
                        {{ $p->nama_perusahaan }}
                    </option>
                @endforeach
            </select>
            @error('perusahaan_id')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        @endif
    </div>

    {{-- Program Kerja Sama (Opsional) --}}
    <div>
        <label for="program_kerjasama_id" class="mb-1.5 block text-sm font-semibold text-ink">
            Terkait Program Kerja Sama <span class="text-xs font-normal text-ink/50">(Opsional)</span>
        </label>
        <select id="program_kerjasama_id" name="program_kerjasama_id"
                class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('program_kerjasama_id') border-red-400 @enderror">
            <option value="">— Tidak terikat program spesifik —</option>
            @foreach ($programs as $prog)
                <option value="{{ $prog->id }}" @selected(old('program_kerjasama_id', $rekrutmen->program_kerjasama_id ?? '') == $prog->id)>
                    {{ $prog->nama_program }}
                </option>
            @endforeach
        </select>
        @error('program_kerjasama_id')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jenis Kerja --}}
    <div>
        <label for="jenis_kerja" class="mb-1.5 block text-sm font-semibold text-ink">
            Jenis Pekerjaan <span class="text-red-500">*</span>
        </label>
        <select id="jenis_kerja" name="jenis_kerja" required
                class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('jenis_kerja') border-red-400 @enderror">
            @foreach ($jenisList as $j)
                <option value="{{ $j->value }}" @selected(old('jenis_kerja', $rekrutmen->jenis_kerja->value ?? '') === $j->value)>
                    {{ $j->label() }}
                </option>
            @endforeach
        </select>
        @error('jenis_kerja')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label for="status" class="mb-1.5 block text-sm font-semibold text-ink">
            Status Lowongan <span class="text-red-500">*</span>
        </label>
        <select id="status" name="status" required
                class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('status') border-red-400 @enderror">
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected(old('status', $rekrutmen->status->value ?? 'open') === $s->value)>
                    {{ $s->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Lokasi Kerja --}}
    <div>
        <label for="lokasi_kerja" class="mb-1.5 block text-sm font-semibold text-ink">
            Lokasi Kerja <span class="text-red-500">*</span>
        </label>
        <input type="text" id="lokasi_kerja" name="lokasi_kerja"
               value="{{ old('lokasi_kerja', $rekrutmen->lokasi_kerja ?? '') }}"
               placeholder="cth. Kota Bogor / Jakarta Selatan / Remote"
               required
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('lokasi_kerja') border-red-400 @enderror">
        @error('lokasi_kerja')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kuota --}}
    <div>
        <label for="kuota" class="mb-1.5 block text-sm font-semibold text-ink">
            Kuota Penerimaan <span class="text-xs font-normal text-ink/50">(Opsional)</span>
        </label>
        <input type="number" id="kuota" name="kuota" min="1"
               value="{{ old('kuota', $rekrutmen->kuota ?? '') }}"
               placeholder="cth. 5 (kosongkan jika tidak terbatas)"
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('kuota') border-red-400 @enderror">
        @error('kuota')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Batas Pendaftaran --}}
    <div>
        <label for="batas_pendaftaran" class="mb-1.5 block text-sm font-semibold text-ink">
            Batas Pendaftaran <span class="text-red-500">*</span>
        </label>
        <input type="date" id="batas_pendaftaran" name="batas_pendaftaran"
               value="{{ old('batas_pendaftaran', isset($rekrutmen->batas_pendaftaran) ? $rekrutmen->batas_pendaftaran->format('Y-m-d') : '') }}"
               required
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('batas_pendaftaran') border-red-400 @enderror">
        @error('batas_pendaftaran')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Link Pendaftaran / Google Form --}}
    <div>
        <label for="link_gform" class="mb-1.5 block text-sm font-semibold text-ink">
            Link Form Pendaftaran <span class="text-xs font-normal text-ink/50">(Google Form / Web Karier)</span>
        </label>
        <input type="url" id="link_gform" name="link_gform"
               value="{{ old('link_gform', $rekrutmen->link_gform ?? '') }}"
               placeholder="https://forms.gle/..."
               class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('link_gform') border-red-400 @enderror">
        @error('link_gform')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi Pekerjaan --}}
    <div class="lg:col-span-2">
        <label for="deskripsi_pekerjaan" class="mb-1.5 block text-sm font-semibold text-ink">
            Deskripsi Pekerjaan <span class="text-red-500">*</span>
        </label>
        <textarea id="deskripsi_pekerjaan" name="deskripsi_pekerjaan" rows="4" required
                  placeholder="Tuliskan uraian tugas, tanggung jawab, dan gambaran umum posisi pekerjaan..."
                  class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('deskripsi_pekerjaan') border-red-400 @enderror">{{ old('deskripsi_pekerjaan', $rekrutmen->deskripsi_pekerjaan ?? '') }}</textarea>
        @error('deskripsi_pekerjaan')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Persyaratan --}}
    <div class="lg:col-span-2">
        <label for="persyaratan" class="mb-1.5 block text-sm font-semibold text-ink">
            Persyaratan Kualifikasi <span class="text-red-500">*</span>
        </label>
        <textarea id="persyaratan" name="persyaratan" rows="4" required
                  placeholder="Tuliskan kualifikasi (jurusan SMK, keahlian khusus, batasan usia, dokumen yang dibutuhkan, dll.)..."
                  class="w-full rounded-xl border border-black/10 bg-paper px-3 py-2.5 text-sm text-ink placeholder-ink/40 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('persyaratan') border-red-400 @enderror">{{ old('persyaratan', $rekrutmen->persyaratan ?? '') }}</textarea>
        @error('persyaratan')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>
