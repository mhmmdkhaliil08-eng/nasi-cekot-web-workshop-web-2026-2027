@extends('menus.layout')

@section('title', 'Bahan Baku')

@section('content')
    @php
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $input = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold">HPP dan Bahan</h1>
        <p class="text-sm text-[#7a6a58]">Daftar bahan baku dan harganya. Dipakai untuk menghitung HPP di resep menu.</p>
    </div>

    @include('hpp._tab', ['aktif' => 'bahan'])

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tambah bahan --}}
    <form method="POST" action="{{ route('bahans.store') }}" class="{{ $kartu }} p-5 mb-6">
        @csrf
        <div class="font-semibold mb-4">Tambah bahan baku</div>
        @include('bahans._form', ['bahan' => null])
        <div class="mt-4">
            <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">Simpan Bahan</button>
        </div>
    </form>

    <form method="GET" action="{{ route('bahans.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari bahan..."
               class="flex-1 sm:max-w-xs rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        <button type="submit" class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#f7f5f2]">Cari</button>
        @if ($q !== '')
            <a href="{{ route('bahans.index') }}" class="px-4 py-2.5 text-sm text-[#7a6a58] hover:underline self-center">Reset</a>
        @endif
    </form>

    <div class="{{ $kartu }} overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Bahan</th>
                        <th class="px-4 py-3 font-semibold text-right">Harga per satuan</th>
                        <th class="px-4 py-3 font-semibold text-center">Dipakai di</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($bahans as $b)
                        <tr class="hover:bg-[#fffaf2]">
                            <td class="px-4 py-3 font-semibold">{{ $b->nama }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($b->harga_satuan, 0, ',', '.') }}
                                <span class="text-xs text-[#a08a6e]">/ {{ $b->satuan }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">{{ $b->resep_count }} resep</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('bahans.edit', $b) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-[#e0d5c3] text-xs font-medium hover:bg-[#f7f5f2]">Edit</a>
                                <form method="POST" action="{{ route('bahans.destroy', $b) }}" class="inline"
                                      onsubmit="return confirm('Hapus bahan &quot;{{ addslashes($b->nama) }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-medium hover:bg-red-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-12 text-center text-[#7a6a58]">Belum ada bahan baku. Tambahkan lewat form di atas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($bahans->hasPages())
        <div class="mt-4">{{ $bahans->links() }}</div>
    @endif
@endsection
