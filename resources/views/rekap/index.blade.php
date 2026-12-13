@extends('menus.layout')

@section('title', 'Rekap Tahunan')

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $rpMin = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs((float) $n), 0, ',', '.');
        $persen = fn ($n) => $n === null ? '-' : number_format($n, 1, ',', '.') . '%';
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
    @endphp

    @include('rekap._kepala', [
        'aktif' => 'tahunan', 'tahun' => $tahun, 'bulan' => null,
        'daftarTahun' => $daftarTahun, 'urlExport' => route('rekap.export', ['tahun' => $tahun]),
    ])

    <div class="hanya-cetak mb-4">
        <h1 style="font-size:20px;font-weight:700;">Rekap Tahunan {{ $tahun }} - Nasi Cekot</h1>
        <p style="font-size:12px;">Dicetak {{ $sekarang->translatedFormat('d F Y, H:i') }}</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-xs text-[#7a6a58]">Total penjualan {{ $tahun }}</div>
            <div class="text-xl font-bold text-[#c2570c] mt-1">{{ $rp($total['penjualan']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ number_format($total['transaksi'], 0, ',', '.') }} transaksi</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-xs text-[#7a6a58]">Total pengeluaran</div>
            <div class="text-xl font-bold text-[#3f6f95] mt-1">{{ $rp($total['pengeluaran']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-xs text-[#7a6a58]">Laba kotor</div>
            <div class="text-xl font-bold mt-1 {{ $total['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $rpMin($total['laba']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">margin {{ $persen($total['margin']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-xs text-[#7a6a58]">Rata-rata laba per bulan</div>
            <div class="text-xl font-bold mt-1 {{ $rataLaba < 0 ? 'text-red-700' : '' }}">{{ $rpMin($rataLaba) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">dari {{ $bulanBerjalan }} bulan berjalan</div>
        </div>
    </div>

    <div class="{{ $kartu }} overflow-hidden kartu-cetak">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Bulan</th>
                        <th class="px-4 py-3 font-semibold text-center">Transaksi</th>
                        <th class="px-4 py-3 font-semibold text-right">Penjualan</th>
                        <th class="px-4 py-3 font-semibold text-right">Pengeluaran</th>
                        <th class="px-4 py-3 font-semibold text-right">Laba kotor</th>
                        <th class="px-4 py-3 font-semibold text-right">Margin</th>
                        <th class="px-4 py-3 font-semibold text-right no-print">Rincian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach ($baris as $r)
                        <tr class="{{ $r['ada'] ? 'hover:bg-[#fffaf2]' : 'text-[#c4b49c]' }}">
                            <td class="px-4 py-3 whitespace-nowrap font-semibold">
                                @if ($r['ada'])
                                    <a href="{{ route('rekap.ringkasan', ['tahun' => $tahun, 'bulan' => $r['bulan']]) }}" class="text-[#c2570c] hover:underline">{{ $r['nama'] }}</a>
                                    @if ($terbaik && $terbaik['bulan'] === $r['bulan'])
                                        <span class="ml-1.5 text-[10px] font-bold uppercase bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full">penjualan tertinggi</span>
                                    @endif
                                @else
                                    {{ $r['nama'] }}
                                @endif
                            </td>
                            @if ($r['ada'])
                                <td class="px-4 py-3 text-center">{{ $r['transaksi'] }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['penjualan']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['pengeluaran']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap font-semibold {{ $r['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $rpMin($r['laba']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">{{ $persen($r['margin']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap text-xs no-print">
                                    <a href="{{ route('rekap.penjualan', ['tahun' => $tahun, 'bulan' => $r['bulan']]) }}" class="text-[#c2570c] hover:underline">Penjualan</a>
                                    <span class="text-[#c4b49c]">&middot;</span>
                                    <a href="{{ route('rekap.pengeluaran', ['tahun' => $tahun, 'bulan' => $r['bulan']]) }}" class="text-[#3f6f95] hover:underline">Pengeluaran</a>
                                </td>
                            @else
                                <td class="px-4 py-3 text-center">-</td>
                                <td class="px-4 py-3 text-right">-</td>
                                <td class="px-4 py-3 text-right">-</td>
                                <td class="px-4 py-3 text-right">-</td>
                                <td class="px-4 py-3 text-right">-</td>
                                <td class="px-4 py-3 no-print"></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-[#faf6ef] font-bold">
                        <td class="px-4 py-3">Total {{ $tahun }}</td>
                        <td class="px-4 py-3 text-center">{{ number_format($total['transaksi'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($total['penjualan']) }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($total['pengeluaran']) }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap {{ $total['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $rpMin($total['laba']) }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ $persen($total['margin']) }}</td>
                        <td class="px-4 py-3 no-print"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <p class="no-print text-xs text-[#a08a6e] mt-3">
        Penjualan dihitung dari pesanan yang sudah diselesaikan. Laba kotor = penjualan dikurangi pengeluaran.
    </p>
@endsection
