@extends('menus.layout')

@section('title', 'Rekap Pengeluaran ' . $namaBulan)

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $label = $berjalan ? 'periode sama bulan lalu' : 'bulan sebelumnya';
    @endphp

    @include('rekap._kepala', [
        'aktif' => 'pengeluaran', 'tahun' => $tahun, 'bulan' => $bulan,
        'daftarTahun' => $daftarTahun, 'sebelum' => $sebelum, 'berikut' => $berikut,
        'urlExport' => route('rekap.pengeluaran.export', ['tahun' => $tahun, 'bulan' => $bulan]),
    ])

    <div class="hanya-cetak mb-4">
        <h1 style="font-size:20px;font-weight:700;">Rekap Pengeluaran {{ $namaBulan }} - Nasi Cekot</h1>
        <p style="font-size:12px;">Dicetak {{ $dicetak }}</p>
    </div>

    <h2 class="text-lg font-bold mb-3">Pengeluaran {{ $namaBulan }}
        @if ($berjalan) <span class="text-xs font-normal text-[#a08a6e]">(masih berjalan)</span> @endif
    </h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total pengeluaran</span>
                @include('rekap._delta', ['persen' => $deltaPengeluaran, 'naikBagus' => false])
            </div>
            <div class="text-2xl font-bold text-[#3f6f95] mt-2">{{ $rp($total) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $label }} {{ $rp($pembanding['pengeluaran']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-sm font-semibold">Jumlah catatan</div>
            <div class="text-2xl font-bold mt-2">{{ number_format($banyak, 0, ',', '.') }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">rata-rata {{ $rp($rataPerHari) }} per hari</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-sm font-semibold">Kategori terbesar</div>
            @if ($kategoriTerbesar)
                <div class="text-2xl font-bold mt-2">{{ $kategoriTerbesar['label'] }}</div>
                <div class="text-xs text-[#a08a6e] mt-1">{{ $rp($kategoriTerbesar['nilai']) }}</div>
            @else
                <div class="text-sm text-[#7a6a58] mt-2">Belum ada pengeluaran.</div>
            @endif
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-sm font-semibold">Hari terbanyak</div>
            @if ($hariTertinggi)
                <div class="text-2xl font-bold mt-2">{{ $hariTertinggi['tanggal']->translatedFormat('d M') }}</div>
                <div class="text-xs text-[#a08a6e] mt-1">{{ $rp($hariTertinggi['total']) }}</div>
            @else
                <div class="text-sm text-[#7a6a58] mt-2">Belum ada pengeluaran.</div>
            @endif
        </div>
    </div>

    {{-- Per hari --}}
    <div class="{{ $kartu }} overflow-hidden mb-8">
        <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Pengeluaran per hari (tanggal 1 sampai {{ count($harian) }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold text-center">Catatan</th>
                        @foreach (\App\Models\Pengeluaran::KATEGORI as $nama)
                            <th class="px-5 py-3 font-semibold text-right">{{ $nama }}</th>
                        @endforeach
                        <th class="px-5 py-3 font-semibold text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach ($harian as $h)
                        <tr class="{{ $h['banyak'] === 0 ? 'text-[#c4b49c]' : '' }}">
                            <td class="px-5 py-2.5 whitespace-nowrap">{{ $h['tanggal']->translatedFormat('D, d M Y') }}</td>
                            <td class="px-5 py-2.5 text-center">{{ $h['banyak'] }}</td>
                            @foreach (array_keys(\App\Models\Pengeluaran::KATEGORI) as $kode)
                                <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($h['kategori'][$kode]) }}</td>
                            @endforeach
                            <td class="px-5 py-2.5 text-right whitespace-nowrap font-semibold">{{ $rp($h['total']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-[#faf6ef] font-bold">
                        <td class="px-5 py-3">Total {{ $namaBulan }}</td>
                        <td class="px-5 py-3 text-center">{{ $banyak }}</td>
                        @foreach (array_keys(\App\Models\Pengeluaran::KATEGORI) as $kode)
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($totalKategori[$kode]) }}</td>
                        @endforeach
                        <td class="px-5 py-3 text-right whitespace-nowrap text-[#3f6f95]">{{ $rp($total) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Per kategori --}}
    <div class="{{ $kartu }} overflow-hidden mb-8 kartu-cetak">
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
                @foreach (\App\Models\Pengeluaran::KATEGORI as $kode => $nama)
                    <tr>
                        <td class="px-5 py-2.5">{{ $nama }}</td>
                        <td class="px-5 py-2.5 text-center">{{ $banyakKategori[$kode] }}</td>
                        <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($totalKategori[$kode]) }}</td>
                        <td class="px-5 py-2.5 text-right">{{ $total > 0 ? number_format($totalKategori[$kode] / $total * 100, 0) : 0 }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Rincian --}}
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
                    @forelse ($rincian as $p)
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
                @if ($rincian->isNotEmpty())
                    <tfoot>
                        <tr class="bg-[#faf6ef] font-bold">
                            <td class="px-5 py-3" colspan="3">Total pengeluaran</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($total) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
