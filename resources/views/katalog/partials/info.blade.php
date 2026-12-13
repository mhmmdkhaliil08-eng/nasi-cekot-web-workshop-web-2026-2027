{{-- Info Sections: Cara Pesan (3 steps), Ongkir & Jam Buka, Lokasi & Lacak Pesanan --}}
@php
    $brandName = $usaha['nama'] ?? 'Nasi Cekot';
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $hariIni = now('Asia/Jakarta')->dayOfWeekIso;
    $lacakUrl = \Illuminate\Support\Facades\Route::has('lacak.form') ? route('lacak.form') : url('/lacak');
@endphp

{{-- 1. Cara Pesan (3 Steps) --}}
<section class="border-t border-white/5 bg-[#0F0A07] px-4 py-12 md:px-8 md:py-16">
    <div class="mx-auto max-w-5xl">
        <div class="mb-9 text-center">
            <div class="mx-auto mb-2.5 h-[2px] w-10 bg-gradient-to-r from-[#C2570C] to-[#F59E0B]" aria-hidden="true"></div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#F59E0B]">Panduan</span>
            <h2 class="nc-display mt-1.5 text-2xl font-extrabold text-white/95 sm:text-3xl">Cara Pesan</h2>
        </div>

        <div class="relative grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
            {{-- Subtle Desktop Connector Line (Step 1 -> 2 -> 3) --}}
            <div
                class="pointer-events-none absolute top-1/2 right-[16%] left-[16%] hidden h-px -translate-y-1/2 bg-gradient-to-r from-[#C2570C]/20 via-[#F59E0B]/45 to-[#C2570C]/20 md:block"
                aria-hidden="true"
            ></div>

            <div class="relative z-10 flex items-start gap-4 rounded-2xl border border-white/8 bg-[#17100B] p-5 transition-colors duration-300 hover:border-[#F59E0B]/35">
                <span class="nc-btn-gradient inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-extrabold shadow-md shadow-[#C2570C]/25">1</span>
                <div>
                    <h3 class="text-sm font-bold text-white">Pilih Menu</h3>
                    <p class="mt-1 text-xs leading-relaxed text-white/65">Ketuk tombol Tambah pada menu dan atur jumlah porsi sesuai kebutuhanmu.</p>
                </div>
            </div>

            <div class="relative z-10 flex items-start gap-4 rounded-2xl border border-white/8 bg-[#17100B] p-5 transition-colors duration-300 hover:border-[#F59E0B]/35">
                <span class="nc-btn-gradient inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-extrabold shadow-md shadow-[#C2570C]/25">2</span>
                <div>
                    <h3 class="text-sm font-bold text-white">Isi Data &amp; Layanan</h3>
                    <p class="mt-1 text-xs leading-relaxed text-white/65">Masukkan nama, nomor HP, lalu pilih layanan diantar ke alamat atau ambil sendiri.</p>
                </div>
            </div>

            <div class="relative z-10 flex items-start gap-4 rounded-2xl border border-white/8 bg-[#17100B] p-5 transition-colors duration-300 hover:border-[#F59E0B]/35">
                <span class="nc-btn-gradient inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-extrabold shadow-md shadow-[#C2570C]/25">3</span>
                <div>
                    <h3 class="text-sm font-bold text-white">Konfirmasi via WhatsApp</h3>
                    <p class="mt-1 text-xs leading-relaxed text-white/65">Setelah pesanan tercatat, lanjutkan konfirmasi dengan tombol WhatsApp di halaman sukses.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Ongkir & Jam Buka --}}
