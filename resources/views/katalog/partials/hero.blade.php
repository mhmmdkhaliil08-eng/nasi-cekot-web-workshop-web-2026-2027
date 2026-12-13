{{-- Hero Scrollytelling Stage (Pinned Sticky Canvas + Full-Bleed Safety Fallback) --}}
@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $storeOpen = (bool) ($toko['buka'] ?? true);
    $bestSellers = $item->filter(fn ($m) => !isset($m['sisa']) || $m['sisa'] === null || $m['sisa'] > 0)->take(4)->values();
    if ($bestSellers->isEmpty()) {
        $bestSellers = $item->take(4)->values();
    }
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

{{-- Safety Skip Link near top --}}
<a id="nc-skip-link" href="#menu" class="nc-skip-link">
    <span class="whitespace-nowrap">Lewati animasi, langsung ke menu</span>
    <svg class="h-3.5 w-3.5 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
    </svg>
</a>

{{-- Static Hero Fallback (Full-bleed, centered plate with ambient glow, no tiny box) --}}
@if (empty($mobileFrames) && empty($desktopFrames))
<section id="nc-static-hero" class="nc-static-hero nc-anchor relative flex min-h-[92svh] w-full flex-col items-center justify-between overflow-hidden px-4 pt-24 pb-12 text-center">
    <div class="nc-ambient-glow" aria-hidden="true"></div>

    <div class="relative z-20 mx-auto flex max-w-3xl flex-col items-center">
        <span class="text-xs font-bold uppercase tracking-[0.24em] text-[#F59E0B]">Katalog Resmi</span>
        <h1 class="nc-display mt-2 text-5xl font-extrabold tracking-tight text-[#FAF5EE] sm:text-7xl lg:text-8xl">
            {{ mb_strtoupper($brandName) }}
        </h1>
        <p class="mt-3 max-w-lg text-sm leading-relaxed text-[#FAF5EE]/90 sm:text-base">
            Nasi pulen hangat dengan lauk suwir berbumbu rempah dan sambal khas, siap diantar atau ambil sendiri.
        </p>
    </div>

    {{-- Full-bleed Centered Plate Image with soft shadow --}}
    <div class="relative z-10 my-auto flex w-full max-w-3xl items-center justify-center py-4">
        <picture class="relative block w-full max-w-lg sm:max-w-xl">
            <source media="(min-width: 1024px)" srcset="{{ $staticHeroDesktop }}">
            <img
                src="{{ $staticHeroMobile }}"
                alt="{{ $brandName }}"
                width="1280"
                height="720"
                class="mx-auto h-auto max-h-[52svh] w-full object-contain drop-shadow-[0_24px_60px_rgba(0,0,0,0.85)] filter"
                fetchpriority="high"
            >
        </picture>
    </div>

    {{-- Action Buttons with whitespace-nowrap --}}
    <div class="relative z-20 flex flex-wrap items-center justify-center gap-3">
        <a href="#menu" data-magnetic class="nc-btn-gradient inline-flex min-h-[44px] items-center justify-center rounded-full px-7 text-sm font-bold shadow-xl shadow-[#C2570C]/30 whitespace-nowrap">
            Lihat Menu &amp; Pesan
        </a>
        <a href="#ongkir-jam-buka" class="nc-pressable inline-flex min-h-[44px] items-center justify-center rounded-full border border-white/15 bg-[#17100B] px-6 text-sm font-semibold text-white/85 hover:text-white whitespace-nowrap">
            Ongkir &amp; Jam Buka
        </a>
    </div>
</section>
@endif

{{-- Chapter-Based Scrollytelling Track (Native CSS sticky, ZERO scroll hijacking, 100vh per chapter) --}}
<section
    id="cerita"
    data-story-track
    class="nc-story-track nc-anchor relative"
    style="height: {{ count($chapters) * 100 }}vh;"
    aria-label="Cerita {{ $brandName }}"
