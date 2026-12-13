<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') - Nasi Cekot</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f5f2] text-[#2b2118] antialiased">

@php
    // Jumlah pesanan yang menunggu konfirmasi (lencana di sidebar)
    try {
        $pesananBaru = \App\Models\Pesanan::where('status', 'menunggu_konfirmasi')->count();
    } catch (\Throwable $e) {
        $pesananBaru = 0;
    }
    $navAktif   = 'bg-gradient-to-r from-[#c2570c] to-[#d96b1f] text-white shadow-sm shadow-black/20';
    $navBiasa   = 'text-[#e8d9c0] hover:bg-white/10 hover:text-white';

    // Status buka/tutup toko (chip di sidebar & top bar)
    try {
        $tokoStatus = \App\Services\Toko::status();
    } catch (\Throwable $e) {
        $tokoStatus = null;
    }

    $penggunaLogin = auth()->user();
    $adalahAdmin = $penggunaLogin?->isAdmin() ?? false;
    $inisialNama = mb_strtoupper(mb_substr(trim((string) ($penggunaLogin?->nama ?? 'NC')), 0, 1));
    $tanggalSekarang = now('Asia/Jakarta')->locale('id')->translatedFormat('l, d M Y');

    $navGroups = [
        [
            'title' => 'Operasional',
            'items' => [
                ['label' => 'Dashboard',    'route' => 'dashboard.index',  'match' => 'dashboard.*',     'adminOnly' => true,  'icon' => 'M3 12l9-9 9 9M5 10v10h14V10', 'badge' => 0],
                ['label' => 'Pesanan',      'route' => 'pesanans.index',   'match' => 'pesanans.*',      'adminOnly' => false, 'icon' => 'M9 5h10a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1h2m2-2h4a1 1 0 011 1v2H8V4a1 1 0 011-1zm-1 9h8M8 16h5', 'badge' => $pesananBaru, 'badgeId' => 'badge-pesanan'],
                ['label' => 'Kuota Harian', 'route' => 'kuota.index',      'match' => 'kuota.*',         'adminOnly' => false, 'icon' => 'M9 12l2 2 4-4M7 3h10l2 3v13a2 2 0 01-2 2H7a2 2 0 01-2-2V6l2-3z', 'badge' => 0],
            ],
        ],
        [
            'title' => 'Katalog & Bahan',
            'items' => [
                ['label' => 'Kelola Menu',  'route' => 'menus.index',      'match' => 'menus.*',         'adminOnly' => true,  'icon' => 'M4 6h16M4 12h16M4 18h10', 'badge' => 0],
                ['label' => 'HPP & Bahan',  'route' => 'hpp.index',        'match' => ['hpp.*', 'bahans.*'], 'adminOnly' => true, 'icon' => 'M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-5 5a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z', 'badge' => 0],
            ],
        ],
        [
            'title' => 'Keuangan',
            'items' => [
                ['label' => 'Penjualan',    'route' => 'penjualans.index', 'match' => 'penjualans.*',    'adminOnly' => true,  'icon' => 'M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8V6m0 10v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z', 'badge' => 0],
                ['label' => 'Pengeluaran',  'route' => 'pengeluarans.index','match' => 'pengeluarans.*', 'adminOnly' => true,  'icon' => 'M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm13 5h2', 'badge' => 0],
                ['label' => 'Rekap',        'route' => 'rekap.index',      'match' => 'rekap.*',         'adminOnly' => true,  'icon' => 'M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z', 'badge' => 0],
            ],
        ],
        [
            'title' => 'Sistem',
            'items' => [
                ['label' => 'Pengaturan',   'route' => 'pengaturan.index', 'match' => 'pengaturan.*',    'adminOnly' => true,  'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'badge' => 0],
                ['label' => 'Pengguna',     'route' => 'users.index',      'match' => 'users.*',         'adminOnly' => true,  'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0', 'badge' => 0],
                ['label' => 'Audit Log',    'route' => 'audit-logs.index', 'match' => 'audit-logs.*',    'adminOnly' => true,  'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'badge' => 0],
            ],
        ],
    ];
@endphp

<div class="min-h-screen lg:flex">

    {{-- Overlay (mobile) --}}
    <div id="overlay" class="fixed inset-0 z-30 bg-black/50 backdrop-blur-[1px] hidden lg:hidden" onclick="toggleSidebar()"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-[264px] flex flex-col bg-gradient-to-b from-[#2b2118] to-[#211912] text-[#f5e9d6] border-r border-white/5 transform -translate-x-full transition-transform duration-200 lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">

        {{-- Brand header --}}
        <div class="px-5 py-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#c2570c] to-[#e0822d] flex items-center justify-center text-white font-bold text-base shadow-md shadow-black/25 shrink-0">
                    NC
                </div>
                <div class="min-w-0">
                    <div class="text-base font-bold text-white leading-tight tracking-tight">Nasi Cekot</div>
                    <div class="text-xs text-[#d9c4a3] mt-0.5">{{ $adalahAdmin ? 'Panel Admin' : 'Panel Sales' }}</div>
                </div>
            </div>

            @if ($tokoStatus)
                <div class="mt-3.5 lg:hidden">
                    @if ($adalahAdmin)
                        <a href="{{ route('pengaturan.index') }}" class="inline-flex items-center gap-2 text-xs rounded-full bg-white/10 hover:bg-white/15 px-3 py-1.5 transition">
                            <span class="w-2 h-2 rounded-full {{ $tokoStatus['buka'] ? 'bg-green-400' : 'bg-red-400' }}"></span>
                            {{ $tokoStatus['info'] }}
                        </a>
                    @else
                        <div class="inline-flex items-center gap-2 text-xs rounded-full bg-white/10 px-3 py-1.5">
                            <span class="w-2 h-2 rounded-full {{ $tokoStatus['buka'] ? 'bg-green-400' : 'bg-red-400' }}"></span>
                            {{ $tokoStatus['info'] }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Navigasi terkelompok --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
            @foreach ($navGroups as $group)
                @php
                    $visibleItems = collect($group['items'])->filter(fn ($item) => empty($item['adminOnly']) || $adalahAdmin);
                @endphp
                @if ($visibleItems->isEmpty())
                    @continue
                @endif

                <div>
                    <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-[#9c8a72]">
                        {{ $group['title'] }}
                    </div>
                    <div class="space-y-1">
                        @foreach ($visibleItems as $item)
                            @php $aktif = request()->routeIs(...(array) $item['match']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between h-10 px-3 rounded-xl font-medium transition {{ $aktif ? $navAktif : $navBiasa }}">
                                <span class="flex items-center gap-3 min-w-0">
                                    <svg class="w-[18px] h-[18px] shrink-0 {{ $aktif ? 'text-white' : 'text-[#c9b496]' }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </span>
                                @if (! empty($item['badgeId']) || $item['badge'] > 0)
                                    <span @if (! empty($item['badgeId'])) id="{{ $item['badgeId'] }}" @endif
                                          class="text-[11px] leading-none font-bold bg-amber-400 text-[#2b2118] px-2 py-1 rounded-full {{ $item['badge'] > 0 ? '' : 'hidden' }}">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Footer kontrol & akun --}}
        <div class="px-3 py-3.5 border-t border-white/10 space-y-1.5 text-sm bg-black/10">
            <button type="button" id="btn-suara"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl hover:bg-white/10 transition text-left text-xs">
                <span class="flex items-center gap-2 text-[#e8d9c0]">
                    <svg class="w-4 h-4 text-[#c9b496]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM15.54 8.46a5 5 0 010 7.07"/></svg>
                    Suara pesanan baru
                </span>
                <span id="status-suara" class="text-xs font-semibold">Nyala</span>
            </button>

            <button type="button" id="btn-notif-browser"
                    class="hidden w-full px-3 py-2 rounded-xl hover:bg-white/10 transition text-left text-xs text-amber-300">
                Aktifkan pemberitahuan browser
            </button>

            @if ($penggunaLogin)
                <div class="flex items-center justify-between gap-2 px-2.5 py-2 mt-1 rounded-xl bg-white/5 border border-white/10">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#c2570c]/30 border border-[#c2570c]/50 flex items-center justify-center text-xs font-bold text-amber-200 shrink-0">
                            {{ $inisialNama }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white truncate">{{ $penggunaLogin->nama }}</div>
                            <span class="inline-block text-[10px] font-semibold uppercase tracking-wide {{ $adalahAdmin ? 'text-purple-200' : 'text-blue-200' }}">
                                {{ \App\Models\User::ROLE[$penggunaLogin->role] ?? $penggunaLogin->role }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="p-2 rounded-lg text-red-300 hover:bg-red-500/20 hover:text-red-200 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                        </button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-red-300 hover:bg-red-500/15 hover:text-red-200 transition text-left">
                        Keluar
                    </button>
                </form>
            @endif
        </div>
    </aside>

    {{-- KONTEN --}}
    <div class="flex-1 min-w-0 flex flex-col">

        {{-- Top bar (mobile + desktop) --}}
        <header class="sticky top-0 z-20 flex items-center justify-between gap-3 bg-[#f7f5f2]/90 backdrop-blur-md border-b border-[#e8dfd2] px-4 sm:px-6 lg:px-8 h-14">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()" aria-label="Buka menu"
                        class="lg:hidden p-2 -ml-2 rounded-xl hover:bg-[#ebe3d5] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <div class="font-semibold text-sm sm:text-base truncate">@yield('title', 'Panel')</div>
                </div>
                <span class="hidden md:inline-block text-xs text-[#9c8a72] pl-3 border-l border-[#e0d5c3]">
                    {{ $tanggalSekarang }}
                </span>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if ($tokoStatus)
                    @if ($adalahAdmin)
                        <a href="{{ route('pengaturan.index') }}"
                           class="hidden sm:inline-flex items-center gap-2 text-xs font-medium rounded-full bg-white border border-[#e8dfd2] hover:border-[#d5c5af] px-3 py-1.5 shadow-2xs transition">
                            <span class="w-2 h-2 rounded-full {{ $tokoStatus['buka'] ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            <span class="text-[#2b2118]">{{ $tokoStatus['info'] }}</span>
                        </a>
                    @else
                        <div class="hidden sm:inline-flex items-center gap-2 text-xs font-medium rounded-full bg-white border border-[#e8dfd2] px-3 py-1.5 shadow-2xs">
                            <span class="w-2 h-2 rounded-full {{ $tokoStatus['buka'] ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            <span class="text-[#2b2118]">{{ $tokoStatus['info'] }}</span>
                        </div>
                    @endif
                @endif

                <a href="{{ route('pesanans.create') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-[#c2570c] hover:bg-[#a84a0a] text-white text-xs font-semibold px-3 py-1.5 shadow-2xs transition">
                    <span>+ Pesanan</span>
                </a>

                <a href="{{ url('/') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-white hover:bg-[#faf6ef] border border-[#e0d5c3] text-xs font-semibold text-[#2b2118] px-3 py-1.5 shadow-2xs transition">
                    <span>Katalog</span>
                    <span class="text-[#7a6a58]">&nearr;</span>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>
</div>

{{-- Toast Flash Notification --}}
@if (session('success') || session('error'))
    <div id="flash-toast-stack" class="fixed top-4 right-4 z-50 w-80 max-w-[calc(100vw-2rem)] space-y-2">
        @if (session('success'))
            <div data-flash-toast class="flex items-start gap-3 rounded-2xl border border-green-200 bg-white text-green-900 shadow-lg shadow-black/10 px-4 py-3 text-sm transition duration-300">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
                <div class="flex-1 font-medium">{{ session('success') }}</div>
                <button type="button" onclick="this.closest('[data-flash-toast]').remove()" class="text-[#9c8a72] hover:text-[#2b2118] text-xs leading-none p-1">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div data-flash-toast class="flex items-start gap-3 rounded-2xl border border-red-200 bg-white text-red-900 shadow-lg shadow-black/10 px-4 py-3 text-sm transition duration-300">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </span>
                <div class="flex-1 font-medium">{{ session('error') }}</div>
                <button type="button" onclick="this.closest('[data-flash-toast]').remove()" class="text-[#9c8a72] hover:text-[#2b2118] text-xs leading-none p-1">&times;</button>
            </div>
        @endif
    </div>
    <script>
        setTimeout(function () {
            document.querySelectorAll('[data-flash-toast]').forEach(function (el) {
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 300);
            });
        }, 5000);
    </script>
@endif

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('overlay').classList.toggle('hidden');
    }
</script>
<div id="notif-toast" class="fixed top-4 right-4 z-50 w-80 max-w-[calc(100vw-2rem)] space-y-2"></div>

<script>
    // Pemeriksaan pesanan baru setiap 15 detik: bunyi, popup, lencana sidebar, judul tab
    (function () {
        var URL_CEK = "{{ route('notifikasi.pesanan') }}";
        var K_ID = 'nc_notif_terakhir';
        var K_SUARA = 'nc_notif_suara';
        var JEDA = 15000;
        var judulAsli = document.title;
        var audioCtx = null;

        function suaraAktif() {
            try { return localStorage.getItem(K_SUARA) !== 'mati'; } catch (e) { return true; }
        }

        function siapkanAudio() {
            try {
                var AC = window.AudioContext || window.webkitAudioContext;
                if (!AC) { return; }
                audioCtx = audioCtx || new AC();
                if (audioCtx.state === 'suspended') { audioCtx.resume(); }
            } catch (e) {}
        }

        // Browser hanya mengizinkan suara setelah pengguna menekan sesuatu di halaman
        ['click', 'keydown', 'touchstart'].forEach(function (nama) {
            document.addEventListener(nama, siapkanAudio, { once: true });
        });

        function bunyi() {
            if (!suaraAktif() || !audioCtx) { return; }
            try {
                [880, 660, 880].forEach(function (frek, i) {
                    var osc = audioCtx.createOscillator();
                    var gain = audioCtx.createGain();
                    var mulai = audioCtx.currentTime + i * 0.22;
                    osc.type = 'sine';
                    osc.frequency.value = frek;
                    gain.gain.setValueAtTime(0.0001, mulai);
                    gain.gain.exponentialRampToValueAtTime(0.25, mulai + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, mulai + 0.2);
                    osc.connect(gain);
                    gain.connect(audioCtx.destination);
                    osc.start(mulai);
                    osc.stop(mulai + 0.22);
                });
            } catch (e) {}
        }

        function aman(teks) {
            var d = document.createElement('div');
            d.textContent = teks;
            return d.innerHTML;
        }

        function toast(p) {
            var wadah = document.getElementById('notif-toast');
            var el = document.createElement('a');
            el.href = p.url;
            el.className = 'block rounded-xl border border-amber-300 bg-amber-50 text-[#2b2118] shadow-lg px-4 py-3 hover:bg-amber-100 transition';
            el.innerHTML = '<div class="text-xs font-bold uppercase tracking-wide text-amber-800">Pesanan baru</div>'
                + '<div class="font-semibold">' + aman(p.kode) + '</div>'
                + '<div class="text-sm">' + aman(p.nama) + ' &middot; ' + aman(p.total) + '</div>';
            wadah.appendChild(el);
            setTimeout(function () { el.remove(); }, 12000);
        }

        function notifBrowser(p) {
            if (!('Notification' in window) || Notification.permission !== 'granted') { return; }
            try {
                var n = new Notification('Pesanan baru ' + p.kode, { body: p.nama + ' - ' + p.total });
                n.onclick = function () { window.focus(); window.location.href = p.url; };
            } catch (e) {}
        }

        function tampilkanJumlah(n) {
            var badge = document.getElementById('badge-pesanan');
            if (badge) {
                badge.textContent = n;
                badge.classList.toggle('hidden', n <= 0);
            }
            document.title = n > 0 ? '(' + n + ') ' + judulAsli : judulAsli;
        }

        function cek() {
            var terakhir = null;
            try { terakhir = localStorage.getItem(K_ID); } catch (e) {}
            var url = URL_CEK + (terakhir !== null ? '?setelah=' + encodeURIComponent(terakhir) : '');

            fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (d) {
                    if (!d) { return; }
                    tampilkanJumlah(d.menunggu);

                    // Pemeriksaan pertama hanya mencatat posisi terakhir, tanpa membunyikan pesanan lama
                    if (terakhir !== null && d.baru && d.baru.length) {
                        d.baru.forEach(function (p) { toast(p); notifBrowser(p); });
                        bunyi();
                    }

                    var baru = Math.max(parseInt(d.maks_id, 10) || 0, parseInt(terakhir, 10) || 0);
                    try { localStorage.setItem(K_ID, String(baru)); } catch (e) {}
                })
                .catch(function () {});
        }

        var btnSuara = document.getElementById('btn-suara');
        var statusSuara = document.getElementById('status-suara');

        function tampilSuara() {
            statusSuara.textContent = suaraAktif() ? 'Nyala' : 'Mati';
            statusSuara.className = 'text-xs font-semibold ' + (suaraAktif() ? 'text-green-400' : 'text-[#9c8a72]');
        }

        btnSuara.addEventListener('click', function () {
            try { localStorage.setItem(K_SUARA, suaraAktif() ? 'mati' : 'nyala'); } catch (e) {}
            siapkanAudio();
            tampilSuara();
            if (suaraAktif()) { bunyi(); }
        });
        tampilSuara();

        var btnBrowser = document.getElementById('btn-notif-browser');
        if ('Notification' in window && Notification.permission === 'default') {
            btnBrowser.classList.remove('hidden');
            btnBrowser.addEventListener('click', function () {
                Notification.requestPermission().then(function () { btnBrowser.classList.add('hidden'); });
            });
        }

        cek();
        setInterval(cek, JEDA);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) { cek(); } });
    })();
</script>
@stack('scripts')
</body>
</html>
