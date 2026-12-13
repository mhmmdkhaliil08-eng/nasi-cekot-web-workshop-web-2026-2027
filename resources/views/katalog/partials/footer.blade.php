{{-- Footer & Floating WhatsApp Button --}}
@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $lacakUrl = \Illuminate\Support\Facades\Route::has('lacak.form') ? route('lacak.form') : url('/lacak');
@endphp

<footer class="border-t border-white/5 bg-[#0F0A07] px-4 pt-10 pb-[calc(env(safe-area-inset-bottom)+104px)] text-center text-xs text-white/45 md:pb-16">
    <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-3 sm:flex-row">
        <p>&copy; {{ now('Asia/Jakarta')->year }} {{ $brandName }}. Semua hak dilindungi.</p>
        <div class="flex items-center gap-4">
            <a href="#menu" class="inline-flex min-h-[44px] items-center hover:text-white transition-colors">Menu</a>
            <a href="#ongkir-jam-buka" class="inline-flex min-h-[44px] items-center hover:text-white transition-colors">Ongkir &amp; Jam Buka</a>
            <a href="{{ $lacakUrl }}" class="inline-flex min-h-[44px] items-center text-[#F59E0B]/85 hover:text-[#F59E0B] transition-colors">Lacak Pesanan</a>
        </div>
    </div>
</footer>

@if (!empty($wa))
    <a
        href="https://wa.me/{{ $wa }}"
        target="_blank"
        rel="noopener noreferrer"
        class="nc-pressable fixed right-4 bottom-[calc(env(safe-area-inset-bottom)+84px)] z-40 inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#1FA855] text-white shadow-xl shadow-black/50 hover:brightness-110 md:bottom-6"
        aria-label="Hubungi {{ $brandName }} lewat WhatsApp"
    >
        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
        </svg>
    </a>
@endif
