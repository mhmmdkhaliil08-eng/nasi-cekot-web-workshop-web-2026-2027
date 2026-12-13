@extends('menus.layout')

@section('title', 'Dashboard')

@section('content')
    <style>
        .btn-rentang { padding: 5px 12px; font-size: 12px; font-weight: 600; border-radius: 0.625rem;
                       background: transparent; color: #7a6a58; cursor: pointer; transition: all .15s ease; }
        .btn-rentang:hover { color: #2b2118; }
        .btn-rentang.aktif { background: #ffffff; color: #c2570c; box-shadow: 0 1px 2px rgba(43, 33, 24, 0.08); }
    </style>

    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl shadow-2xs';
        $menunggu = $antrean['menunggu_konfirmasi'] ?? 0;
    @endphp

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#9c8a72]">{{ $tanggalLabel }}</p>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight mt-0.5">{{ $salam }}@if ($nama), {{ $nama }}@endif</h1>
            <p class="text-sm text-[#7a6a58] mt-1">Ringkasan usaha Nasi Cekot hari ini dan bulan ini.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pesanans.create') }}"
               class="inline-flex items-center justify-center gap-1.5 bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-2xs transition">
                <span>+ Tambah Pesanan</span>
            </a>
            <a href="{{ route('pengeluarans.create') }}"
               class="inline-flex items-center justify-center gap-1.5 bg-white hover:bg-[#faf6ef] border border-[#e0d5c3] font-semibold text-sm px-5 py-2.5 rounded-xl shadow-2xs transition">
                <span>+ Catat Pengeluaran</span>
            </a>
        </div>
    </div>

    {{-- PERINGATAN PESANAN BARU --}}
    @if ($menunggu > 0)
        <a href="{{ route('pesanans.index', ['status' => 'menunggu_konfirmasi']) }}"
           class="mb-6 flex items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50/70 px-5 py-4 shadow-2xs hover:border-amber-300 hover:shadow-sm transition">
            <div class="flex items-center gap-3.5">
                <span class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                    <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-amber-400 opacity-60 -top-0.5 -right-0.5"></span>
                    <span class="absolute inline-flex h-2.5 w-2.5 rounded-full bg-amber-500 -top-0.5 -right-0.5"></span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </span>
                <div>
                    <div class="font-semibold text-amber-950">{{ $menunggu }} pesanan menunggu konfirmasi</div>
                    <div class="text-sm text-amber-800">Segera hubungi pelanggan supaya tidak menunggu terlalu lama.</div>
                </div>
            </div>
            <span class="inline-flex items-center gap-1 rounded-xl bg-amber-900/10 px-3 py-1.5 text-xs font-bold text-amber-950 whitespace-nowrap">Tinjau &rarr;</span>
        </a>
    @endif

    {{-- HARI INI --}}
    <h2 class="text-xs font-bold uppercase tracking-wider text-[#7a6a58] mb-3">Hari ini</h2>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="{{ $kartu }} border-t-4 border-t-[#c2570c] p-5 hover:shadow-sm transition">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#7a6a58]">Penjualan</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff3e8] text-[#c2570c]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8V6m0 10v2"/></svg>
                </span>
            </div>
            <div class="text-xl lg:text-2xl font-bold mt-2 tracking-tight">{{ $rp($hariIni['penjualan']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $hariIni['transaksi'] }} transaksi selesai</div>
        </div>

        <a href="{{ route('pesanans.index') }}" class="{{ $kartu }} border-t-4 border-t-[#e0a458] p-5 hover:shadow-sm hover:border-[#d5c5af] transition block">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#7a6a58]">Pesanan masuk</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-6 4h6m-6 4h4M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                </span>
            </div>
            <div class="text-xl lg:text-2xl font-bold mt-2 tracking-tight">{{ number_format($hariIni['pesanan'], 0, ',', '.') }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">semua status &rarr;</div>
        </a>

        <div class="{{ $kartu }} border-t-4 border-t-[#5b8bb0] p-5 hover:shadow-sm transition">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#7a6a58]">Pengeluaran</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-[#3f6f95]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </span>
            </div>
            <div class="text-xl lg:text-2xl font-bold mt-2 tracking-tight">{{ $rp($hariIni['pengeluaran']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">tercatat hari ini</div>
        </div>

        @php $selisihHari = $hariIni['penjualan'] - $hariIni['pengeluaran']; @endphp
        <div class="{{ $kartu }} border-t-4 {{ $selisihHari < 0 ? 'border-t-red-500' : 'border-t-green-500' }} p-5 hover:shadow-sm transition">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-[#7a6a58]">Selisih hari ini</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl {{ $selisihHari < 0 ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </span>
            </div>
            <div class="text-xl lg:text-2xl font-bold mt-2 tracking-tight {{ $selisihHari < 0 ? 'text-red-700' : 'text-green-700' }}">
                {{ $selisihHari < 0 ? '-' : '' }}{{ $rp(abs($selisihHari)) }}
            </div>
            <div class="text-xs text-[#a08a6e] mt-1">penjualan dikurangi pengeluaran</div>
        </div>
    </div>

    {{-- BULAN INI --}}
    <div class="flex items-baseline justify-between mb-3">
        <h2 class="text-xs font-semibold uppercase tracking-wide text-[#7a6a58]">Bulan ini</h2>
        <span class="text-xs text-[#a08a6e]">dibandingkan periode yang sama bulan lalu</span>
    </div>
    <div class="grid lg:grid-cols-3 gap-4 mb-4">
        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total penjualan</span>
                @include('dashboard._delta', ['persen' => $delta['penjualan'], 'naikBagus' => true])
            </div>
            <div class="text-3xl font-bold text-[#c2570c] mt-2">{{ $rp($bulanIni['penjualan']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-2">
                {{ number_format($bulanIni['transaksi'], 0, ',', '.') }} transaksi &middot; bulan lalu {{ $rp($bulanLalu['penjualan']) }}
            </div>
        </div>

        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total pengeluaran</span>
                @include('dashboard._delta', ['persen' => $delta['pengeluaran'], 'naikBagus' => false])
            </div>
            <div class="text-3xl font-bold text-[#3f6f95] mt-2">{{ $rp($bulanIni['pengeluaran']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-2">bulan lalu {{ $rp($bulanLalu['pengeluaran']) }}</div>
        </div>

        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Laba kotor</span>
                @include('dashboard._delta', ['persen' => $delta['laba'], 'naikBagus' => true])
            </div>
            <div class="text-3xl font-bold mt-2 {{ $bulanIni['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">
                {{ $bulanIni['laba'] < 0 ? '-' : '' }}{{ $rp(abs($bulanIni['laba'])) }}
            </div>
            <div class="text-xs text-[#a08a6e] mt-2">
                @if ($margin !== null) margin {{ number_format($margin, 1, ',', '.') }}% &middot; @endif
                bulan lalu {{ $bulanLalu['laba'] < 0 ? '-' : '' }}{{ $rp(abs($bulanLalu['laba'])) }}
            </div>
        </div>
    </div>

    <div class="grid sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4">
            <div class="text-xs text-[#7a6a58]">Rata-rata per transaksi</div>
            <div class="text-lg font-bold mt-0.5">{{ $rp($rataTransaksi) }}</div>
        </div>
        <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4">
            <div class="text-xs text-[#7a6a58]">Pelanggan unik</div>
            <div class="text-lg font-bold mt-0.5">{{ number_format($pelangganUnik, 0, ',', '.') }} <span class="text-xs font-normal text-[#a08a6e]">orang</span></div>
        </div>
        <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4">
            <div class="text-xs text-[#7a6a58]">Tingkat pembatalan</div>
            <div class="text-lg font-bold mt-0.5">
                @if ($tingkatBatal !== null)
                    {{ number_format($tingkatBatal, 1, ',', '.') }}%
                    <span class="text-xs font-normal text-[#a08a6e]">({{ $batalBulan }} dari {{ $totalPesananBulan }} pesanan)</span>
                @else
                    <span class="text-sm font-normal text-[#a08a6e]">belum ada pesanan</span>
                @endif
            </div>
        </div>
    </div>

    {{-- GRAFIK TREN --}}
    @php
        $adaTren   = (array_sum($dataGrafik['harian']['penjualan']) + array_sum($dataGrafik['harian']['pengeluaran'])) > 0;
        $adaBulan  = (array_sum($dataGrafik['bulanan']['penjualan']) + array_sum($dataGrafik['bulanan']['pengeluaran'])) > 0;
        $adaJam    = $dataGrafik['jam']['total'] > 0;
    @endphp

    <div class="{{ $kartu }} p-5 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <div class="font-semibold">Tren penjualan dan pengeluaran</div>
                <div class="text-xs text-[#a08a6e]">per hari</div>
            </div>
            <div class="inline-flex rounded-xl bg-[#f3ede2] p-1 border border-[#e8dfd2] gap-0.5">
                <button type="button" class="btn-rentang" data-n="7">7 hari</button>
                <button type="button" class="btn-rentang" data-n="14">14 hari</button>
                <button type="button" class="btn-rentang aktif" data-n="30">30 hari</button>
            </div>
        </div>
        @if ($adaTren)
            <div class="relative h-64 sm:h-72"><canvas id="grafik-tren"></canvas></div>
        @else
            <p class="text-sm text-[#7a6a58] py-10 text-center">Belum ada penjualan atau pengeluaran dalam 30 hari terakhir.</p>
        @endif
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        <div class="{{ $kartu }} p-5">
            <div class="font-semibold">Perbandingan 6 bulan terakhir</div>
            <div class="text-xs text-[#a08a6e] mb-4">penjualan dan pengeluaran per bulan</div>
            @if ($adaBulan)
                <div class="relative h-64"><canvas id="grafik-bulanan"></canvas></div>
            @else
                <p class="text-sm text-[#7a6a58] py-10 text-center">Belum ada data bulanan.</p>
            @endif
        </div>

        <div class="{{ $kartu }} p-5">
            <div class="font-semibold">Jam tersibuk</div>
            <div class="text-xs text-[#a08a6e] mb-4">jumlah pesanan per jam, 30 hari terakhir</div>
            @if ($adaJam)
                <div class="relative h-64"><canvas id="grafik-jam"></canvas></div>
            @else
                <p class="text-sm text-[#7a6a58] py-10 text-center">Belum ada pesanan untuk dianalisis.</p>
            @endif
        </div>
    </div>

    {{-- SOROTAN --}}
    @if (count($sorotan))
        <div class="{{ $kartu }} p-5 mb-8">
            <div class="font-semibold mb-3">Sorotan</div>
            <ul class="space-y-2 text-sm">
                @foreach ($sorotan as $s)
                    <li class="flex gap-3">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-[#c2570c] shrink-0"></span>
                        <span>{{ $s }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ANTREAN & PESANAN TERBARU --}}
    <div class="grid lg:grid-cols-5 gap-6 mb-8">

        <div class="lg:col-span-2 {{ $kartu }} p-5">
            <div class="font-semibold mb-4">Antrean pesanan</div>
            @php
                $tileAntrean = [
                    'menunggu_konfirmasi' => ['Menunggu konfirmasi', 'bg-amber-50 border-amber-200 text-amber-900'],
                    'dikonfirmasi'        => ['Dikonfirmasi', 'bg-blue-50 border-blue-200 text-blue-900'],
                    'diproses'            => ['Diproses', 'bg-indigo-50 border-indigo-200 text-indigo-900'],
                    'diantar'             => ['Sedang diantar', 'bg-purple-50 border-purple-200 text-purple-900'],
                ];
            @endphp
            <div class="grid grid-cols-2 gap-3">
                @foreach ($tileAntrean as $kode => [$label, $warna])
                    <a href="{{ route('pesanans.index', ['status' => $kode]) }}"
                       class="rounded-xl border px-4 py-3 hover:shadow-sm transition {{ $warna }}">
                        <div class="text-2xl font-bold">{{ $antrean[$kode] ?? 0 }}</div>
                        <div class="text-xs mt-0.5">{{ $label }}</div>
                    </a>
                @endforeach
            </div>
            <a href="{{ route('pesanans.index') }}" class="inline-block mt-4 text-sm text-[#c2570c] font-medium hover:underline">Lihat semua pesanan &rarr;</a>
        </div>

        <div class="lg:col-span-3 {{ $kartu }} overflow-hidden">
            <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Pesanan terbaru</div>
            @forelse ($pesananTerbaru as $p)
                <a href="{{ route('pesanans.show', $p) }}"
                   class="flex items-center justify-between gap-3 px-5 py-3 border-b border-[#f6efe3] last:border-b-0 hover:bg-[#fffaf2] transition">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-[#c2570c]">{{ $p->kode_pesanan }}</span>
                            <span class="text-xs text-[#a08a6e]">{{ $p->tanggal?->copy()->locale('id')->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm truncate">{{ $p->nama_pelanggan }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-semibold">{{ $rp($p->total_harga) }}</div>
                        <div class="mt-1">@include('pesanans._badge', ['status' => $p->status])</div>
                    </div>
                </a>
            @empty
                <div class="px-5 py-10 text-center text-sm text-[#7a6a58]">Belum ada pesanan.</div>
            @endforelse
        </div>
    </div>

    {{-- TERLARIS, METODE BAYAR, PENGELUARAN PER KATEGORI --}}
    <div class="grid lg:grid-cols-3 gap-6 mb-8">

        {{-- Menu terlaris --}}
        <div class="{{ $kartu }} p-5">
            <div class="font-semibold">Menu terlaris</div>
            <div class="text-xs text-[#a08a6e] mb-4">pesanan selesai bulan ini</div>
            @php $maksQty = max(1, (float) ($terlaris->max('qty') ?? 1)); @endphp
            @forelse ($terlaris as $i => $t)
                <div class="mb-3 last:mb-0">
                    <div class="flex items-center justify-between gap-2 text-sm">
                        <span class="truncate"><span class="text-[#a08a6e] mr-1.5">{{ $i + 1 }}.</span>{{ $t->nama }}</span>
                        <span class="font-semibold whitespace-nowrap">{{ (int) $t->qty }} porsi</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-[#f3e9d8] mt-1.5">
                        <div class="h-1.5 rounded-full bg-[#c2570c]" style="width: {{ round($t->qty / $maksQty * 100) }}%"></div>
                    </div>
                    <div class="text-[11px] text-[#a08a6e] mt-1">{{ $rp($t->omzet) }}</div>
                </div>
            @empty
                <p class="text-sm text-[#7a6a58]">Belum ada pesanan selesai bulan ini.</p>
            @endforelse
        </div>

        {{-- Metode bayar --}}
        @php $totalMetode = collect($donutMetode)->sum('nilai'); @endphp
        <div class="{{ $kartu }} p-5">
            <div class="font-semibold">Penjualan per metode bayar</div>
            <div class="text-xs text-[#a08a6e] mb-3">bulan ini</div>
            @if ($totalMetode > 0)
                <div class="relative h-44"><canvas id="grafik-metode"></canvas></div>
            @else
                <p class="text-sm text-[#7a6a58] py-6 text-center">Belum ada penjualan bulan ini.</p>
            @endif
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($donutMetode as $d)
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $d['warna'] }}"></span>
                            {{ $d['label'] }} <span class="text-xs text-[#a08a6e]">({{ $d['banyak'] }}x)</span>
                        </span>
                        <span class="font-semibold">{{ $rp($d['nilai']) }}
                            <span class="text-xs font-normal text-[#a08a6e]">{{ $totalMetode > 0 ? number_format($d['nilai'] / $totalMetode * 100, 0) : 0 }}%</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Pengeluaran per kategori --}}
        @php $totalKat = collect($donutKategori)->sum('nilai'); @endphp
        <div class="{{ $kartu }} p-5">
            <div class="font-semibold">Pengeluaran per kategori</div>
            <div class="text-xs text-[#a08a6e] mb-3">bulan ini</div>
            @if ($totalKat > 0)
                <div class="relative h-44"><canvas id="grafik-kategori"></canvas></div>
            @else
                <p class="text-sm text-[#7a6a58] py-6 text-center">Belum ada pengeluaran bulan ini.</p>
            @endif
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($donutKategori as $d)
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $d['warna'] }}"></span>
                            {{ $d['label'] }} <span class="text-xs text-[#a08a6e]">({{ $d['banyak'] }}x)</span>
                        </span>
                        <span class="font-semibold">{{ $rp($d['nilai']) }}
                            <span class="text-xs font-normal text-[#a08a6e]">{{ $totalKat > 0 ? number_format($d['nilai'] / $totalKat * 100, 0) : 0 }}%</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- 7 HARI TERAKHIR --}}
    <div class="{{ $kartu }} overflow-hidden">
        <div class="px-5 py-4 border-b border-[#f0e8da]">
            <div class="font-semibold">7 hari terakhir</div>
            <div class="text-xs text-[#a08a6e]">penjualan dan pengeluaran per hari</div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold text-center">Transaksi</th>
                        <th class="px-5 py-3 font-semibold text-right">Penjualan</th>
                        <th class="px-5 py-3 font-semibold text-right">Pengeluaran</th>
                        <th class="px-5 py-3 font-semibold text-right">Selisih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach ($tujuhHari as $h)
                        <tr class="{{ $h['hari_ini'] ? 'bg-[#fff6e9]' : '' }}">
                            <td class="px-5 py-3 whitespace-nowrap">
                                {{ $h['tanggal']->translatedFormat('D, d M') }}
                                @if ($h['hari_ini']) <span class="ml-1.5 text-[10px] font-bold uppercase text-[#c2570c]">hari ini</span> @endif
                            </td>
                            <td class="px-5 py-3 text-center">{{ $h['transaksi'] }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($h['penjualan']) }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($h['pengeluaran']) }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap font-semibold {{ $h['selisih'] < 0 ? 'text-red-700' : 'text-green-700' }}">
                                {{ $h['selisih'] < 0 ? '-' : '' }}{{ $rp(abs($h['selisih'])) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                @php
                    $sumTrans = array_sum(array_column($tujuhHari, 'transaksi'));
                    $sumJual  = array_sum(array_column($tujuhHari, 'penjualan'));
                    $sumKeluar = array_sum(array_column($tujuhHari, 'pengeluaran'));
                    $sumSelisih = $sumJual - $sumKeluar;
                @endphp
                <tfoot>
                    <tr class="bg-[#faf6ef] font-semibold">
                        <td class="px-5 py-3">Total 7 hari</td>
                        <td class="px-5 py-3 text-center">{{ $sumTrans }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($sumJual) }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($sumKeluar) }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap {{ $sumSelisih < 0 ? 'text-red-700' : 'text-green-700' }}">
                            {{ $sumSelisih < 0 ? '-' : '' }}{{ $rp(abs($sumSelisih)) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') { return; }

            var D = @json($dataGrafik);

            Chart.defaults.font.family = 'inherit';
            Chart.defaults.color = '#7a6a58';

            var rupiah = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };
            var ringkas = function (n) {
                return new Intl.NumberFormat('id-ID', { notation: 'compact', maximumFractionDigits: 1 }).format(n);
            };
            var tooltipRupiah = {
                callbacks: { label: function (c) { return ' ' + c.dataset.label + ': ' + rupiah(c.parsed.y); } }
            };
            var sumbuRupiah = {
                beginAtZero: true,
                grid: { color: '#f0e8da' },
                ticks: { callback: function (v) { return ringkas(v); } }
            };
            var sumbuX = { grid: { display: false } };

            // ---- Tren harian (bisa 7 / 14 / 30 hari) ----
            var elTren = document.getElementById('grafik-tren');
            if (elTren) {
                var tren = new Chart(elTren, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [
                            { label: 'Penjualan', data: [], borderColor: '#c2570c', backgroundColor: 'rgba(194,87,12,0.12)',
                              fill: true, tension: 0.3, pointRadius: 2, borderWidth: 2 },
                            { label: 'Pengeluaran', data: [], borderColor: '#5b8bb0', backgroundColor: 'rgba(91,139,176,0.08)',
                              fill: false, tension: 0.3, pointRadius: 2, borderWidth: 2 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { position: 'bottom' }, tooltip: tooltipRupiah },
                        scales: { y: sumbuRupiah, x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } } }
                    }
                });

                var setRentang = function (n) {
                    tren.data.labels = D.harian.labels.slice(-n);
                    tren.data.datasets[0].data = D.harian.penjualan.slice(-n);
                    tren.data.datasets[1].data = D.harian.pengeluaran.slice(-n);
                    tren.update();
                    document.querySelectorAll('.btn-rentang').forEach(function (b) {
                        b.classList.toggle('aktif', parseInt(b.dataset.n, 10) === n);
                    });
                };

                document.querySelectorAll('.btn-rentang').forEach(function (b) {
                    b.addEventListener('click', function () { setRentang(parseInt(b.dataset.n, 10)); });
                });
                setRentang(30);
            }

            // ---- Perbandingan 6 bulan ----
            var elBulan = document.getElementById('grafik-bulanan');
            if (elBulan) {
                new Chart(elBulan, {
                    type: 'bar',
                    data: {
                        labels: D.bulanan.labels,
                        datasets: [
                            { label: 'Penjualan', data: D.bulanan.penjualan, backgroundColor: '#c2570c', borderRadius: 6 },
                            { label: 'Pengeluaran', data: D.bulanan.pengeluaran, backgroundColor: '#5b8bb0', borderRadius: 6 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: tooltipRupiah.callbacks.label,
                                    footer: function (items) {
                                        var laba = D.bulanan.laba[items[0].dataIndex];
                                        return 'Laba kotor: ' + (laba < 0 ? '-' : '') + rupiah(Math.abs(laba));
                                    }
                                }
                            }
                        },
                        scales: { y: sumbuRupiah, x: sumbuX }
                    }
                });
            }

            // ---- Jam tersibuk ----
            var elJam = document.getElementById('grafik-jam');
            if (elJam) {
                new Chart(elJam, {
                    type: 'bar',
                    data: {
                        labels: D.jam.labels,
                        datasets: [{ label: 'Pesanan', data: D.jam.data, backgroundColor: '#e0a458', borderRadius: 6 }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: function (c) { return ' ' + c.parsed.y + ' pesanan'; } } }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#f0e8da' }, ticks: { precision: 0 } },
                            x: sumbuX
                        }
                    }
                });
            }

            // ---- Donat metode bayar & kategori pengeluaran ----
            var buatDonat = function (id, data) {
                var el = document.getElementById(id);
                if (!el) { return; }
                new Chart(el, {
                    type: 'doughnut',
                    data: {
                        labels: data.map(function (d) { return d.label; }),
                        datasets: [{
                            data: data.map(function (d) { return d.nilai; }),
                            backgroundColor: data.map(function (d) { return d.warna; }),
                            borderColor: '#ffffff', borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false, cutout: '62%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: function (c) { return ' ' + c.label + ': ' + rupiah(c.parsed); } } }
                        }
                    }
                });
            };
            buatDonat('grafik-metode', D.metode);
            buatDonat('grafik-kategori', D.kategori);
        })();
    </script>
    @endpush
@endsection
