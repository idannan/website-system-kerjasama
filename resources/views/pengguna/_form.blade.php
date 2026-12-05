@php
    $pengguna = $pengguna ?? null;
    $selectedRole = old('role', $pengguna?->role?->value ?? '');
    $selectedPerusahaan = old('perusahaan_id', $pengguna?->perusahaan_id ?? '');
    $isEdit = $pengguna !== null;
@endphp

<div class="grid gap-4 sm:grid-cols-2"
     x-data="{ role: @js($selectedRole) }">

    {{-- Nama --}}
    <div class="sm:col-span-2">
        <x-input-label for="name" value="Nama Lengkap" />
        <x-text-input id="name" name="name" type="text"
                      :value="old('name', $pengguna?->name)"
                      required class="mt-1 block w-full"
                      placeholder="Nama pengguna" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    {{-- Email --}}
    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email"
                      :value="old('email', $pengguna?->email)"
                      required class="mt-1 block w-full"
                      placeholder="email@contoh.com" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    {{-- Role --}}
    <div>
        <x-input-label for="role" value="Role" />
        <select id="role" name="role" x-model="role" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            <option value="">— Pilih Role —</option>
            @foreach ($roles as $r)
                <option value="{{ $r->value }}" @selected($selectedRole === $r->value)>
                    {{ $r->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    {{-- Perusahaan (muncul hanya jika role = industri) --}}
    <div class="sm:col-span-2" x-show="role === 'industri'" x-cloak x-transition>
        <x-input-label for="perusahaan_id" value="Perusahaan Mitra" />
        <select id="perusahaan_id" name="perusahaan_id"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            <option value="">— Pilih Perusahaan —</option>
            @foreach ($perusahaans as $p)
                <option value="{{ $p->id }}" @selected((string) $selectedPerusahaan === (string) $p->id)>
                    {{ $p->nama_perusahaan }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('perusahaan_id')" class="mt-2" />
    </div>

    {{-- Password --}}
    <div>
        <x-input-label for="password" value="{{ $isEdit ? 'Password Baru (opsional)' : 'Password' }}" />
        <x-text-input id="password" name="password" type="password"
                      :required="! $isEdit" class="mt-1 block w-full"
                      placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah' : '' }}" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    {{-- Konfirmasi Password --}}
    <div>
        <x-input-label for="password_confirmation" value="Konfirmasi Password" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                      :required="! $isEdit" class="mt-1 block w-full" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

</div>
