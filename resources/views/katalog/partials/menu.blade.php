{{-- Menu Grid Section (Normal Scroll, Nothing Pinned) --}}
@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $storeOpen = (bool) ($toko['buka'] ?? true);
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $kategoriList = $item->pluck('kategori')->filter()->unique()->values();
@endphp

<section id="menu" class="nc-anchor relative z-20 overflow-hidden bg-[#0F0A07] px-4 py-12 md:px-8 md:py-16">
    {{-- Warm Radial Transition Glow Between Hero & Menu --}}
    <div
        class="pointer-events-none absolute inset-x-0 -top-12 h-56"
        style="background: radial-gradient(ellipse 68% 100% at 50% 0%, rgba(194, 87, 12, 0.16) 0%, rgba(245, 158, 11, 0.06) 45%, rgba(15, 10, 7, 0) 80%);"
        aria-hidden="true"
    ></div>

    <div class="relative mx-auto max-w-5xl">
        {{-- Section Header & Category Chips --}}
        <div class="mb-8 flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <div>
                <div class="mb-2.5 h-[2px] w-10 bg-gradient-to-r from-[#C2570C] to-[#F59E0B]" aria-hidden="true"></div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#F59E0B]">Menu Pilihan</span>
                <h2 class="nc-display mt-1.5 text-3xl font-extrabold tracking-tight text-white/95 sm:text-4xl">
                    Pilih {{ $brandName }}
                </h2>
                <p class="mt-2 text-sm text-white/65">
                    Pilih porsi dan lengkapi pesananmu. Semua harga dihitung otomatis di keranjang.
                </p>
            </div>

            @if ($kategoriList->isNotEmpty())
                <div class="nc-no-scrollbar flex items-center gap-2 overflow-x-auto pb-1" role="group" aria-label="Filter kategori menu">
                    <button
                        type="button"
                        data-cat-chip="semua"
                        aria-pressed="true"
                        class="nc-btn-gradient nc-pressable inline-flex min-h-[44px] shrink-0 items-center rounded-full border border-transparent px-4 text-xs font-bold whitespace-nowrap"
                    >
                        Semua
                    </button>
                    @foreach ($kategoriList as $kat)
                        <button
                            type="button"
                            data-cat-chip="{{ mb_strtolower($kat) }}"
                            aria-pressed="false"
                            class="nc-pressable inline-flex min-h-[44px] shrink-0 items-center rounded-full border border-white/10 bg-[#17100B] px-4 text-xs font-semibold text-white/70 hover:text-white whitespace-nowrap transition-colors"
                        >
                            {{ $kat }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Store Closed Banner (disables ordering) --}}
        @unless ($storeOpen)
            <div class="mb-8 flex items-start gap-3 rounded-2xl border border-amber-500/40 bg-amber-950/35 p-4 text-sm text-amber-100" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                </svg>
                <div>
                    <p class="font-semibold text-white">Toko sedang tutup</p>
                    <p class="mt-0.5 text-xs text-amber-100/80">
                        {{ $toko['pesan'] ?? 'Pemesanan sedang tidak tersedia saat ini. Kamu tetap bisa melihat daftar menu dan jam buka di bawah.' }}
                    </p>
                </div>
            </div>
        @endunless

        {{-- Empty Menu State vs Menu Grid --}}
        @if ($item->isEmpty())
            <div class="rounded-3xl border border-white/10 bg-[#17100B] px-6 py-14 text-center">
                <p class="nc-display text-xl font-bold text-white/90">Menu belum tersedia</p>
                <p class="mx-auto mt-2 max-w-md text-sm text-white/60">
                    Daftar menu untuk hari ini sedang diperbarui. Silakan cek kembali beberapa saat lagi atau hubungi dapur kami melalui WhatsApp.
                </p>
            </div>
        @else
            <div id="nc-menu-grid" class="mx-auto flex max-w-5xl flex-wrap justify-center gap-4 sm:gap-6">
                @foreach ($item as $m)
                    @php
                        $habis = isset($m['sisa']) && $m['sisa'] !== null && $m['sisa'] <= 0;
                        $katSlug = mb_strtolower($m['kategori'] ?? 'lainnya');
                    @endphp
                    <article
                        data-menu-card
                        data-category="{{ $katSlug }}"
                        class="flex w-[calc(50%-0.5rem)] flex-col justify-between rounded-2xl border border-white/8 bg-[#17100B] p-3.5 transition-all duration-300 hover:-translate-y-1 hover:border-[#F59E0B]/40 hover:shadow-[0_12px_36px_rgba(194,87,12,0.14)] sm:w-[calc(50%-0.75rem)] sm:p-4 lg:w-[calc(33.333333%-1rem)] {{ $habis ? 'opacity-55' : '' }}"
                    >
                        <div>
                            {{-- Clickable Square Photo (opens Quick-View detail modal) --}}
                            <button
                                type="button"
                                data-open-menu-detail="{{ $m['id'] }}"
                                aria-label="Lihat deskripsi {{ $m['nama'] }}"
                                class="group relative mb-3 block aspect-square w-full cursor-pointer overflow-hidden rounded-xl bg-[#211710] text-left focus-visible:outline-2 focus-visible:outline-[#F59E0B]"
                            >
                                @if (!empty($m['foto']))
                                    <img
                                        src="{{ $m['foto'] }}"
                                        alt="{{ $m['nama'] }}"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-[#2a170b] to-[#17100B] text-[#F59E0B]">
                                        <span class="nc-display text-4xl font-extrabold opacity-70">{{ mb_strtoupper(mb_substr($m['nama'], 0, 1)) }}</span>
                                        <span class="mt-1 text-[10px] uppercase tracking-wider text-white/45">{{ $m['kategori'] ?? 'Menu' }}</span>
                                    </div>
                                @endif

                                {{-- Stock Label --}}
                                @if ($habis)
                                    <span class="pointer-events-none absolute top-2 left-2 rounded-full bg-rose-600/90 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur-sm whitespace-nowrap">
                                        Habis hari ini
                                    </span>
                                @elseif (isset($m['sisa']) && $m['sisa'] !== null)
                                    <span class="pointer-events-none absolute top-2 left-2 rounded-full border border-[#F59E0B]/35 bg-[#0F0A07]/85 px-2.5 py-1 text-[10px] font-bold text-[#F59E0B] backdrop-blur-sm whitespace-nowrap">
                                        Sisa {{ $m['sisa'] }} porsi
                                    </span>
                                @endif

                                {{-- Subtle Tap / Quick-View Cue --}}
                                <span
                                    class="pointer-events-none absolute right-2 bottom-2 inline-flex items-center gap-1 rounded-full border border-white/15 bg-[#0F0A07]/75 px-2 py-1 text-[10px] font-medium text-white/85 backdrop-blur-sm transition-colors group-hover:border-[#F59E0B]/50 group-hover:text-[#F59E0B]"
                                    aria-hidden="true"
                                >
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="hidden sm:inline">Detail</span>
                                </span>
                            </button>

                            {{-- Title & Compact Preview Description --}}
                            <h3 class="nc-display line-clamp-2 text-sm font-bold leading-snug text-white/95 sm:text-base">
                                <button
                                    type="button"
                                    data-open-menu-detail="{{ $m['id'] }}"
                                    class="cursor-pointer text-left transition-colors hover:text-[#F59E0B]"
                                >
                                    {{ $m['nama'] }}
                                </button>
                            </h3>
                            @if (!empty($m['deskripsi']))
                                <p class="mt-1 line-clamp-1 text-xs leading-relaxed text-white/60">
                                    {{ $m['deskripsi'] }}
                                </p>
                            @endif
                        </div>

                        {{-- Price & Add / Stepper --}}
                        <div class="mt-3.5 flex flex-col gap-2.5 border-t border-white/8 pt-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <span class="block text-[10px] uppercase tracking-wider text-white/45">Harga</span>
                                <span class="text-sm font-bold text-[#F59E0B] tabular-nums whitespace-nowrap sm:text-base">{{ $rp($m['harga']) }}</span>
                            </div>

                            <div class="w-full sm:w-auto" data-cart-control="{{ $m['id'] }}">
                                <button
                                    type="button"
                                    data-cart-add
                                    data-magnetic
                                    @disabled(!$storeOpen || $habis)
                                    class="nc-btn-gradient inline-flex min-h-[44px] w-full items-center justify-center rounded-full px-4 text-xs font-bold whitespace-nowrap shadow-md shadow-[#C2570C]/25 disabled:cursor-not-allowed disabled:opacity-40 sm:w-auto"
                                >
                                    {{ $habis ? 'Habis' : '+ Tambah' }}
                                </button>

                                <div data-cart-stepper class="hidden w-full items-center justify-between gap-2 rounded-full border border-white/12 bg-[#0F0A07] p-1 sm:w-auto">
                                    <button
                                        type="button"
                                        data-cart-dec
                                        class="nc-pressable inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-full bg-[#17100B] text-sm font-bold text-white hover:bg-[#C2570C] transition-colors"
                                        aria-label="Kurangi {{ $m['nama'] }}"
                                    >−</button>
                                    <span data-cart-qty class="min-w-[20px] text-center text-xs font-bold text-white tabular-nums">0</span>
                                    <button
                                        type="button"
                                        data-cart-inc
                                        class="nc-pressable inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-full bg-[#17100B] text-sm font-bold text-white hover:bg-[#C2570C] transition-colors"
                                        aria-label="Tambah {{ $m['nama'] }}"
                                    >+</button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Quick-View Menu Detail Modal / Bottom Sheet --}}
