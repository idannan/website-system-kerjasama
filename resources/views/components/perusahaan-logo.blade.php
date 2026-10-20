@props(['perusahaan', 'size' => 'h-10 w-10 rounded-lg'])

@if ($perusahaan->logo)
    <img src="{{ Storage::url($perusahaan->logo) }}" alt="Logo {{ $perusahaan->nama_perusahaan }}"
         {{ $attributes->merge(['class' => $size.' object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => $size.' flex items-center justify-center bg-primary/10 font-heading font-bold text-primary']) }}>
        {{ Str::substr($perusahaan->nama_perusahaan, 0, 1) }}
    </span>
@endif
