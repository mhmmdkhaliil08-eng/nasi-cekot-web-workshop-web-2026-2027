@extends('menus.layout')

@section('title', 'Penjualan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Penjualan</h1>
        <p class="text-sm text-[#7a6a58]">Rekap transaksi dari pesanan yang sudah selesai.</p>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('penjualans.index') }}"
          class="bg-white border border-[#e8dfd2] rounded-2xl p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="dari" class="block text-xs font-semibold text-[#7a6a58] mb-1">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}"
                   class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        </div>
        <div>
            <label for="sampai" class="block text-xs font-semibold text-[#7a6a58] mb-1">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}"
                   class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        </div>
        <div>
            <label for="metode" class="block text-xs font-semibold text-[#7a6a58] mb-1">Metode bayar</label>
            <select id="metode" name="metode"
                    class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                <option value="">Semua</option>
                @foreach (\App\Models\Penjualan::METODE as $kode => $label)
                    <option value="{{ $kode }}" @selected($metode === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2 rounded-xl transition">
            Terapkan
        </button>
        <a href="{{ route('penjualans.index') }}" class="px-3 py-2 text-sm text-[#7a6a58] hover:underline">Bulan ini</a>
    </form>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid sm:grid-cols-3 gap-4 mb-4">
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
            <div class="text-xs text-[#7a6a58]">Total penjualan</div>
            <div class="text-2xl font-bold text-[#c2570c] mt-1">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
            <div class="text-xs text-[#7a6a58]">Jumlah transaksi</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
            <div class="text-xs text-[#7a6a58]">Rata-rata per transaksi</div>
            <div class="text-2xl font-bold mt-1">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Rincian per metode --}}
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        @foreach (\App\Models\Penjualan::METODE as $kode => $label)
            @php $row = $perMetode->get($kode); @endphp
            <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-semibold">{{ $label }}</span>
                    <span class="text-xs text-[#7a6a58]">{{ $row->jumlah ?? 0 }} transaksi</span>
                </div>
                <div class="font-bold mt-1">Rp {{ number_format($row->total ?? 0, 0, ',', '.') }}</div>
            </div>
        @endforeach
    </div>

    {{-- Tabel --}}
    <div class="bg-white border border-[#e8dfd2] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Pesanan</th>
                        <th class="px-4 py-3 font-semibold">Pelanggan</th>
                        <th class="px-4 py-3 font-semibold">Metode</th>
                        <th class="px-4 py-3 font-semibold text-right">Total</th>
                        <th class="px-4 py-3 font-semibold">Diproses oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($penjualans as $j)
                        <tr class="hover:bg-[#fffaf2]">
                            <td class="px-4 py-3 whitespace-nowrap text-[#7a6a58]">
                                {{ $j->tanggal?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-semibold">
                                @if ($j->pesanan)
                                    <a href="{{ route('pesanans.show', $j->pesanan) }}" class="text-[#c2570c] hover:underline">{{ $j->pesanan->kode_pesanan }}</a>
                                @else
                                    <span class="text-[#b5a58d]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $j->pesanan?->nama_pelanggan ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full bg-[#f6e7cf] text-[#8a4410] text-xs font-medium">
                                    {{ \App\Models\Penjualan::METODE[$j->metode_bayar] ?? $j->metode_bayar }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right font-semibold">
                                Rp {{ number_format($j->total, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-[#7a6a58]">
                                {{ $j->user?->nama ?? $j->user?->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-[#7a6a58]">
                                Belum ada penjualan pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($penjualans->hasPages())
        <div class="mt-4">{{ $penjualans->links() }}</div>
    @endif
@endsection
