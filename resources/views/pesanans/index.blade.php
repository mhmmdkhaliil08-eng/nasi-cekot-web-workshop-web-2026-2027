@extends('menus.layout')

@section('title', 'Pesanan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Pesanan</h1>
            <p class="text-sm text-[#7a6a58]">Pantau pesanan masuk dan ubah statusnya sampai selesai.</p>
        </div>
        <a href="{{ route('pesanans.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition">
            + Tambah Pesanan
        </a>
    </div>

    {{-- Filter status --}}
    @php
        $chipAktif = 'bg-[#c2570c] text-white border-[#c2570c]';
        $chipBiasa = 'bg-white text-[#2b2118] border-[#e0d5c3] hover:bg-[#faf6ef]';
    @endphp
    <div class="flex gap-2 overflow-x-auto pb-2 mb-3">
        <a href="{{ route('pesanans.index', array_filter(['q' => $q])) }}"
           class="shrink-0 px-4 py-1.5 rounded-full text-sm font-medium border transition {{ ! $status ? $chipAktif : $chipBiasa }}">
            Semua <span class="opacity-70">{{ $counts->sum() }}</span>
        </a>
        @foreach (\App\Models\Pesanan::STATUS as $kode => $label)
            <a href="{{ route('pesanans.index', array_filter(['status' => $kode, 'q' => $q])) }}"
               class="shrink-0 px-4 py-1.5 rounded-full text-sm font-medium border transition {{ $status === $kode ? $chipAktif : $chipBiasa }}">
                {{ $label }} <span class="opacity-70">{{ $counts->get($kode, 0) }}</span>
            </a>
        @endforeach
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('pesanans.index') }}" class="mb-4 flex gap-2">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, nama, atau nomor HP..."
               class="flex-1 sm:max-w-sm rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        <select name="bayar" onchange="this.form.submit()"
                class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
            <option value="">Semua pembayaran</option>
            @foreach (\App\Models\Pesanan::STATUS_BAYAR as $kode => $label)
                <option value="{{ $kode }}" @selected($bayar === $kode)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#f7f5f2]">Cari</button>
        @if ($q !== '')
            <a href="{{ route('pesanans.index', array_filter(['status' => $status])) }}" class="px-4 py-2.5 text-sm text-[#7a6a58] hover:underline self-center">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-[#e8dfd2] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Pelanggan</th>
                        <th class="px-4 py-3 font-semibold">Total</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Pembayaran</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($pesanans as $p)
                        <tr class="hover:bg-[#fffaf2] {{ $p->status === 'menunggu_konfirmasi' ? 'bg-amber-50/60' : '' }}">
                            <td class="px-4 py-3 whitespace-nowrap font-semibold">
                                <a href="{{ route('pesanans.show', $p) }}" class="text-[#c2570c] hover:underline">{{ $p->kode_pesanan }}</a>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-[#7a6a58]">
                                {{ $p->tanggal?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 min-w-[160px]">
                                <div class="font-medium">{{ $p->nama_pelanggan }}</div>
                                <div class="text-xs text-[#7a6a58]">{{ $p->no_hp }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-semibold">
                                Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                @include('pesanans._badge', ['status' => $p->status])
                                @if ($p->userKonfirmasi)
                                    <div class="mt-1 text-[11px] text-[#7a6a58]">Dilayani: <span class="font-medium text-[#2b2118]">{{ $p->userKonfirmasi->nama }}</span></div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @include('pesanans._badge_bayar', ['status' => $p->status_bayar])
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <a href="{{ route('pesanans.show', $p) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-[#e0d5c3] text-xs font-medium hover:bg-[#f7f5f2]">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-[#7a6a58]">
                                @if ($q !== '' || $status)
                                    Tidak ada pesanan yang cocok dengan filter ini.
                                @else
                                    Belum ada pesanan masuk.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pesanans->hasPages())
        <div class="mt-4">{{ $pesanans->links() }}</div>
    @endif
@endsection
