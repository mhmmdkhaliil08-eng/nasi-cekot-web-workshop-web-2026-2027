@extends('menus.layout')

@section('title', 'Rekap Penjualan ' . $namaBulan)

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $r = $ringkasan;
        $label = $berjalan ? 'periode sama bulan lalu' : 'bulan sebelumnya';
        $totalOmzetMenu = (float) $perMenu->sum('omzet');
    @endphp

    @include('rekap._kepala', [
        'aktif' => 'penjualan', 'tahun' => $tahun, 'bulan' => $bulan,
        'daftarTahun' => $daftarTahun, 'sebelum' => $sebelum, 'berikut' => $berikut,
        'urlExport' => route('rekap.penjualan.export', ['tahun' => $tahun, 'bulan' => $bulan]),
    ])

    <div class="hanya-cetak mb-4">
        <h1 style="font-size:20px;font-weight:700;">Rekap Penjualan {{ $namaBulan }} - Nasi Cekot</h1>
        <p style="font-size:12px;">Dicetak {{ $dicetak }}</p>
    </div>

    <h2 class="text-lg font-bold mb-3">Penjualan {{ $namaBulan }}
        @if ($berjalan) <span class="text-xs font-normal text-[#a08a6e]">(masih berjalan)</span> @endif
    </h2>

    <div class="grid lg:grid-cols-3 gap-4 mb-6">
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold">Total penjualan</span>
                @include('rekap._delta', ['persen' => $deltaPenjualan, 'naikBagus' => true])
            </div>
            <div class="text-2xl font-bold text-[#c2570c] mt-2">{{ $rp($r['penjualan']) }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">{{ $label }} {{ $rp($pembanding['penjualan']) }}</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-sm font-semibold">Transaksi</div>
            <div class="text-2xl font-bold mt-2">{{ number_format($r['transaksi'], 0, ',', '.') }}</div>
            <div class="text-xs text-[#a08a6e] mt-1">rata-rata {{ $rp($r['rata']) }} per transaksi &middot; ada penjualan {{ $hariAdaPenjualan }} dari {{ count($harian) }} hari</div>
        </div>
        <div class="{{ $kartu }} kartu-cetak p-5">
            <div class="text-sm font-semibold">Hari terbaik</div>
            @if ($hariTerbaik)
                <div class="text-2xl font-bold mt-2">{{ $hariTerbaik['tanggal']->translatedFormat('d M') }}</div>
                <div class="text-xs text-[#a08a6e] mt-1">{{ $rp($hariTerbaik['total']) }} dari {{ $hariTerbaik['transaksi'] }} transaksi</div>
            @else
                <div class="text-sm text-[#7a6a58] mt-2">Belum ada penjualan.</div>
            @endif
        </div>
    </div>

    {{-- Per hari --}}
    <div class="{{ $kartu }} overflow-hidden mb-8">
        <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Penjualan per hari (tanggal 1 sampai {{ count($harian) }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold text-center">Transaksi</th>
                        @foreach (\App\Models\Penjualan::METODE as $nama)
                            <th class="px-5 py-3 font-semibold text-right">{{ $nama }}</th>
                        @endforeach
                        <th class="px-5 py-3 font-semibold text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach ($harian as $h)
                        <tr class="{{ $h['transaksi'] === 0 ? 'text-[#c4b49c]' : '' }}">
                            <td class="px-5 py-2.5 whitespace-nowrap">{{ $h['tanggal']->translatedFormat('D, d M Y') }}</td>
                            <td class="px-5 py-2.5 text-center">{{ $h['transaksi'] }}</td>
                            @foreach (array_keys(\App\Models\Penjualan::METODE) as $kode)
                                <td class="px-5 py-2.5 text-right whitespace-nowrap">{{ $rp($h['metode'][$kode]) }}</td>
                            @endforeach
                            <td class="px-5 py-2.5 text-right whitespace-nowrap font-semibold">{{ $rp($h['total']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-[#faf6ef] font-bold">
                        <td class="px-5 py-3">Total {{ $namaBulan }}</td>
                        <td class="px-5 py-3 text-center">{{ $r['transaksi'] }}</td>
                        @foreach (array_keys(\App\Models\Penjualan::METODE) as $kode)
                            <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($totalMetode[$kode]) }}</td>
                        @endforeach
                        <td class="px-5 py-3 text-right whitespace-nowrap text-[#c2570c]">{{ $rp($r['penjualan']) }}</td>
                    </tr>
                </tfoot>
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

    {{-- Rincian transaksi --}}
    <div class="{{ $kartu }} overflow-hidden">
        <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Rincian transaksi</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Waktu</th>
                        <th class="px-5 py-3 font-semibold">Pesanan</th>
                        <th class="px-5 py-3 font-semibold">Pelanggan</th>
                        <th class="px-5 py-3 font-semibold">Metode</th>
                        <th class="px-5 py-3 font-semibold text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($transaksi as $t)
                        <tr>
                            <td class="px-5 py-2.5 whitespace-nowrap text-[#7a6a58]">{{ $t->tanggal?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="px-5 py-2.5 whitespace-nowrap font-semibold">
                                @if ($t->pesanan)
                                    <a href="{{ route('pesanans.show', $t->pesanan) }}" class="text-[#c2570c] hover:underline">{{ $t->pesanan->kode_pesanan }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-5 py-2.5">{{ $t->pesanan?->nama_pelanggan ?? '-' }}</td>
                            <td class="px-5 py-2.5 whitespace-nowrap">{{ \App\Models\Penjualan::METODE[$t->metode_bayar] ?? $t->metode_bayar }}</td>
                            <td class="px-5 py-2.5 text-right whitespace-nowrap font-semibold">{{ $rp($t->total) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#7a6a58]">Belum ada transaksi pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