>
    {{-- Accessible heading for screen readers --}}
    <h1 class="sr-only">{{ $brandName }} — Katalog Pesan Online</h1>

    {{-- Invisible Sentinels for Chapter Step Trigger (100vh each) --}}
    <div class="nc-sentinel-track pointer-events-none absolute inset-0 z-0" aria-hidden="true">
        @foreach ($chapters as $idx => $ch)
            <div
                data-chapter-sentinel="{{ $idx }}"
                class="nc-chapter-sentinel"
                style="height: 100vh;"
            ></div>
        @endforeach
    </div>

    <div id="nc-story-sticky" class="nc-story-sticky is-word-front">
        {{-- Soft ambient glow behind the plate (decorative) --}}
        <div class="nc-ambient-glow" aria-hidden="true"></div>

        {{-- Cinematic Scrim (Dual gradients top & bottom pinching toward center on description reveal) --}}
        <div id="nc-cinematic-scrim" class="nc-cinematic-scrim pointer-events-none" aria-hidden="true"></div>

        {{-- Giant Chapter Typography (Centered in upper dark area above the plate) --}}
        <div class="nc-word-layer" aria-live="polite">
            <div id="nc-giant-word-stage" class="nc-giant-word-stage"></div>
        </div>

        {{-- Bottom Dark Linear-Gradient Overlay for Crisp Contrast Over Plate Texture --}}
        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 z-30 h-44 sm:h-48"
            style="background: linear-gradient(to top, #0F0A07 0%, rgba(15, 10, 7, 0.88) 42%, rgba(15, 10, 7, 0.36) 72%, rgba(15, 10, 7, 0) 100%);"
            aria-hidden="true"
        ></div>

        {{-- Initial Scroll Hint ("Scroll ke bawah" + Bouncing Arrow, fades out on scroll) --}}
        <div
            id="nc-scroll-hint"
            class="nc-scroll-hint pointer-events-none absolute inset-x-0 bottom-[calc(env(safe-area-inset-bottom)+132px)] z-35 flex flex-col items-center justify-center gap-1.5"
            aria-hidden="true"
        >
            <span class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#EAEAEA]/80">Scroll ke bawah</span>
            <svg class="nc-scroll-arrow h-4 w-4 text-[#F59E0B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        {{-- Editorial Description Placed at Bottom (Max 2 lines, Regular #EAEAEA) --}}
        <div id="nc-chapter-meta" class="nc-chapter-meta pointer-events-none" aria-live="polite">
            <div class="px-4 pt-6 pb-3">
                <p id="nc-chapter-copy" class="nc-chapter-copy mx-auto max-w-xl line-clamp-2 text-center text-[15px] font-normal leading-relaxed text-[#EAEAEA] sm:text-base">
                    {{ $chapters[0]['copy'] ?? '' }}
                </p>
            </div>
        </div>

        {{-- Pinned Image Sequence Canvas (Retina DPR, HD Smoothing) --}}
        <div id="nc-canvas-layer" class="nc-canvas-layer" aria-hidden="true">
            <canvas id="nc-frame-canvas" class="nc-frame-canvas"></canvas>
        </div>

        {{-- Floating Parallax Particles (crumbs, droplets, steam) --}}
        <div id="nc-particles-layer" class="nc-particles-layer" aria-hidden="true"></div>

        {{-- Final Chapter "PILIH": 3–4 real menu items floating around plate with 3D tilt --}}
        @if ($bestSellers->isNotEmpty())
            <div id="nc-pilih-stage" class="nc-pilih-stage">
                <div class="nc-pilih-grid">
                    @foreach ($bestSellers as $m)
                        @php
                            $habis = isset($m['sisa']) && $m['sisa'] !== null && $m['sisa'] <= 0;
                        @endphp
                        <article class="nc-tilt-card flex flex-col justify-between gap-2.5 rounded-2xl border border-white/15 bg-[#17100B]/95 p-3 text-left shadow-[inset_0_1px_0_rgba(255,255,255,0.08),0_20px_44px_rgba(0,0,0,0.65)] backdrop-blur-md">
                            <div class="flex items-center gap-3">
                                <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-white/10 bg-[#201610] sm:h-14 sm:w-14">
                                    @if (!empty($m['foto']))
                                        <img src="{{ $m['foto'] }}" alt="{{ $m['nama'] }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <div class="nc-display flex h-full w-full items-center justify-center text-lg font-extrabold text-[#F59E0B]">
                                            {{ mb_strtoupper(mb_substr($m['nama'], 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="nc-display truncate text-sm font-bold text-white">{{ $m['nama'] }}</h3>
                                    <p class="mt-0.5 text-xs font-extrabold text-[#F59E0B] tabular-nums sm:text-sm">{{ $rp($m['harga']) }}</p>
                                    @if ($habis)
                                        <span class="text-[10px] font-semibold text-rose-400 whitespace-nowrap">Habis hari ini</span>
                                    @elseif (isset($m['sisa']) && $m['sisa'] !== null)
                                        <span class="text-[10px] font-medium text-white/60 whitespace-nowrap">Sisa {{ $m['sisa'] }} porsi</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-end" data-cart-control="{{ $m['id'] }}">
                                <button
                                    type="button"
                                    data-cart-add
                                    @disabled(!$storeOpen || $habis)
                                    class="nc-btn-gradient inline-flex min-h-[44px] w-full items-center justify-center rounded-xl px-3.5 text-xs font-bold shadow-md shadow-[#C2570C]/30 whitespace-nowrap disabled:cursor-not-allowed disabled:opacity-40"
                                >
                                    {{ $habis ? 'Habis' : '+ Tambah' }}
                                </button>
                                <div data-cart-stepper class="hidden w-full items-center justify-between rounded-xl border border-white/15 bg-[#0F0A07] p-1">
                                    <button type="button" data-cart-dec class="nc-pressable inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-lg bg-[#17100B] text-sm font-bold text-white hover:bg-[#C2570C]" aria-label="Kurangi {{ $m['nama'] }}">−</button>
                                    <span data-cart-qty class="text-xs font-bold text-white tabular-nums">0</span>
                                    <button type="button" data-cart-inc class="nc-pressable inline-flex min-h-[36px] min-w-[36px] items-center justify-center rounded-lg bg-[#17100B] text-sm font-bold text-white hover:bg-[#C2570C]" aria-label="Tambah {{ $m['nama'] }}">+</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Minimalist Centered Arrow Controls (↑ / ↓) Above Slim Progress Bar --}}
        <div class="pointer-events-none absolute inset-x-0 bottom-[calc(env(safe-area-inset-bottom)+14px)] z-40 flex justify-center px-4">
            <div class="pointer-events-auto inline-flex items-center gap-1 rounded-full border border-white/15 bg-[#17100B]/75 px-1.5 py-0.5 backdrop-blur-md shadow-lg shadow-black/45">
                <button
                    id="nc-step-prev"
                    type="button"
                    aria-label="Bab sebelumnya"
                    class="nc-pressable inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/10 hover:text-white disabled:cursor-not-allowed disabled:opacity-30"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                    </svg>
                </button>
                <span id="nc-stepper-indicator" class="min-w-[52px] text-center text-[11px] font-bold tracking-widest text-[#F59E0B] tabular-nums select-none">
                    01 / 0{{ count($chapters) }}
                </span>
                <button
                    id="nc-step-next"
                    type="button"
                    aria-label="Bab berikutnya"
                    class="nc-pressable inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full text-white/80 transition-colors hover:bg-white/10 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Slim Gradient Progress Line at Bottom Edge --}}
        <div class="nc-progress-track" aria-hidden="true">
            <div id="nc-progress-fill" class="nc-progress-fill"></div>
        </div>
    </div>
</section>
