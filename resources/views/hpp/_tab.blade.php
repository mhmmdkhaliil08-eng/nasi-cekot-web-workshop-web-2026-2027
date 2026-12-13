@php
    $tab = [
        'hpp'   => ['HPP Menu',      route('hpp.index')],
        'bahan' => ['Bahan Baku',    route('bahans.index')],
        'laba'  => ['Laba per Menu', route('hpp.laba')],
    ];
@endphp
<div class="flex flex-wrap gap-2 mb-6">
    @foreach ($tab as $kode => [$label, $url])
        <a href="{{ $url }}"
           class="px-4 py-2 rounded-full text-sm font-semibold border transition
                  {{ $aktif === $kode ? 'bg-[#c2570c] text-white border-[#c2570c]' : 'bg-white text-[#2b2118] border-[#e0d5c3] hover:bg-[#faf6ef]' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
