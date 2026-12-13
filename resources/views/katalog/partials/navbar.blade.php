{{-- Navbar: Ultra slim glass, always visible at top, highest z-index --}}
@php
    $storeOpen = (bool) ($toko['buka'] ?? true);
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $lacakUrl = \Illuminate\Support\Facades\Route::has('lacak.form') ? route('lacak.form') : url('/lacak');
@endphp

<header id="nc-navbar" class="nc-navbar is-visible" role="banner">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2.5 md:px-6" aria-label="Navigasi utama">
        {{-- Left: Brand Name --}}
        <a href="#cerita" class="nc-display inline-flex min-h-[44px] items-center text-base font-extrabold tracking-tight text-white/95 hover:text-[#F59E0B] transition-colors sm:text-lg">
            {{ $brandName }}
        </a>

        {{-- Center: Desktop Links --}}
        <div class="hidden items-center gap-6 text-xs font-medium text-white/70 lg:flex">
            <a href="#cerita" class="inline-flex min-h-[44px] items-center hover:text-white transition-colors">Cerita</a>
            <a href="#menu" class="inline-flex min-h-[44px] items-center hover:text-white transition-colors">Menu</a>
            <a href="#ongkir-jam-buka" class="inline-flex min-h-[44px] items-center hover:text-white transition-colors">Ongkir &amp; Jam Buka</a>
            <a href="#lokasi" class="inline-flex min-h-[44px] items-center hover:text-white transition-colors">Lokasi</a>
            <a href="{{ $lacakUrl }}" class="inline-flex min-h-[44px] items-center font-semibold text-[#F59E0B] hover:text-white transition-colors">Lacak Pesanan</a>
        </div>

        {{-- Right: Track (Mobile/Tablet), Open/Closed Chip, Cart Count, Gradient CTA --}}
        <div class="flex items-center gap-2 sm:gap-2.5">
            <a
                href="{{ $lacakUrl }}"
                class="nc-pressable inline-flex min-h-[44px] items-center justify-center rounded-full border border-[#F59E0B]/35 bg-[#C2570C]/15 px-3 text-xs font-semibold text-[#F59E0B] hover:bg-[#C2570C]/25 transition-colors lg:hidden whitespace-nowrap"
            >
                Lacak
            </a>

            <span class="hidden min-h-[34px] items-center gap-1.5 rounded-full border border-white/10 bg-[#17100B]/90 px-2.5 py-1 text-[11px] font-semibold text-white/85 sm:inline-flex" title="{{ $storeOpen ? ($toko['info'] ?? 'Buka') : ($toko['pesan'] ?? 'Tutup') }}">
                <span class="h-2 w-2 shrink-0 rounded-full {{ $storeOpen ? 'bg-emerald-400' : 'bg-rose-500' }}" aria-hidden="true"></span>
                <span>{{ $storeOpen ? ($toko['info'] ?? 'Buka') : 'Tutup' }}</span>
            </span>

            <button
                type="button"
                data-open-cart
                class="nc-pressable relative inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-full border border-white/10 bg-[#17100B]/90 px-3 text-xs font-semibold text-white/90 hover:border-[#F59E0B]/50 transition-colors"
                aria-label="Buka keranjang pesanan"
            >
                <svg class="h-4 w-4 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span id="nc-nav-cart-count" class="inline-flex min-w-[18px] items-center justify-center rounded-full bg-[#C2570C]/30 px-1.5 py-0.5 text-[11px] font-bold text-[#F59E0B]">0</span>
            </button>

            <a
                href="#menu"
                data-magnetic
                class="nc-btn-gradient inline-flex min-h-[44px] items-center justify-center rounded-full px-3.5 text-xs font-bold shadow-lg shadow-[#C2570C]/30 sm:px-4 whitespace-nowrap"
            >
                Pesan Sekarang
            </a>
        </div>
    </nav>
</header>