<div
    id="nc-menu-detail-modal"
    class="nc-drawer-overlay fixed inset-0 z-[115] flex items-end justify-center sm:items-center sm:p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="nc-detail-title"
    aria-hidden="true"
>
    {{-- Backdrop --}}
    <div data-close-menu-detail class="absolute inset-0 bg-black/75 backdrop-blur-sm"></div>

    {{-- Sheet / Modal Card --}}
    <div class="nc-drawer-sheet relative flex max-h-[90svh] w-full max-w-md flex-col overflow-hidden rounded-t-3xl border-t border-white/12 bg-[#17100B] shadow-2xl sm:rounded-3xl sm:border">
        <button
            type="button"
            data-close-menu-detail
            class="nc-pressable absolute top-3 right-3 z-20 inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full border border-white/15 bg-[#0F0A07]/80 text-white/85 backdrop-blur-md transition-colors hover:bg-[#0F0A07] hover:text-white"
            aria-label="Tutup detail menu"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="overflow-y-auto">
            {{-- Large Square Photo --}}
            <div class="relative aspect-square w-full overflow-hidden bg-[#211710]">
                <img
                    id="nc-detail-img"
                    src=""
                    alt=""
                    class="hidden h-full w-full object-cover"
                >
                <div
                    id="nc-detail-fallback"
                    class="hidden h-full w-full flex-col items-center justify-center bg-gradient-to-br from-[#2a170b] to-[#17100B] text-[#F59E0B]"
                >
                    <span id="nc-detail-fallback-char" class="nc-display text-6xl font-extrabold opacity-75">N</span>
                </div>

                <span
                    id="nc-detail-stock"
                    class="hidden absolute bottom-3 left-3 rounded-full border border-[#F59E0B]/35 bg-[#0F0A07]/85 px-3 py-1 text-xs font-bold text-[#F59E0B] backdrop-blur-sm whitespace-nowrap"
                ></span>
            </div>

            {{-- Full Menu Details & Cart Control --}}
            <div class="p-5 sm:p-6">
                <span id="nc-detail-cat" class="inline-block text-[11px] font-bold uppercase tracking-[0.2em] text-[#F59E0B]"></span>

                <div class="mt-1 flex items-start justify-between gap-3">
                    <h2 id="nc-detail-title" class="nc-display text-xl font-extrabold leading-snug text-white sm:text-2xl"></h2>
                    <span id="nc-detail-price" class="shrink-0 text-base font-extrabold text-[#F59E0B] tabular-nums whitespace-nowrap sm:text-lg"></span>
                </div>

                <p id="nc-detail-desc" class="mt-3 text-sm leading-relaxed text-[#EAEAEA]/85"></p>

                <div id="nc-detail-cart-control" data-cart-control="" class="mt-5 border-t border-white/10 pt-4">
                    <button
                        type="button"
                        data-cart-add
                        data-magnetic
                        @disabled(!$storeOpen)
                        class="nc-btn-gradient inline-flex min-h-[48px] w-full items-center justify-center rounded-2xl px-5 text-sm font-bold whitespace-nowrap shadow-xl shadow-[#C2570C]/30 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        + Tambah ke Keranjang
                    </button>

                    <div data-cart-stepper class="hidden w-full items-center justify-between gap-3 rounded-2xl border border-white/12 bg-[#0F0A07] p-1.5">
                        <button
                            type="button"
                            data-cart-dec
                            class="nc-pressable inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl bg-[#17100B] text-base font-bold text-white transition-colors hover:bg-[#C2570C]"
                            aria-label="Kurangi jumlah"
                        >−</button>
                        <span data-cart-qty class="text-sm font-bold text-white tabular-nums">0</span>
                        <button
                            type="button"
                            data-cart-inc
                            class="nc-pressable inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl bg-[#17100B] text-base font-bold text-white transition-colors hover:bg-[#C2570C]"
                            aria-label="Tambah jumlah"
                        >+</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
