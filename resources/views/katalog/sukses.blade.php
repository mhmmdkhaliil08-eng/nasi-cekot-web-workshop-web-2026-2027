@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $lacakUrl = \Illuminate\Support\Facades\Route::has('lacak.form')
        ? route('lacak.form', ['kode' => $pesanan->kode_pesanan])
        : url('/lacak?kode=' . urlencode($pesanan->kode_pesanan));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0F0A07">
    <title>Pesanan Tercatat — {{ $brandName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700..800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/katalog.css'])
</head>
<body class="nc-body flex min-h-svh items-center justify-center bg-[#0F0A07] px-4 py-10 text-white/75 antialiased">
    <div class="nc-film-grain" aria-hidden="true"></div>

    <main class="relative z-10 w-full max-w-md rounded-3xl border border-white/10 bg-[#17100B] p-6 shadow-2xl sm:p-7">
        <div class="nc-btn-gradient mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full text-2xl font-bold shadow-lg shadow-[#C2570C]/35" aria-hidden="true">
            &#10003;
        </div>

        <h1 class="nc-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Pesanan Tercatat</h1>
        <p class="mt-2 text-sm leading-relaxed text-white/70">
            Kode pesananmu <span class="font-bold tracking-wider text-[#F59E0B]">{{ $pesanan->kode_pesanan }}</span>.
            Satu langkah lagi: kirim ke WhatsApp untuk konfirmasi dan pembayaran.
        </p>

        <div class="my-4 space-y-2 border-y border-white/10 py-3.5 text-sm">
            @foreach ($pesanan->details as $d)
                <div class="flex items-center justify-between gap-3">
                    <span class="text-white/80">{{ $d->menu?->nama_menu ?? 'Menu' }} &times;{{ $d->qty }}</span>
                    <span class="font-semibold text-white">{{ $rp($d->subtotal) }}</span>
                </div>
            @endforeach
        </div>

        <div class="space-y-2 text-sm">
            @if ($ongkir > 0)
                <div class="flex items-center justify-between text-white/70">
                    <span>Ongkir{{ $pesanan->zona ? ' (' . $pesanan->zona->nama . ')' : '' }}</span>
                    <span class="font-semibold text-white">{{ $rp($ongkir) }}</span>
                </div>
            @elseif ($antar)
                <div class="flex items-center justify-between text-white/70">
                    <span>Ongkir</span>
                    <span class="font-semibold text-emerald-400">Gratis</span>
                </div>
            @endif

            <div class="flex items-center justify-between border-t border-white/10 pt-2.5 text-base font-bold text-white">
                <span>Total</span>
                <span class="text-[#F59E0B]">{{ $rp($pesanan->total_harga) }}</span>
            </div>

            <div class="flex items-start justify-between gap-4 pt-2 text-xs text-white/65">
                <span>{{ $antar ? 'Diantar ke' : 'Layanan' }}</span>
                <span class="text-right text-white/85">{{ $antar ? $pesanan->alamat : 'Ambil sendiri' }}</span>
            </div>
        </div>

        <div class="mt-6 space-y-2.5">
            @if ($linkWa)
                <a
                    href="{{ $linkWa }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="nc-pressable flex min-h-[48px] w-full items-center justify-center rounded-full bg-[#1FA855] px-5 text-sm font-bold text-white shadow-lg shadow-emerald-950/50 hover:brightness-110"
                >
                    Kirim ke WhatsApp
                </a>
            @else
                <p class="text-xs text-white/65">
                    Kami akan menghubungimu di nomor {{ $pesanan->no_hp }} untuk konfirmasi.
                </p>
            @endif

            <a
                href="{{ $lacakUrl }}"
                class="nc-pressable flex min-h-[44px] w-full items-center justify-center rounded-full border border-[#F59E0B]/35 bg-[#C2570C]/15 px-5 text-xs font-semibold text-[#F59E0B] hover:bg-[#C2570C]/25"
            >
                Lacak Pesanan
            </a>

            <a
                href="{{ route('katalog.index') }}"
                class="nc-pressable flex min-h-[44px] w-full items-center justify-center rounded-full border border-white/12 bg-[#0F0A07] px-5 text-xs font-semibold text-white/80 hover:text-white"
            >
                Kembali ke Katalog
            </a>
        </div>
    </main>

    <script>try { localStorage.removeItem('nc_katalog_cart'); } catch (e) {}</script>
</body>
</html>
