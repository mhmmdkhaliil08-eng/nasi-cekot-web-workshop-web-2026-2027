{{-- Floating Cart Bar & Slide-Up Cart Drawer (POST to route('katalog.pesan')) --}}
@php
    $storeOpen = (bool) ($toko['buka'] ?? true);
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

{{-- Floating Bottom Cart Bar --}}
<div
    id="nc-floating-cart-bar"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-50 translate-y-full px-4 pb-[calc(env(safe-area-inset-bottom)+14px)] opacity-0 transition-all duration-300"
>
    <div class="mx-auto max-w-md pointer-events-auto">
        <button
            type="button"
            data-open-cart
            data-magnetic
            class="nc-btn-gradient flex min-h-[54px] w-full items-center justify-between rounded-2xl px-5 text-sm font-bold shadow-2xl shadow-[#C2570C]/45"
        >
            <span class="flex items-center gap-2.5">
                <span id="nc-bar-count" class="inline-flex h-7 min-w-[28px] items-center justify-center rounded-full bg-white/20 px-2 text-xs font-extrabold text-white">0</span>
                <span id="nc-bar-total" class="tabular-nums">Rp 0</span>
            </span>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                <span>Lihat Keranjang</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </span>
        </button>
    </div>
</div>

{{-- Cart Drawer Overlay --}}
<div
    id="nc-cart-drawer"
    class="nc-drawer-overlay fixed inset-0 z-[110] flex items-end justify-center sm:items-center sm:p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="nc-cart-title"
    aria-hidden="true"
