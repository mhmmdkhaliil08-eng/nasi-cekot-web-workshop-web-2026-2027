@extends('menus.layout')

@section('title', 'Laba per Menu')

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $rpMin = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs((float) $n), 0, ',', '.');
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $pilih = 'rounded-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $namaBulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                      7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold">HPP dan Bahan</h1>
        <p class="text-sm text-[#7a6a58]">Laba kotor tiap menu dari pesanan yang sudah selesai.</p>
    </div>

    @include('hpp._tab', ['aktif' => 'laba'])

    <form method="GET" action="{{ route('hpp.laba') }}" class="mb-6 flex flex-wrap items-center gap-2">
        <select name="bulan" onchange="this.form.submit()" class="{{ $pilih }}">
            @foreach ($namaBulan as $no => $nama)
                <option value="{{ $no }}" @selected($no === $bulan)>{{ $nama }}</option>
            @endforeach
        </select>
        <select name="tahun" onchange="this.form.submit()" class="{{ $pilih }}">
            @foreach ($daftarTahun as $t)
                <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
            @endforeach
        </select>
    </form>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="{{ $kartu }} p-5">
            <div class="text-xs text-[#7a6a58]">Omzet menu {{ $namaBulan[0] ?? '' }}</div>
            <div class="text-xl font-bold text-[#c2570c] mt-1">{{ $rp($total['omzet']) }}</div>
        </div>
        <div class="{{ $kartu }} p-5">
            <div class="text-xs text-[#7a6a58]">Total HPP</div>
            <div class="text-xl font-bold text-[#3f6f95] mt-1">{{ $rp($total['hpp']) }}</div>
        </div>
        <div class="{{ $kartu }} p-5">
            <div class="text-xs text-[#7a6a58]">Laba kotor menu</div>
            <div class="text-xl font-bold mt-1 {{ $total['laba'] < 0 ? 'text-red-700' : 'text-green-700' }}">{{ $rpMin($total['laba']) }}</div>
        </div>
        <div class="{{ $kartu }} p-5">
            <div class="text-xs text-[#7a6a58]">Margin</div>
            <div class="text-xl font-bold mt-1">{{ $total['margin'] === null ? '-' : number_format($total['margin'], 1, ',', '.') . '%' }}</div>
        </div>
    </div>

    @if ($tanpaHpp > 0)
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 text-amber-900 px-4 py-3 text-sm">
            {{ $tanpaHpp }} menu terjual belum punya HPP, jadi belum masuk hitungan laba.
            <a href="{{ route('hpp.index', ['status' => 'belum']) }}" class="font-semibold underline">Isi resepnya</a>
        </div>
    @endif

    <div class="{{ $kartu }} overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Menu</th>
                        <th class="px-4 py-3 font-semibold text-center">Porsi terjual</th>
                        <th class="px-4 py-3 font-semibold text-right">Omzet</th>
                        <th class="px-4 py-3 font-semibold text-right">HPP</th>
                        <th class="px-4 py-3 font-semibold text-right">Laba kotor</th>
                        <th class="px-4 py-3 font-semibold text-right">Margin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($baris as $b)
                        <tr class="hover:bg-[#fffaf2]">
                            <td class="px-4 py-3 font-semibold">
                                {{ $b['nama'] }}
                                @if ($b['perkiraan'])
                                    <span class="ml-1 text-[10px] font-bold uppercase bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded-full" title="Sebagian pesanan dibuat sebelum HPP dicatat, dihitung dengan HPP menu saat ini">perkiraan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">{{ $b['qty'] }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($b['omzet']) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $b['hpp_total'] === null ? '-' : $rp($b['hpp_total']) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap font-semibold {{ ($b['laba'] ?? 0) < 0 ? 'text-red-700' : 'text-green-700' }}">
                                {{ $b['laba'] === null ? '-' : $rpMin($b['laba']) }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $b['margin'] === null ? '-' : number_format($b['margin'], 1, ',', '.') . '%' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-12 text-center text-[#7a6a58]">Belum ada pesanan selesai pada {{ $namaBulan[0] ?? '' }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-xs text-[#a08a6e] mt-3">
        HPP dicatat saat pesanan dibuat, jadi perubahan harga bahan tidak mengubah laba pesanan yang sudah lewat.
        Pesanan yang dibuat sebelum fitur ini aktif dihitung dengan HPP menu saat ini (ditandai "perkiraan").
        Ongkir tidak dihitung di sini karena bukan bagian dari menu.
    </p>
@endsection
