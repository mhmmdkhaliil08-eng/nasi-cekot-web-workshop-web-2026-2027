@extends('menus.layout')

@section('title', 'Rekap ' . $namaBulan)

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $rpMin = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs((float) $n), 0, ',', '.');
        $persen = fn ($n) => $n === null ? '-' : number_format($n, 1, ',', '.') . '%';
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $r = $ringkasan;
        $totalMetode = array_sum(array_column($perMetode, 'total'));
        $totalKategori = array_sum(array_column($perKategori, 'total'));
        $totalOmzetMenu = (float) $perMenu->sum('omzet');
    @endphp

    <style>
        .hanya-cetak { display: none; }
        @media print {
            #sidebar, #overlay, header, .no-print { display: none !important; }
            .hanya-cetak { display: block; }
            body { background: #fff !important; }
            main { padding: 0 !important; max-width: none !important; }
            .kartu-cetak { break-inside: avoid; }
        }
    </style>

    <div class="hanya-cetak mb-4">
        <h1 style="font-size:20px;font-weight:700;">Rekap {{ $namaBulan }} - Nasi Cekot</h1>
        <p style="font-size:12px;">Dicetak {{ $dicetak }}</p>
    </div>

    {{-- Header & navigasi --}}
    <div class="no-print mb-6">
        <a href="{{ route('rekap.index', ['tahun' => $tahun]) }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke rekap tahun {{ $tahun }}</a>
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mt-1">
            <div>
                <h1 class="text-2xl font-bold">Rekap {{ $namaBulan }}</h1>
                @if ($berjalan)
                    <p class="text-sm text-[#7a6a58]">Bulan ini masih berjalan, angka akan bertambah seiring transaksi.</p>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('rekap.bulan', ['tahun' => $sebelum['tahun'], 'bulan' => $sebelum['bulan']]) }}"
                   class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#faf6ef] transition">&larr; {{ $sebelum['label'] }}</a>
                @if ($berikut)
                    <a href="{{ route('rekap.bulan', ['tahun' => $berikut['tahun'], 'bulan' => $berikut['bulan']]) }}"
                       class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#faf6ef] transition">{{ $berikut['label'] }} &rarr;</a>
                @endif
                <a href="{{ route('rekap.bulan.export', ['tahun' => $tahun, 'bulan' => $bulan]) }}"
                   class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-semibold hover:bg-[#faf6ef] transition">Unduh CSV (Excel)</a>
                <button type="button" onclick="window.print()"
                        class="px-4 py-2.5 rounded-xl bg-[#c2570c] hover:bg-[#a84a0a] text-white text-sm font-semibold transition">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid lg:grid-cols-3 gap-4 mb-4">
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total penjualan</span>
                @include('rekap._delta', ['persen' => $delta['penjualan'], 'naikBagus' => true])
            </div>
            <div class="text-2xl font-bold text-[#c2570c] mt-2">{{ $rp($r['penjualan']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $r['transaksi'] }} transaksi &middot; {{ $berjalan ? 'periode sama' : 'bulan' }} sebelumnya {{ $rp($pembanding['penjualan']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total pengeluaran</span>
                @include('rekap._delta', ['persen' => $delta['pengeluaran'], 'naikBagus' => false])
            </div>
            <div class="text-2xl font-bold text-[#3f6f95] mt-2">{{ $rp($r['pengeluaran']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $berjalan ? 'periode sama' : 'bulan' }} sebelumnya {{ $rp($pembanding['pengeluaran']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Laba kotor</span>
                @include('rekap._delta', ['persen' => $delta['laba'], 'naikBagus' => true])
            </div>
            <div class="text-2xl font-bold mt-2 {{ $r['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $rpMin($r['laba']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">margin {{ $persen($r['margin']) }}</div>
        </div>
    </div>

    <div class="grid sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4 kartu-cetak">
            <div class="text-xs text-[#7a6a58]">Jumlah transaksi</div>
            <div class="text-lg font-bold mt-0.5">{{ number_format($r['transaksi'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4 kartu-cetak">
            <div class="text-xs text-[#7a6a58]">Rata-rata per transaksi</div>
            <div class="text-lg font-bold mt-0.5">{{ $rp($r['rata']) }}</div>
        </div>
        <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4 kartu-cetak">
            <div class="text-xs text-[#7a6a58]">Hari ada penjualan</div>
            <div class="text-lg font-bold mt-0.5">{{ collect($harian)->where('transaksi', '>', 0)->count() }} <span class="text-xs font-normal text-[#a08a6e]">dari {{ count($harian) }} hari</span></div>
        </div>
    </div>

    {{-- Per hari --}}
    <div class="{{ $kartu }} overflow-hidden mb-8">
        <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Rincian per hari</div>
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
                    @foreach ($harian as $h)
                        @php $kosong = $h['transaksi'] === 0 && $h['pengeluaran'] == 0; @endphp
                        <tr class="{{ $kosong ? 'text-[#c4b49c]' : '' }}">
                            <td class="px-5 py-2.5 whitespace-nowrap">{{ $h['tanggal']->translatedFormat('D, d M Y') }}</td>
                            <td class="px-5 py-2.5 text-center">{{ $h['transaksi'] }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($h['penjualan']) }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($h['pengeluaran']) }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap {{ $kosong ? '' : ($h['selisih'] < 0 ? 'text-red-700 font-semibold' : 'text-green-700 font-semibold') }}">{{ $rpMin($h['selisih']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-[#faf6ef] font-bold">
                        <td class="px-5 py-3">Total {{ $namaBulan }}</td>
                        <td class="px-5 py-3 text-center">{{ $r['transaksi'] }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($r['penjualan']) }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($r['pengeluaran']) }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap {{ $r['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $rpMin($r['laba']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Metode bayar & kategori --}}
    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        <div class="{{ $kartu }} overflow-hidden kartu-cetak">
            <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Penjualan per metode bayar</div>
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Metode</th>
                        <th class="px-5 py-3 font-semibold text-center">Transaksi</th>
                        <th class="px-5 py-3 font-semibold text-right">Total</th>
                        <th class="px-5 py-3 font-semibold text-right">Porsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach ($perMetode as $m)
                        <tr>
                            <td class="px-5 py-2.5">{{ $m['label'] }}</td>
                            <td class="px-5 py-2.5 text-center">{{ $m['banyak'] }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($m['total']) }}</td>
                            <td class="px-5 py-2.5 text-right">{{ $totalMetode > 0 ? number_format($m['total'] / $totalMetode * 100, 0) : 0 }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="{{ $kartu }} overflow-hidden kartu-cetak">
            <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Pengeluaran per kategori</div>
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold text-center">Catatan</th>
                        <th class="px-5 py-3 font-semibold text-right">Total</th>
                        <th class="px-5 py-3 font-semibold text-right">Porsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach ($perKategori as $k)
                        <tr>
                            <td class="px-5 py-2.5">{{ $k['label'] }}</td>
                            <td class="px-5 py-2.5 text-center">{{ $k['banyak'] }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($k['total']) }}</td>
                            <td class="px-5 py-2.5 text-right">{{ $totalKategori > 0 ? number_format($k['total'] / $totalKategori * 100, 0) : 0 }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Menu terjual --}}
    <div class="{{ $kartu }} overflow-hidden mb-8 kartu-cetak">
        <div class="px-5 py-4 border-b border-[#f0e8da]">
            <div class="font-semibold">Menu terjual</div>
            <div class="text-xs text-[#a08a6e]">dari pesanan yang sudah selesai</div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Menu</th>
                        <th class="px-5 py-3 font-semibold text-center">Porsi terjual</th>
                        <th class="px-5 py-3 font-semibold text-right">Omzet</th>
                        <th class="px-5 py-3 font-semibold text-right">Porsi omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($perMenu as $m)
                        <tr>
                            <td class="px-5 py-2.5 font-medium">{{ $m->nama }}</td>
                            <td class="px-5 py-2.5 text-center">{{ (int) $m->qty }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($m->omzet) }}</td>
                            <td class="px-5 py-2.5 text-right">{{ $totalOmzetMenu > 0 ? number_format($m->omzet / $totalOmzetMenu * 100, 0) : 0 }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-[#7a6a58]">Belum ada pesanan selesai pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
                @if ($perMenu->isNotEmpty())
                    <tfoot>
                        <tr class="bg-[#faf6ef] font-bold">
                            <td class="px-5 py-3">Total</td>
                            <td class="px-5 py-3 text-center">{{ (int) $perMenu->sum('qty') }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($totalOmzetMenu) }}</td>
                            <td class="px-5 py-3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- Rincian pengeluaran --}}
    <div class="{{ $kartu }} overflow-hidden">
        <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Rincian pengeluaran</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Keterangan</th>
                        <th class="px-5 py-3 font-semibold text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($rincianPengeluaran as $p)
                        <tr>
                            <td class="px-5 py-2.5 whitespace-nowrap text-[#7a6a58]">{{ $p->tanggal?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-5 py-2.5 whitespace-nowrap">{{ \App\Models\Pengeluaran::KATEGORI[$p->kategori] ?? $p->kategori }}</td>
                            <td class="px-5 py-2.5">{{ $p->keterangan }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap font-semibold">{{ $rp($p->jumlah) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-[#7a6a58]">Tidak ada pengeluaran pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
                @if ($rincianPengeluaran->isNotEmpty())
                    <tfoot>
                        <tr class="bg-[#faf6ef] font-bold">
                            <td class="px-5 py-3" colspan="3">Total pengeluaran</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($rincianPengeluaran->sum('jumlah')) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