>
    {{-- Backdrop --}}
    <div data-close-cart class="absolute inset-0 bg-black/75 backdrop-blur-sm"></div>

    {{-- Drawer Sheet --}}
    <div class="nc-drawer-sheet relative flex max-h-[92svh] w-full max-w-lg flex-col overflow-hidden rounded-t-3xl border-t border-white/12 bg-[#17100B] shadow-2xl sm:rounded-3xl sm:border">
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <div>
                <h2 id="nc-cart-title" class="nc-display text-xl font-bold text-white">Keranjang Pesanan</h2>
                <p class="text-xs text-white/55">Lengkapi data pesanan sebelum dikirim ke dapur</p>
            </div>
            <button
                type="button"
                data-close-cart
                class="nc-pressable inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full text-white/70 hover:bg-white/10 hover:text-white"
                aria-label="Tutup keranjang"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form Body: Strictly POST to route('katalog.pesan') --}}
        <form id="nc-order-form" method="POST" action="{{ route('katalog.pesan') }}" class="flex-1 space-y-5 overflow-y-auto p-5">
            @csrf

            {{-- Honeypot field (must remain empty for humans) --}}
            <div class="hidden" aria-hidden="true">
                <label for="nc-hp-website">Website</label>
                <input id="nc-hp-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
            </div>

            {{-- Validation & Session Errors --}}
            @if (session('error'))
                <div class="rounded-xl border border-rose-700/60 bg-rose-950/60 p-3 text-xs text-rose-200" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            @if (isset($errors) && $errors->any())
                <div class="space-y-1 rounded-xl border border-rose-700/60 bg-rose-950/60 p-3 text-xs text-rose-200" role="alert">
                    @foreach ($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Selected Items --}}
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-white/50">Item Dipilih</span>
                <div id="nc-cart-items-list" class="mt-1 divide-y divide-white/8"></div>
                <div id="nc-hidden-qty-inputs"></div>
            </div>

            {{-- Customer Info --}}
            <div class="space-y-3 border-t border-white/8 pt-4">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-white/50">Data Pelanggan</span>

                <div>
                    <label for="nc-cust-name" class="mb-1 block text-xs font-medium text-white/75">
                        Nama Pemesan <span class="text-rose-400">*</span>
                    </label>
                    <input
                        id="nc-cust-name"
                        type="text"
                        name="nama_pelanggan"
                        required
                        maxlength="100"
                        value="{{ old('nama_pelanggan') }}"
                        placeholder="Nama lengkapmu"
                        class="min-h-[44px] w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 text-sm text-white placeholder:text-white/35 focus:border-[#F59E0B]"
                    >
                </div>

                <div>
                    <label for="nc-cust-phone" class="mb-1 block text-xs font-medium text-white/75">
                        Nomor WhatsApp / HP <span class="text-rose-400">*</span>
                    </label>
                    <input
                        id="nc-cust-phone"
                        type="tel"
                        name="no_hp"
                        required
                        value="{{ old('no_hp') }}"
                        placeholder="08xxxxxxxxxx"
                        class="min-h-[44px] w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 text-sm text-white placeholder:text-white/35 focus:border-[#F59E0B]"
                    >
                </div>
            </div>

            {{-- Service Type: antar | ambil --}}
            <div class="space-y-3 border-t border-white/8 pt-4">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-white/50">Jenis Layanan</span>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_layanan" value="antar" class="peer sr-only" {{ old('jenis_layanan', 'antar') === 'antar' ? 'checked' : '' }}>
                        <span class="flex min-h-[44px] items-center justify-center rounded-xl border border-white/12 bg-[#0F0A07] px-3 text-xs font-semibold text-white/80 transition-colors peer-checked:border-[#F59E0B] peer-checked:bg-[#C2570C]/20 peer-checked:text-white">
                            Diantar
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_layanan" value="ambil" class="peer sr-only" {{ old('jenis_layanan') === 'ambil' ? 'checked' : '' }}>
                        <span class="flex min-h-[44px] items-center justify-center rounded-xl border border-white/12 bg-[#0F0A07] px-3 text-xs font-semibold text-white/80 transition-colors peer-checked:border-[#F59E0B] peer-checked:bg-[#C2570C]/20 peer-checked:text-white">
                            Ambil Sendiri
                        </span>
                    </label>
                </div>

                <div id="nc-delivery-fields" class="space-y-3">
                    @if ($zonas->isNotEmpty())
                        <div>
                            <label for="nc-zone-select" class="mb-1 block text-xs font-medium text-white/75">Zona Pengantaran</label>
                            <select
                                id="nc-zone-select"
                                name="id_zona"
                                class="min-h-[44px] w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 text-sm text-white focus:border-[#F59E0B]"
                            >
                                @foreach ($zonas as $z)
                                    <option
                                        value="{{ $z->id_zona }}"
                                        data-cost="{{ (float) $z->tarif }}"
                                        {{ (string) old('id_zona') === (string) $z->id_zona ? 'selected' : '' }}
                                    >
                                        {{ $z->nama }} ({{ $rp($z->tarif) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label for="nc-cust-address" class="mb-1 block text-xs font-medium text-white/75">
                            Alamat Pengantaran <span class="text-rose-400">*</span>
                        </label>
                        <textarea
                            id="nc-cust-address"
                            name="alamat"
                            rows="2"
                            maxlength="500"
                            placeholder="Nama jalan, nomor rumah, dan patokan"
                            class="w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 py-2.5 text-sm text-white placeholder:text-white/35 focus:border-[#F59E0B]"
                        >{{ old('alamat') }}</textarea>
                    </div>
                </div>

                <div>
                    <label for="nc-cust-notes" class="mb-1 block text-xs font-medium text-white/75">Catatan (Opsional)</label>
                    <input
                        id="nc-cust-notes"
                        type="text"
                        name="catatan"
                        maxlength="500"
                        value="{{ old('catatan') }}"
                        placeholder="Contoh: sambal dipisah"
                        class="min-h-[44px] w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 text-sm text-white placeholder:text-white/35 focus:border-[#F59E0B]"
                    >
                </div>
            </div>

            {{-- Summary Totals (Number Roll) --}}
            <div class="space-y-2 border-t border-white/10 pt-4 text-xs">
                <div class="flex items-center justify-between text-white/70">
                    <span>Subtotal</span>
                    <span id="nc-summary-subtotal" class="font-semibold text-white tabular-nums">Rp 0</span>
                </div>
                <div class="flex items-center justify-between text-white/70">
                    <span>Ongkir</span>
                    <span id="nc-summary-shipping" class="font-semibold text-white tabular-nums">Rp 0</span>
                </div>
                <div class="flex items-center justify-between border-t border-white/8 pt-2.5 text-base font-bold text-white">
                    <span>Total</span>
                    <span id="nc-summary-grand-total" class="text-[#F59E0B] tabular-nums">Rp 0</span>
                </div>
                <p id="nc-cart-notice" class="hidden pt-1 text-[11px] font-medium text-[#F59E0B]"></p>
            </div>

            {{-- Submit & Direct WhatsApp Buttons --}}
            <div class="space-y-2.5">
                <button
                    type="submit"
                    id="nc-submit-order-btn"
                    data-magnetic
                    @disabled(!$storeOpen)
                    class="nc-btn-gradient flex min-h-[48px] w-full items-center justify-center gap-2 rounded-2xl text-sm font-bold whitespace-nowrap shadow-xl shadow-[#C2570C]/30"
                >
                    <span>Buat Pesanan</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>

                <button
                    type="button"
                    id="nc-wa-order-btn"
                    @disabled(!$storeOpen)
                    class="nc-pressable flex min-h-[46px] w-full items-center justify-center gap-2 rounded-2xl border border-[#1FA855]/45 bg-[#1FA855]/15 px-4 text-xs font-bold text-emerald-300 transition-all hover:bg-[#1FA855] hover:text-white whitespace-nowrap disabled:cursor-not-allowed disabled:opacity-45"
                >
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                    </svg>
                    <span>Pesan dari WhatsApp</span>
                </button>
            </div>
        </form>
    </div>
</div>
