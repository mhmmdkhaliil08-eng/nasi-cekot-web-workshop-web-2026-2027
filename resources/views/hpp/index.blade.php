@extends('menus.layout')

@section('title', 'HPP Menu')

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $pilih = 'rounded-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $label = ['belum' => 'Belum diisi', 'rugi' => 'Rugi', 'tipis' => 'Margin tipis', 'sehat' => 'Sehat'];
        $warna = [
            'belum' => 'bg-gray-100 text-gray-700',
            'rugi'  => 'bg-red-100 text-red-800',
            'tipis' => 'bg-amber-100 text-amber-800',
            'sehat' => 'bg-green-100 text-green-800',
        ];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold">HPP dan Bahan</h1>
        <p class="text-sm text-[#7a6a58]">Harga pokok per porsi tiap menu, supaya kelihatan menu mana yang benar-benar untung.</p>
    </div>

    @include('hpp._tab', ['aktif' => 'hpp'])

    @if (! $adaBahan)
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-900">
            <div class="font-semibold">Mulai dari daftar bahan baku</div>
            <div class="text-sm mt-0.5">
                Isi dulu bahan dan harganya (beras, ayam, telur, dan lain-lain), baru atur resep tiap menu.
                <a href="{{ route('bahans.index') }}" class="font-semibold underline">Buka Bahan Baku</a>
            </div>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="{{ $kartu }} p-5">
            <div class="text-xs text-[#7a6a58]">Margin rata-rata</div>
            <div class="text-xl font-bold mt-1">{{ $marginRata === null ? '-' : number_format($marginRata, 1, ',', '.') . '%' }}</div>
        </div>
        @foreach (['sehat', 'tipis', 'rugi', 'belum'] as $k)
            <a href="{{ route('hpp.index', ['status' => $k]) }}" class="{{ $kartu }} p-5 hover:shadow-sm transition">
                <div class="text-xs text-[#7a6a58]">{{ $label[$k] }}</div>
                <div class="text-xl font-bold mt-1 {{ $k === 'rugi' && ($hitung[$k] ?? 0) > 0 ? 'text-red-700' : '' }}">
                    {{ $hitung[$k] ?? 0 }} <span class="text-xs font-normal text-[#a08a6e]">menu</span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('hpp.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari menu..."
               class="flex-1 min-w-[160px] sm:max-w-xs {{ $pilih }}">
        <select name="status" onchange="this.form.submit()" class="{{ $pilih }}">
            <option value="">Semua status</option>
            @foreach ($label as $kode => $nama)
                <option value="{{ $kode }}" @selected($status === $kode)>{{ $nama }}</option>
            @endforeach
        </select>
        <select name="urut" onchange="this.form.submit()" class="{{ $pilih }}">
            <option value="nama" @selected($urut === 'nama')>Urut nama menu</option>
            <option value="margin_rendah" @selected($urut === 'margin_rendah')>Margin terendah dulu</option>
            <option value="margin_tinggi" @selected($urut === 'margin_tinggi')>Margin tertinggi dulu</option>
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#f7f5f2]">Cari</button>
        @if ($q !== '' || $status)
            <a href="{{ route('hpp.index') }}" class="px-3 py-2.5 text-sm text-[#7a6a58] hover:underline">Reset</a>
        @endif
    </form>

    <div class="{{ $kartu }} overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Menu</th>
                        <th class="px-4 py-3 font-semibold text-right">Harga jual</th>
                        <th class="px-4 py-3 font-semibold text-right">HPP / porsi</th>
                        <th class="px-4 py-3 font-semibold text-right">Laba / porsi</th>
                        <th class="px-4 py-3 font-semibold text-right">Margin</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($baris as $b)
                        <tr class="hover:bg-[#fffaf2] {{ $b['status'] === 'rugi' ? 'bg-red-50/60' : '' }}">
                            <td class="px-4 py-3 min-w-[170px]">
                                <div class="font-semibold">{{ $b['menu']->nama_menu }}</div>
                                <div class="text-xs text-[#a08a6e]">{{ $b['menu']->kategori ?: 'Lainnya' }}</div>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($b['harga']) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($b['hpp'] === null)
                                    <span class="text-[#c4b49c]">-</span>
                                @else
                                    <div class="font-semibold">{{ $rp($b['hpp']) }}</div>
                                    <div class="text-[11px] text-[#a08a6e]">bahan {{ $rp($b['bahan']) }}@if ($b['lain'] > 0) + lain {{ $rp($b['lain']) }}@endif</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap font-semibold {{ ($b['laba'] ?? 0) < 0 ? 'text-red-700' : 'text-green-700' }}">
                                @if ($b['laba'] === null) <span class="text-[#c4b49c] font-normal">-</span>
                                @else {{ $b['laba'] < 0 ? '-' : '' }}{{ $rp(abs($b['laba'])) }} @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                {{ $b['margin'] === null ? '-' : number_format($b['margin'], 1, ',', '.') . '%' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $warna[$b['status']] }}">{{ $label[$b['status']] }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('hpp.edit', $b['menu']) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-[#e0d5c3] text-xs font-medium hover:bg-[#f7f5f2]">
                                    {{ $b['hpp'] === null ? 'Isi resep' : 'Atur resep' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-12 text-center text-[#7a6a58]">Tidak ada menu yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-xs text-[#a08a6e] mt-3">
        Margin sehat mulai {{ \App\Services\Hpp::MARGIN_SEHAT }}% dari harga jual. Di bawah itu dianggap tipis, dan di bawah 0% berarti rugi per porsi.
    </p>
@endsection
