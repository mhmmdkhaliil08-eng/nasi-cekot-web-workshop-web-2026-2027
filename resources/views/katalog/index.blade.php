@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $brandUpper = mb_strtoupper($brandName);
    $adaGalat = session('error') || (isset($errors) && $errors->any());

    // Helper: collect sorted WebP frames from a public directory
    $scanFrames = function (string $relDir): array {
        $abs = public_path($relDir);
        if (!is_dir($abs)) {
            return [];
        }
        $files = glob($abs . '/*.webp') ?: [];
        natsort($files);
        return array_values(array_map(fn ($f) => asset($relDir . '/' . basename($f)) . '?v=' . filemtime($f), $files));
    };

    // Detect Mode A (public/images/frames/chapter-1..5) vs Mode B (fallback single sequence)
    $chapterMobileSets = [];
    $chapterDesktopSets = [];
    $modeA = true;
    for ($c = 1; $c <= 5; $c++) {
        $mob = $scanFrames("images/frames/chapter-{$c}/mobile");
        if (empty($mob)) {
            $mob = $scanFrames("images/frames/chapter-{$c}");
        }
        $desk = $scanFrames("images/frames/chapter-{$c}/desktop");
        if (empty($mob)) {
            $modeA = false;
            break;
        }
        $chapterMobileSets[$c] = $mob;
        $chapterDesktopSets[$c] = !empty($desk) ? $desk : $mob;
    }

    $mobileFrames = [];
    $desktopFrames = [];
    $chapters = [];

    if ($modeA) {
        // MODE A: 5 chapter folders played back to back across 6 chapters
        // NASI CEKOT, BUMBU, SUWIR, TABUR, SAJI, PILIH
        $offsets = [];
        $cursor = 0;
        for ($c = 1; $c <= 5; $c++) {
            $count = count($chapterMobileSets[$c]);
            $offsets[$c] = ['start' => $cursor, 'end' => $cursor + $count - 1, 'count' => $count];
            $mobileFrames = array_merge($mobileFrames, $chapterMobileSets[$c]);
            $desktopFrames = array_merge($desktopFrames, $chapterDesktopSets[$c]);
            $cursor += $count;
        }

        // Split chapter-1 gently between opening NASI CEKOT (intro) and BUMBU (spice drop)
        $c1Start = $offsets[1]['start'];
        $c1Mid = $c1Start + (int) floor($offsets[1]['count'] * 0.35);
        $c1End = $offsets[1]['end'];

        $chapters = [
            [
                'word'      => $brandUpper,
                'step'      => '01',
                'label'     => '01 / ' . $brandUpper,
                'copy'      => 'Nasi pulen hangat dikukus matang, lembut dan siap menyatu dengan lauk gurih.',
                'start'     => $c1Start,
                'end'       => max($c1Start, $c1Mid - 1),
                'depth'     => 'front',
                'isFinal'   => false,
            ],
            [
                'word'      => 'BUMBU',
                'step'      => '02',
                'label'     => '02 / BUMBU',
                'copy'      => 'Sambal cekot pedas segar dari cabai rawit, bawang, dan rempah tumis gurih.',
                'start'     => $c1Mid,
                'end'       => $c1End,
                'depth'     => 'behind',
                'isFinal'   => false,
            ],
            [
                'word'      => 'SUWIR',
                'step'      => '03',
                'label'     => '03 / SUWIR',
                'copy'      => 'Ayam segar diungkep bumbu kuning hingga empuk lalu disuwir di atas nasi hangat.',
                'start'     => $offsets[2]['start'],
                'end'       => $offsets[2]['end'],
                'depth'     => 'front',
                'isFinal'   => false,
            ],
            [
                'word'      => 'TABUR',
                'step'      => '04',
                'label'     => '04 / TABUR',
                'copy'      => 'Taburan bawang goreng renyah dan cabai segar memberi kriuk di tiap suapan.',
                'start'     => $offsets[3]['start'],
                'end'       => $offsets[3]['end'],
                'depth'     => 'behind',
                'isFinal'   => false,
            ],
            [
                'word'      => 'SAJI',
                'step'      => '05',
                'label'     => '05 / SAJI',
                'copy'      => 'Disajikan hangat beralas daun pisang untuk menjaga aroma dan kelezatan porsi.',
                'start'     => $offsets[4]['start'],
                'end'       => $offsets[4]['end'],
                'depth'     => 'behind',
                'isFinal'   => false,
            ],
            [
                'word'      => 'PILIH',
                'step'      => '06',
                'label'     => '06 / PILIH',
                'copy'      => 'Pilih varian Nasi Cekot favoritmu, siap diantar hangat atau diambil langsung.',
                'start'     => $offsets[5]['start'],
                'end'       => $offsets[5]['end'],
                'depth'     => 'front',
                'isFinal'   => true,
            ],
        ];
    } else {
        // MODE B (Fallback): single sequence in public/images/frames-mobile & frames-desktop
        // (also checks legacy public/katalog/frames-mobile & frames-desktop if present)
        $mobileFrames = $scanFrames('images/frames-mobile');
        if (empty($mobileFrames)) {
            $mobileFrames = $scanFrames('katalog/frames-mobile');
        }
        $desktopFrames = $scanFrames('images/frames-desktop');
        if (empty($desktopFrames)) {
            $desktopFrames = $scanFrames('katalog/frames-desktop');
        }
        if (empty($desktopFrames)) {
            $desktopFrames = $mobileFrames;
        }

        $total = count($mobileFrames);
        $last = max(0, $total - 1);
        $at = fn (float $p) => (int) round($last * $p);

        $chapters = [
            [
                'word'    => $brandUpper,
                'label'   => '01 / ' . $brandUpper,
                'copy'    => 'Nasi pulen hangat dikukus matang, lembut dan siap menyatu dengan lauk gurih.',
                'start'   => 0,
                'end'     => $at(0.20),
                'depth'   => 'front',
                'isFinal' => false,
            ],
            [
                'word'    => 'BAHAN',
                'label'   => '02 / BAHAN',
                'copy'    => 'Ayam segar diungkep bumbu kuning hingga empuk lalu disuwir di atas nasi hangat.',
                'start'   => $at(0.20),
                'end'     => $at(0.45),
                'depth'   => 'behind',
                'isFinal' => false,
            ],
            [
                'word'    => 'BUMBU',
                'label'   => '03 / BUMBU',
                'copy'    => 'Sambal cekot pedas segar dari cabai rawit, bawang, dan rempah tumis gurih.',
                'start'   => $at(0.45),
                'end'     => $at(0.68),
                'depth'   => 'behind',
                'isFinal' => false,
            ],
            [
                'word'    => 'SAJI',
                'label'   => '04 / SAJI',
                'copy'    => 'Disajikan hangat beralas daun pisang untuk menjaga aroma dan kelezatan porsi.',
                'start'   => $at(0.68),
                'end'     => $at(0.86),
                'depth'   => 'front',
                'isFinal' => false,
            ],
            [
                'word'    => 'PILIH',
                'label'   => '05 / PILIH',
                'copy'    => 'Pilih varian Nasi Cekot favoritmu, siap diantar hangat atau diambil langsung.',
                'start'   => $at(0.86),
                'end'     => $last,
                'depth'   => 'front',
                'isFinal' => true,
            ],
        ];
    }

    $firstMobileFrame = $mobileFrames[0] ?? asset('images/hero-static-mobile.webp');
    $firstDesktopFrame = $desktopFrames[0] ?? asset('images/hero-static-desktop.webp');

    $staticHeroMobile = file_exists(public_path('images/hero-static-mobile.webp'))
        ? asset('images/hero-static-mobile.webp')
        : (file_exists(public_path('katalog/hero-fallback.webp')) ? asset('katalog/hero-fallback.webp') : $firstMobileFrame);

    $staticHeroDesktop = file_exists(public_path('images/hero-static-desktop.webp'))
        ? asset('images/hero-static-desktop.webp')
        : $staticHeroMobile;

    $ogImage = file_exists(public_path('images/og-image.jpg'))
        ? asset('images/og-image.jpg')
        : asset('katalog/og.jpg');

    $scrollerConfig = [
        'mode'          => $modeA ? 'A' : 'B',
        'chapters'      => $chapters,
        'mobileFrames'  => $mobileFrames,
        'desktopFrames' => $desktopFrames,
        'hasDesktop'    => !empty($desktopFrames),
    ];

    $cartConfig = [
        'items'           => $item->values()->all(),
        'brandName'       => $brandName,
        'waNumber'        => $wa !== '' ? $wa : '6281360393271',
        'storeOpen'       => (bool) ($toko['buka'] ?? true),
        'storeCloseMsg'   => $toko['pesan'] ?? 'Toko saat ini sedang tutup.',
        'minOrder'        => (float) ($minimum ?? 0),
        'freeShipMin'     => (float) ($gratisMin ?? 0),
        'defaultShipping' => (float) ($ongkirDefault ?? 0),
        'hasServerErrors' => (bool) $adaGalat,
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $brandName }} — Katalog &amp; Pesan Online</title>
    <meta name="description" content="Pesan {{ $brandName }} online: nasi hangat, ayam suwir berbumbu, dan sambal khas. Bisa diantar atau ambil sendiri.">
    <meta name="theme-color" content="#0F0A07">

    {{-- Open Graph / WhatsApp Preview (1200x630) --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $brandName }} — Katalog &amp; Pesan Online">
    <meta property="og:description" content="Pesan {{ $brandName }} online: nasi hangat, ayam suwir berbumbu, dan sambal khas. Bisa diantar atau ambil sendiri.">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $brandName }} — Katalog &amp; Pesan Online">
    <meta name="twitter:description" content="Pesan {{ $brandName }} online dengan mudah. Bisa diantar atau ambil sendiri.">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Preload First Frame for Instant LCP (< 2.5s on mobile) --}}
    @if (!empty($mobileFrames[0]))
        <link rel="preload" as="image" href="{{ $firstMobileFrame }}" media="(max-width: 1023px)" fetchpriority="high">
    @endif
    @if (!empty($desktopFrames[0]))
        <link rel="preload" as="image" href="{{ $firstDesktopFrame }}" media="(min-width: 1024px)" fetchpriority="high">
    @endif

    {{-- Display & Body Fonts (Fraunces + Inter) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,SOFT,WONK,wght@9..144,50,1,700..900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind + Katalog CSS & JS strictly through Vite (NO Tailwind CDN) --}}
    @vite([
        'resources/css/app.css',
        'resources/css/katalog.css',
        'resources/js/katalog-scroller.js',
        'resources/js/katalog-cart.js',
    ])
</head>
<body class="nc-body bg-[#0F0A07] text-white/65 antialiased selection:bg-[#C2570C] selection:text-white">
    {{-- 3% Film Grain Decorative Overlay (CSS/SVG noise, pointer-events: none) --}}
    <div class="nc-film-grain" aria-hidden="true"></div>

    {{-- 1. Navbar --}}
    @include('katalog.partials.navbar')

    {{-- Main Content --}}
    <main id="main-content">
        {{-- 2. Scrollytelling Hero & Static Fallback --}}
        @include('katalog.partials.hero')

        {{-- 3. Menu Grid --}}
        @include('katalog.partials.menu')

        {{-- 4. Cara Pesan, Ongkir & Jam Buka, Lokasi --}}
        @include('katalog.partials.info')
    </main>

    {{-- 5. Footer & Floating WhatsApp --}}
    @include('katalog.partials.footer')

    {{-- 6. Floating Cart Bar & Cart Drawer --}}
    @include('katalog.partials.cart-drawer')

    {{-- Data Payloads for Single Scroller JS & Single Cart JS --}}
    <script type="application/json" id="nc-scroller-config">@json($scrollerConfig)</script>
    <script type="application/json" id="nc-cart-config">@json($cartConfig)</script>
</body>
</html>
