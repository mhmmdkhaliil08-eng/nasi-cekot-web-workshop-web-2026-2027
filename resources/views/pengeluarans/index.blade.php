@extends('menus.layout')

@section('title', 'Pengeluaran')

@section('content')
    @php
        $warnaKategori = [
            'bahan_baku'  => 'bg-amber-100 text-amber-800',
            'operasional' => 'bg-blue-100 text-blue-800',
            'gaji'        => 'bg-purple-100 text-purple-800',
            'lainnya'     => 'bg-gray-100 text-gray-700',
        ];
        $inputClass = 'rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Pengeluaran</h1>
            <p class="text-sm text-[#7a6a58]">Catat belanja bahan baku dan biaya operasional usaha.</p>
        </div>
        <a href="{{ route('pengeluarans.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition">
            + Tambah Pengeluaran
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('pengeluarans.index') }}"
          class="bg-white border border-[#e8dfd2] rounded-2xl p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="dari" class="block text-xs font-semibold text-[#7a6a58] mb-1">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}" class="{{ $inputClass }}">
        </div>
        <div>
            <label for="sampai" class="block text-xs font-semibold text-[#7a6a58] mb-1">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="{{ $inputClass }}">
        </div>
        <div>
            <label for="kategori" class="block text-xs font-semibold text-[#7a6a58] mb-1">Kategori</label>
            <select id="kategori" name="kategori" class="{{ $inputClass }}">
                <option value="">Semua</option>
                @foreach (\App\Models\Pengeluaran::KATEGORI as $kode => $label)
                    <option value="{{ $kode }}" @selected($kategori === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[160px]">
            <label for="q" class="block text-xs font-semibold text-[#7a6a58] mb-1">Cari keterangan</label>
            <input type="text" id="q" name="q" value="{{ $q }}" placeholder="Contoh: beras" class="w-full {{ $inputClass }}">
        </div>
        <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2 rounded-xl transition">
            Terapkan
        </button>
        <a href="{{ route('pengeluarans.index') }}" class="px-3 py-2 text-sm text-[#7a6a58] hover:underline">Bulan ini</a>
    </form>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid sm:grid-cols-2 gap-4 mb-4">
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
            <div class="text-xs text-[#7a6a58]">Total pengeluaran</div>
            <div class="text-2xl font-bold text-[#c2570c] mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
            <div class="text-xs text-[#7a6a58]">Jumlah catatan</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($banyakCatatan, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Rincian per kategori --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach (\App\Models\Pengeluaran::KATEGORI as $kode => $label)
            @php $row = $perKategori->get($kode); @endphp
            <div class="bg-[#faf6ef] border border-[#e8dfd2] rounded-2xl px-5 py-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-semibold">{{ $label }}</span>
                    <span class="text-xs text-[#7a6a58]">{{ $row->banyak ?? 0 }}x</span>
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
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-4 py-3 font-semibold text-right">Jumlah</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($pengeluarans as $p)
                        <tr class="hover:bg-[#fffaf2]">
                            <td class="px-4 py-3 whitespace-nowrap text-[#7a6a58]">
                                {{ $p->tanggal?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $warnaKategori[$p->kategori] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ \App\Models\Pengeluaran::KATEGORI[$p->kategori] ?? $p->kategori }}
                                </span>
                            </td>
                            <td class="px-4 py-3 min-w-[200px]">{{ $p->keterangan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-right font-semibold">
                                Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <a href="{{ route('pengeluarans.edit', $p) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-[#e0d5c3] text-xs font-medium hover:bg-[#f7f5f2]">Edit</a>
                                <form method="POST" action="{{ route('pengeluarans.destroy', $p) }}" class="inline"
                                      onsubmit="return confirm('Hapus pengeluaran &quot;{{ addslashes($p->keterangan) }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-medium hover:bg-red-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-[#7a6a58]">
                                Belum ada pengeluaran pada rentang dan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pengeluarans->hasPages())
        <div class="mt-4">{{ $pengeluarans->links() }}</div>
    @endif
@endsection
