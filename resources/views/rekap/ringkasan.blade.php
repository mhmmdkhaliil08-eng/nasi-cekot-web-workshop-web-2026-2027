@extends('menus.layout')

@section('title', 'Ringkasan ' . $namaBulan)

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $rpMin = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs((float) $n), 0, ',', '.');
        $persen = fn ($n) => $n === null ? '-' : number_format($n, 1, ',', '.') . '%';
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $r = $ringkasan;
        $label = $berjalan ? 'periode sama bulan lalu' : 'bulan sebelumnya';
    @endphp

    @include('rekap._kepala', [
        'aktif' => 'ringkasan', 'tahun' => $tahun, 'bulan' => $bulan,
        'daftarTahun' => $daftarTahun, 'sebelum' => $sebelum, 'berikut' => $berikut,
        'urlExport' => route('rekap.ringkasan.export', ['tahun' => $tahun, 'bulan' => $bulan]),
    ])

    <div class="hanya-cetak mb-4">
        <h1 style="font-size:20px;font-weight:700;">Ringkasan {{ $namaBulan }} - Nasi Cekot</h1>
        <p style="font-size:12px;">Dicetak {{ $dicetak }}</p>
    </div>

    <h2 class="text-lg font-bold mb-3">{{ $namaBulan }}
        @if ($berjalan) <span class="text-xs font-normal text-[#a08a6e]">(masih berjalan)</span> @endif
    </h2>

    <div class="grid lg:grid-cols-3 gap-4 mb-4">
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total penjualan</span>
                @include('rekap._delta', ['persen' => $delta['penjualan'], 'naikBagus' => true])
            </div>
            <div class="text-2xl font-bold text-[#c2570c] mt-2">{{ $rp($r['penjualan']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $r['transaksi'] }} transaksi &middot; {{ $label }} {{ $rp($pembanding['penjualan']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total pengeluaran</span>
                @include('rekap._delta', ['persen' => $delta['pengeluaran'], 'naikBagus' => false])
            </div>
            <div class="text-2xl font-bold text-[#3f6f95] mt-2">{{ $rp($r['pengeluaran']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $label }} {{ $rp($pembanding['pengeluaran']) }}</div>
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

    <div class="{{ $kartu }} overflow-hidden mb-4">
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

    <p class="no-print text-sm text-[#7a6a58]">
        Lihat rincian lengkap:
        <a href="{{ route('rekap.penjualan', ['tahun' => $tahun, 'bulan' => $bulan]) }}" class="text-[#c2570c] font-medium hover:underline">rekap penjualan {{ $namaBulan }}</a>
        atau
        <a href="{{ route('rekap.pengeluaran', ['tahun' => $tahun, 'bulan' => $bulan]) }}" class="text-[#3f6f95] font-medium hover:underline">rekap pengeluaran {{ $namaBulan }}</a>.
    </p>
@endsection
