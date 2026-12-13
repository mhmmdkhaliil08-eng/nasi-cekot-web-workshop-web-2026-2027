@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $storeOpen = (bool) ($toko['buka'] ?? true);
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $katalogUrl = route('katalog.index');

    $kodeValue = old('kode_pesanan', $kode ?? '');
    $hpValue = old('no_hp', $noHp ?? '');

    $statusBadge = [
        'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'cls' => 'border-amber-500/40 bg-amber-500/15 text-[#F59E0B]'],
        'menuggu_konfirmasi'  => ['label' => 'Menunggu Konfirmasi', 'cls' => 'border-amber-500/40 bg-amber-500/15 text-[#F59E0B]'],
        'dikonfirmasi'        => ['label' => 'Dikonfirmasi', 'cls' => 'border-sky-500/40 bg-sky-500/15 text-sky-300'],
        'diproses'            => ['label' => 'Sedang Diproses', 'cls' => 'border-orange-500/40 bg-orange-500/15 text-orange-300'],
        'diantar'             => ['label' => 'Sedang Diantar', 'cls' => 'border-indigo-500/40 bg-indigo-500/15 text-indigo-300'],
        'selesai'             => ['label' => 'Selesai', 'cls' => 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300'],
        'dibatalkan'          => ['label' => 'Dibatalkan', 'cls' => 'border-rose-500/40 bg-rose-500/15 text-rose-300'],
    ];

    $statusNormal = $pesanan?->status === 'menuggu_konfirmasi' ? 'menunggu_konfirmasi' : ($pesanan?->status ?? '');
    $isAmbil = ($pesanan?->jenis_layanan ?? 'antar') === 'ambil';
    if ($isAmbil && $statusNormal === 'diantar') {
        $statusBadge['diantar']['label'] = 'Siap Diambil';
    }

    $alur = [
        ['key' => 'menunggu_konfirmasi', 'label' => 'Menunggu Konfirmasi'],
        ['key' => 'dikonfirmasi', 'label' => 'Dikonfirmasi'],
        ['key' => 'diproses', 'label' => 'Diproses Dapur'],
        ['key' => 'diantar', 'label' => $isAmbil ? 'Siap Diambil' : 'Dalam Pengantaran'],
        ['key' => 'selesai', 'label' => 'Selesai'],
    ];

    $posisiStatus = array_search($statusNormal, array_column($alur, 'key'), true);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0F0A07">
    <title>Lacak Pesanan — {{ $brandName }}</title>
    <meta name="description" content="Lacak status pesanan {{ $brandName }} dengan kode pesanan dan nomor telepon.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700..800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/katalog.css'])
</head>
<body class="nc-body min-h-svh bg-[#0F0A07] text-white/75 antialiased selection:bg-[#C2570C] selection:text-white">
    <div class="nc-film-grain" aria-hidden="true"></div>

    {{-- Top Navbar --}}
    <header class="nc-navbar is-visible" role="banner">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2.5 md:px-6" aria-label="Navigasi utama">
            <a href="{{ $katalogUrl }}" class="nc-display inline-flex min-h-[44px] items-center text-base font-extrabold tracking-tight text-white/95 transition-colors hover:text-[#F59E0B] sm:text-lg">
                {{ $brandName }}
            </a>

            <div class="hidden items-center gap-6 text-xs font-medium text-white/70 lg:flex">
                <a href="{{ $katalogUrl }}#cerita" class="inline-flex min-h-[44px] items-center transition-colors hover:text-white">Cerita</a>
                <a href="{{ $katalogUrl }}#menu" class="inline-flex min-h-[44px] items-center transition-colors hover:text-white">Menu</a>
                <a href="{{ $katalogUrl }}#ongkir-jam-buka" class="inline-flex min-h-[44px] items-center transition-colors hover:text-white">Ongkir &amp; Jam Buka</a>
                <a href="{{ $katalogUrl }}#lokasi" class="inline-flex min-h-[44px] items-center transition-colors hover:text-white">Lokasi</a>
                <a href="{{ route('lacak.form') }}" aria-current="page" class="inline-flex min-h-[44px] items-center font-semibold text-[#F59E0B]">Lacak Pesanan</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-2.5">
                <span class="inline-flex min-h-[34px] items-center gap-1.5 rounded-full border border-white/10 bg-[#17100B]/90 px-2.5 py-1 text-[11px] font-semibold text-white/85" title="{{ $storeOpen ? ($toko['info'] ?? 'Buka') : ($toko['pesan'] ?? 'Tutup') }}">
                    <span class="h-2 w-2 shrink-0 rounded-full {{ $storeOpen ? 'bg-emerald-400' : 'bg-rose-500' }}" aria-hidden="true"></span>
                    <span class="hidden sm:inline">{{ $storeOpen ? ($toko['info'] ?? 'Buka') : 'Tutup' }}</span>
                    <span class="sm:hidden">{{ $storeOpen ? 'Buka' : 'Tutup' }}</span>
                </span>

                <a
                    href="{{ $katalogUrl }}#menu"
                    class="nc-btn-gradient inline-flex min-h-[44px] items-center justify-center rounded-full px-3.5 text-xs font-bold shadow-lg shadow-[#C2570C]/30 sm:px-4 whitespace-nowrap"
                >
                    Lihat Menu
                </a>
            </div>
        </nav>
    </header>

    {{-- Warm Ambient Glow --}}
    <div
        class="pointer-events-none fixed inset-x-0 top-0 h-80"
        style="background: radial-gradient(ellipse 60% 100% at 50% 0%, rgba(194, 87, 12, 0.14) 0%, rgba(245, 158, 11, 0.04) 48%, rgba(15, 10, 7, 0) 80%);"
        aria-hidden="true"
    ></div>

    <main class="relative z-10 mx-auto max-w-2xl px-4 pt-[calc(env(safe-area-inset-top)+92px)] pb-16">
        {{-- Search Card --}}
        <section class="rounded-3xl border border-white/10 bg-[#17100B] p-6 shadow-2xl sm:p-8">
            <div class="mb-2.5 h-[2px] w-10 bg-gradient-to-r from-[#C2570C] to-[#F59E0B]" aria-hidden="true"></div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#F59E0B]">Lacak Pesanan</span>
            <h1 class="nc-display mt-1.5 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                Cek Status Pesananmu
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-[#EAEAEA]/75">
                Masukkan kode pesanan dan nomor telepon yang digunakan saat memesan untuk melihat progres terbaru.
            </p>

            @if ($errors->any())
                <div class="mt-5 space-y-1 rounded-xl border border-rose-700/60 bg-rose-950/60 p-3.5 text-xs text-rose-200" role="alert">
                    @foreach ($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            @if ($dicari && !$pesanan)
                <div class="mt-5 rounded-xl border border-amber-500/40 bg-amber-950/35 p-3.5 text-xs leading-relaxed text-amber-100" role="alert">
                    Pesanan tidak ditemukan. Pastikan <strong class="text-white">kode pesanan</strong> dan <strong class="text-white">nomor telepon</strong> sudah sesuai dengan data saat pemesanan.
                </div>
            @endif

            <form method="POST" action="{{ route('lacak.cari') }}" class="mt-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nc-track-code" class="mb-1.5 block text-xs font-medium text-white/80">
                            Kode Pesanan <span class="text-rose-400">*</span>
                        </label>
                        <input
                            id="nc-track-code"
                            type="text"
                            name="kode_pesanan"
                            required
                            maxlength="50"
                            value="{{ $kodeValue }}"
                            placeholder="Contoh: NC-20261127-001"
                            class="min-h-[44px] w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 text-sm uppercase tracking-wider text-white placeholder:normal-case placeholder:tracking-normal placeholder:text-white/35 focus:border-[#F59E0B]"
                        >
                    </div>

                    <div>
                        <label for="nc-track-phone" class="mb-1.5 block text-xs font-medium text-white/80">
                            Nomor Telepon / WhatsApp <span class="text-rose-400">*</span>
                        </label>
                        <input
                            id="nc-track-phone"
                            type="tel"
                            name="no_hp"
                            required
                            maxlength="25"
                            value="{{ $hpValue }}"
                            placeholder="08xxxxxxxxxx"
                            class="min-h-[44px] w-full rounded-xl border border-white/12 bg-[#0F0A07] px-3.5 text-sm text-white placeholder:text-white/35 focus:border-[#F59E0B]"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="nc-btn-gradient inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-2xl px-5 text-sm font-bold shadow-xl shadow-[#C2570C]/30"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Lacak Pesanan</span>
                </button>
            </form>
        </section>

        {{-- Order Result --}}
        @if ($pesanan)
            @php
                $badge = $statusBadge[$statusNormal] ?? ['label' => ucfirst(str_replace('_', ' ', $statusNormal)), 'cls' => 'border-white/20 bg-white/10 text-white'];
                $totalDibayar = $pesanan->total_dibayar;
                $sisaBayar = $pesanan->sisa_bayar;
                $statusBayarLabel = \App\Models\Pesanan::STATUS_BAYAR[$pesanan->status_bayar] ?? 'Belum bayar';
                $ongkir = (float) ($pesanan->ongkir ?? 0);
                $waTanya = $wa !== ''
                    ? 'https://wa.me/' . $wa . '?text=' . rawurlencode("Halo {$brandName}, saya ingin menanyakan status pesanan {$pesanan->kode_pesanan} atas nama {$pesanan->nama_pelanggan}.")
                    : null;
            @endphp

            <section class="mt-6 rounded-3xl border border-white/10 bg-[#17100B] p-6 shadow-2xl sm:p-8" aria-live="polite">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-white/10 pb-5">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-white/50">Kode Pesanan</span>
                        <h2 class="nc-display mt-0.5 text-xl font-extrabold tracking-wide text-[#F59E0B] sm:text-2xl">
                            {{ $pesanan->kode_pesanan }}
                        </h2>
                        @if ($pesanan->tanggal)
                            <p class="mt-1 text-xs text-white/55">
                                Dipesan {{ $pesanan->tanggal->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </p>
                        @endif
                    </div>

                    <span class="inline-flex min-h-[34px] items-center rounded-full border px-3.5 py-1 text-xs font-bold {{ $badge['cls'] }}">
                        {{ $badge['label'] }}
                    </span>
                </div>

                {{-- Progress Timeline --}}
                @if ($statusNormal === 'dibatalkan')
                    <div class="mt-5 rounded-2xl border border-rose-500/35 bg-rose-950/35 p-4 text-xs text-rose-200">
                        Pesanan ini berstatus <strong class="text-white">Dibatalkan</strong>. Hubungi kami lewat WhatsApp jika ada pertanyaan.
                    </div>
                @else
                    <ol class="mt-5 space-y-3" aria-label="Progres pesanan">
                        @foreach ($alur as $idx => $step)
                            @php
                                $sudah = $posisiStatus !== false && $idx < $posisiStatus;
                                $aktif = $posisiStatus !== false && $idx === $posisiStatus;
                            @endphp
                            <li class="flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $aktif ? 'nc-btn-gradient text-white shadow-md shadow-[#C2570C]/35' : ($sudah ? 'border border-emerald-500/50 bg-emerald-500/20 text-emerald-300' : 'border border-white/12 bg-[#0F0A07] text-white/35') }}">
                                    @if ($sudah || ($aktif && $statusNormal === 'selesai'))
                                        &#10003;
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </span>
                                <span class="text-sm {{ $aktif ? 'font-bold text-white' : ($sudah ? 'font-medium text-white/80' : 'text-white/40') }}">
                                    {{ $step['label'] }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif

                {{-- Customer & Service Info --}}
                <div class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-white/8 bg-[#0F0A07]/70 p-4 text-xs sm:grid-cols-2">
                    <div>
                        <span class="block text-white/45">Pemesan</span>
                        <span class="mt-0.5 block font-semibold text-white">{{ $pesanan->nama_pelanggan }}</span>
                    </div>
                    <div>
                        <span class="block text-white/45">Layanan</span>
                        <span class="mt-0.5 block font-semibold text-white">
                            {{ $isAmbil ? 'Ambil Sendiri' : 'Diantar' }}
                            @if (!$isAmbil && $pesanan->zona)
                                ({{ $pesanan->zona->nama }})
                            @endif
                        </span>
                    </div>
                    @if (!$isAmbil && !empty($pesanan->alamat))
                        <div class="sm:col-span-2">
                            <span class="block text-white/45">Alamat Pengantaran</span>
                            <span class="mt-0.5 block leading-relaxed text-white/85">{{ $pesanan->alamat }}</span>
                        </div>
                    @endif
                    @if (!empty($pesanan->catatan))
                        <div class="sm:col-span-2">
                            <span class="block text-white/45">Catatan</span>
                            <span class="mt-0.5 block text-white/85">{{ $pesanan->catatan }}</span>
                        </div>
                    @endif
                </div>

                {{-- Item List & Totals --}}
                <div class="mt-5 space-y-2 border-t border-white/10 pt-4 text-sm">
                    @foreach ($pesanan->details as $d)
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-white/80">{{ $d->menu?->nama_menu ?? 'Menu' }} &times;{{ $d->qty }}</span>
                            <span class="font-semibold text-white tabular-nums">{{ $rp($d->subtotal) }}</span>
                        </div>
                    @endforeach

                    @if ($ongkir > 0)
                        <div class="flex items-center justify-between text-xs text-white/65 pt-1">
                            <span>Ongkir</span>
                            <span class="font-semibold text-white tabular-nums">{{ $rp($ongkir) }}</span>
                        </div>
                    @elseif (!$isAmbil)
                        <div class="flex items-center justify-between text-xs text-white/65 pt-1">
                            <span>Ongkir</span>
                            <span class="font-semibold text-emerald-400">Gratis</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between border-t border-white/10 pt-3 text-base font-bold text-white">
                        <span>Total</span>
                        <span class="text-[#F59E0B] tabular-nums">{{ $rp($pesanan->total_harga) }}</span>
                    </div>

                    <div class="flex items-center justify-between text-xs text-white/65">
                        <span>Status Pembayaran</span>
                        <span class="font-semibold {{ $pesanan->status_bayar === 'lunas' ? 'text-emerald-400' : 'text-[#F59E0B]' }}">
                            {{ $statusBayarLabel }}
                            @if ($pesanan->status_bayar === 'sebagian')
                                (Dibayar {{ $rp($totalDibayar) }}, sisa {{ $rp($sisaBayar) }})
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-6 flex flex-col gap-2.5 sm:flex-row">
                    @if ($waTanya)
                        <a
                            href="{{ $waTanya }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="nc-pressable inline-flex min-h-[44px] flex-1 items-center justify-center rounded-full bg-[#1FA855] px-5 text-xs font-bold text-white shadow-lg shadow-emerald-950/40 hover:brightness-110"
                        >
                            Hubungi via WhatsApp
                        </a>
                    @endif
                    <a
                        href="{{ $katalogUrl }}"
                        class="nc-pressable inline-flex min-h-[44px] flex-1 items-center justify-center rounded-full border border-white/12 bg-[#0F0A07] px-5 text-xs font-semibold text-white/85 hover:text-white"
                    >
                        Kembali ke Katalog
                    </a>
                </div>
            </section>
        @endif
    </main>
</body>
</html>
