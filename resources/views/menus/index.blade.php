@extends('menus.layout')

@section('title', 'Kelola Menu')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Kelola Menu</h1>
            <p class="text-sm text-[#7a6a58]">Tambah, ubah, dan atur menu yang tampil di katalog.</p>
        </div>
        <a href="{{ route('menus.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-2xs transition">
            + Tambah Menu
        </a>
    </div>

    @php
        $kategoriVal = $kategori ?? '';
        $statusVal = $status ?? '';
        $kategoriOpts = $kategoriList ?? collect();
    @endphp

    {{-- Pencarian & Filter --}}
    <form method="GET" action="{{ route('menus.index') }}"
          class="bg-white border border-[#e8dfd2] rounded-2xl p-3.5 mb-5 shadow-2xs flex flex-wrap items-center gap-2.5">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="w-4 h-4 text-[#9c8a72] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau kode menu..."
                   class="w-full rounded-xl border border-[#e0d5c3] bg-[#faf8f5] pl-10 pr-4 py-2 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        </div>

        @if ($kategoriOpts->isNotEmpty())
            <select name="kategori"
                    class="rounded-xl border border-[#e0d5c3] bg-[#faf8f5] px-3.5 py-2 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                <option value="">Semua kategori</option>
                @foreach ($kategoriOpts as $kat)
                    <option value="{{ $kat }}" @selected($kategoriVal === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
        @endif

        <select name="status"
                class="rounded-xl border border-[#e0d5c3] bg-[#faf8f5] px-3.5 py-2 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
            <option value="">Semua status</option>
            <option value="aktif" @selected($statusVal === 'aktif')>Tampil</option>
            <option value="nonaktif" @selected($statusVal === 'nonaktif')>Disembunyikan</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-[#2b2118] hover:bg-[#3f3124] text-white text-sm font-semibold transition">
            Terapkan
        </button>

        @if ($q !== '' || $kategoriVal !== '' || $statusVal !== '')
            <a href="{{ route('menus.index') }}" class="px-3 py-2 text-sm text-[#7a6a58] hover:text-[#2b2118] hover:underline">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-[#e8dfd2] rounded-2xl shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] border-b border-[#efe7d8] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3.5 font-semibold">Foto</th>
                        <th class="px-4 py-3.5 font-semibold">Kode Menu</th>
                        <th class="px-4 py-3.5 font-semibold">Menu</th>
                        <th class="px-4 py-3.5 font-semibold">Kategori</th>
                        <th class="px-4 py-3.5 font-semibold">Harga</th>
                        <th class="px-4 py-3.5 font-semibold">Status</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($menus as $m)
                        @php $thumbUrl = $m->foto_url; @endphp
                        <tr class="hover:bg-[#fffaf2] transition">
                            <td class="px-4 py-3">
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#f6e7cf] border border-[#eadcc6] flex items-center justify-center shrink-0">
                                    @if ($thumbUrl)
                                        <img src="{{ $thumbUrl }}" alt="{{ $m->nama_menu }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-6 h-6 text-[#b99f7d]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 15l-5-5L5 20"/></svg>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block font-mono text-xs font-semibold bg-[#faf6ef] border border-[#e5d9c5] text-[#5a4c3d] px-2.5 py-1 rounded-lg">
                                    {{ $m->kode_menu }}
                                </span>
                            </td>

                            <td class="px-4 py-3 min-w-[220px]">
                                <div class="font-semibold text-[#2b2118]">{{ $m->nama_menu }}</div>
                                @if ($m->deskripsi)
                                    <div class="text-xs text-[#7a6a58] line-clamp-1 mt-0.5">{{ $m->deskripsi }}</div>
                                @endif
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($m->kategori)
                                    <span class="inline-block px-2.5 py-1 rounded-full bg-[#f6e7cf] text-[#8a4410] text-xs font-medium">{{ $m->kategori }}</span>
                                @else
                                    <span class="text-[#b5a58d]">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap font-semibold text-[#2b2118]">
                                Rp {{ number_format($m->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                <form method="POST" action="{{ route('menus.toggle', $m) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            title="Klik untuk {{ $m->status_aktif ? 'menyembunyikan' : 'menampilkan' }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold transition
                                                   {{ $m->status_aktif ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $m->status_aktif ? 'bg-green-600' : 'bg-gray-400' }}"></span>
                                        {{ $m->status_aktif ? 'Tampil' : 'Disembunyikan' }}
                                    </button>
                                </form>
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('menus.show', $m) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#e0d5c3] bg-[#faf6ef] text-[#6d5c4a] text-xs font-medium hover:bg-[#efe6d6] transition">
                                        Detail
                                    </a>

                                    <a href="{{ route('menus.edit', $m) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#e0d5c3] bg-white text-[#2b2118] text-xs font-medium hover:bg-[#f7f5f2] transition">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('menus.destroy', $m) }}" class="inline"
                                          onsubmit="return confirm('Hapus menu &quot;{{ addslashes($m->nama_menu) }}&quot;?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-red-200 bg-white text-red-700 text-xs font-medium hover:bg-red-50 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-[#7a6a58]">
                                @if ($q !== '' || $kategoriVal !== '' || $statusVal !== '')
                                    Tidak ada menu yang cocok dengan filter saat ini.
                                @else
                                    Belum ada menu. Klik <strong>+ Tambah Menu</strong> untuk mulai.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($menus->hasPages())
        <div class="mt-4">{{ $menus->links() }}</div>
    @endif
@endsection