<section id="ongkir-jam-buka" class="nc-anchor border-t border-white/5 bg-[#17100B]/40 px-4 py-12 md:px-8 md:py-16">
    <div class="mx-auto max-w-5xl">
        <div class="mb-9 text-center">
            <div class="mx-auto mb-2.5 h-[2px] w-10 bg-gradient-to-r from-[#C2570C] to-[#F59E0B]" aria-hidden="true"></div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#F59E0B]">Info Layanan</span>
            <h2 class="nc-display mt-1.5 text-2xl font-extrabold text-white/95 sm:text-3xl">Ongkir &amp; Jam Buka</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            {{-- Delivery Zones & Rules --}}
            <div class="rounded-2xl border border-white/10 bg-[#17100B] p-6 transition-colors duration-300 hover:border-[#F59E0B]/30">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#F59E0B]/20 bg-[#C2570C]/15 text-[#F59E0B]" aria-hidden="true">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V6.75A2.25 2.25 0 015.25 4.5h8.25v12m0 0h2.25m-2.25 0H8.25m7.5 0a2.25 2.25 0 11-4.5 0m4.5 0h2.25a1.5 1.5 0 001.5-1.5v-3.172a2.25 2.25 0 00-.659-1.591l-1.914-1.914A2.25 2.25 0 0015.836 7.5H13.5m-5.25 9a2.25 2.25 0 11-4.5 0"/>
                        </svg>
                    </span>
                    <h3 class="nc-display text-lg font-bold text-white">Tarif &amp; Ketentuan Ongkir</h3>
                </div>

                <table class="mt-4 w-full text-xs sm:text-sm">
                    <tbody class="divide-y divide-white/8">
                        @if ($zonas->isNotEmpty())
                            @foreach ($zonas as $z)
                                <tr>
                                    <td class="py-2.5 text-white/75">{{ $z->nama }}</td>
                                    <td class="py-2.5 text-right font-semibold text-white">{{ $rp($z->tarif) }}</td>
                                </tr>
                            @endforeach
                        @elseif ($ongkirDefault > 0)
                            <tr>
                                <td class="py-2.5 text-white/75">Tarif Antar Standar</td>
                                <td class="py-2.5 text-right font-semibold text-white">{{ $rp($ongkirDefault) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td class="py-2.5 text-white/75">Ambil Sendiri</td>
                            <td class="py-2.5 text-right font-semibold text-emerald-400">Gratis</td>
                        </tr>
                    </tbody>
                </table>

                @if ($gratisMin > 0 || $minimum > 0)
                    <div class="mt-4 space-y-1.5 border-t border-white/8 pt-3.5 text-xs text-white/65">
                        @if ($gratisMin > 0)
                            <p class="font-medium text-[#F59E0B]">Gratis ongkir untuk pesanan minimal {{ $rp($gratisMin) }}.</p>
                        @endif
                        @if ($minimum > 0)
                            <p>Minimum pesanan layanan antar: {{ $rp($minimum) }}.</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Opening Hours per Day --}}
            <div class="rounded-2xl border border-white/10 bg-[#17100B] p-6 transition-colors duration-300 hover:border-[#F59E0B]/30">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#F59E0B]/20 bg-[#C2570C]/15 text-[#F59E0B]" aria-hidden="true">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2.5m6-2.5a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <h3 class="nc-display text-lg font-bold text-white">Jam Buka</h3>
                </div>

                <table class="mt-4 w-full text-xs sm:text-sm">
                    <tbody class="divide-y divide-white/8">
                        @foreach (\App\Services\Toko::HARI as $no => $namaHari)
                            @php
                                $slot = $jadwal[$no] ?? [];
                                $isToday = ($no === $hariIni);
                                $isLibur = !empty($slot['libur']);
                            @endphp
                            <tr class="{{ $isToday ? 'bg-[#C2570C]/12 font-semibold' : '' }}">
                                <td class="flex items-center gap-2 py-2.5 pl-2 text-white/85">
                                    @if ($isToday)
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#F59E0B]" aria-hidden="true"></span>
                                    @endif
                                    <span>{{ $namaHari }}</span>
                                    @if ($isToday)
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#F59E0B]">Hari ini</span>
                                    @endif
                                </td>
                                <td class="py-2.5 pr-2 text-right text-white">
                                    @if ($isLibur)
                                        <span class="text-rose-400">Tutup</span>
                                    @else
                                        <span>{{ $slot['buka'] ?? '-' }} – {{ $slot['tutup'] ?? '-' }} WIB</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- 3. Lokasi & Lacak Pesanan --}}
<section id="lokasi" class="nc-anchor border-t border-white/5 bg-[#0F0A07] px-4 py-12 md:px-8 md:py-16">
    <div class="mx-auto max-w-5xl">
        <div class="relative flex flex-col justify-between gap-6 overflow-hidden rounded-3xl border border-white/10 bg-[#17100B] p-6 md:flex-row md:items-center md:p-8">
            {{-- Subtle Warm Corner Radial Accent --}}
            <div
                class="pointer-events-none absolute -top-16 -right-16 h-64 w-64 rounded-full"
                style="background: radial-gradient(circle, rgba(245, 158, 11, 0.14) 0%, rgba(194, 87, 12, 0.06) 45%, rgba(23, 16, 11, 0) 75%);"
                aria-hidden="true"
            ></div>

            <div class="relative z-10 max-w-lg">
                <div class="mb-2.5 h-[2px] w-10 bg-gradient-to-r from-[#C2570C] to-[#F59E0B]" aria-hidden="true"></div>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#F59E0B]/20 bg-[#C2570C]/15 text-[#F59E0B]" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10.5a6 6 0 1112 0C18 15.314 12 21 12 21z"/>
                            <circle cx="12" cy="10.5" r="2.25"/>
                        </svg>
                    </span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#F59E0B]">Lokasi &amp; Layanan</span>
                </div>
                <h2 class="nc-display mt-2 text-2xl font-extrabold text-white">{{ $brandName }}</h2>
                @if (!empty($usaha['alamat']))
                    <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $usaha['alamat'] }}</p>
                @endif
                @if (!empty($usaha['telepon']))
                    <p class="mt-2 text-xs text-white/55">
                        Telepon / WhatsApp: <span class="font-semibold text-white/90">{{ $usaha['telepon'] }}</span>
                    </p>
                @endif
            </div>

            <div class="relative z-10 flex flex-wrap items-center gap-3">
                @if (!empty($usaha['alamat']))
                    <a
                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($usaha['alamat']) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="nc-pressable inline-flex min-h-[44px] items-center justify-center rounded-full border border-white/15 bg-[#0F0A07]/90 px-5 text-xs font-semibold text-white/90 transition-colors hover:border-[#F59E0B]/50 hover:text-white whitespace-nowrap"
                    >
                        Buka Peta
                    </a>
                @endif

                <a
                    href="{{ $lacakUrl }}"
                    class="nc-pressable inline-flex min-h-[44px] items-center justify-center rounded-full border border-[#F59E0B]/40 bg-[#C2570C]/20 px-5 text-xs font-semibold text-[#F59E0B] shadow-md shadow-[#C2570C]/10 transition-colors hover:bg-[#C2570C]/30 whitespace-nowrap"
                >
                    Lacak Pesanan
                </a>

                @if (!empty($wa))
                    <a
                        href="https://wa.me/{{ $wa }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="nc-pressable inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full bg-[#1FA855] px-5 text-xs font-bold text-white shadow-md shadow-[#1FA855]/25 transition-all hover:brightness-110 whitespace-nowrap"
                    >
                        <span>WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
