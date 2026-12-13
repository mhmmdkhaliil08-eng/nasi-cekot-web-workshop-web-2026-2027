@extends('menus.layout')

@section('title', 'Detail Menu - ' . ($menu?->nama_menu ?? 'Nasi Cekot'))

@section('content')
@php
    $labelClass = 'block text-xs font-bold uppercase tracking-wider text-[#7a6a58] mb-1';
    $valueClass = 'w-full rounded-xl border border-[#e8dfd2] bg-[#faf6ef] px-4 py-3 text-sm font-medium text-gray-800';
    $fotoUrl = $menu?->foto_url;
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold">Detail Menu</h1>
    <p class="text-sm text-[#7a6a58]">Informasi lengkap mengenai menu Nasi Cekot yang terdaftar.</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">

    {{-- Kolom kiri: informasi detail menu --}}
    <div class="lg:col-span-2 bg-white border border-[#e8dfd2] rounded-2xl p-6 space-y-5">
        <div>
            <span class="{{ $labelClass }}">Kode Menu</span>
            <div class="{{ $valueClass }}">
                {{ $menu?->kode_menu ?? '-' }}
            </div>
        </div>

        <div>
            <span class="{{ $labelClass }}">Nama Menu</span>
            <div class="{{ $valueClass }} text-base font-semibold">
                {{ $menu?->nama_menu ?? '-' }}
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <span class="{{ $labelClass }}">Kategori</span>
                <div class="{{ $valueClass }}">
                    {{ $menu?->kategori ?? 'Tanpa Kategori' }}
                </div>
            </div>

            <div>
                <span class="{{ $labelClass }}">Harga Jual</span>
                <div class="flex">
                    <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#e8dfd2] text-sm font-semibold text-[#5a4c3d]">Rp</span>
                    <div class="w-full rounded-r-xl border border-[#e0d5c3] bg-[#faf6ef] px-4 py-3 text-sm font-bold text-[#c2570c]">
                        {{ number_format($menu?->harga ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div>
            <span class="{{ $labelClass }}">Deskripsi Menu</span>
            <div class="w-full rounded-xl border border-[#e8dfd2] bg-[#faf6ef] px-4 py-3 text-sm text-gray-700 min-h-[120px] whitespace-pre-line">
                {{ $menu?->deskripsi ?? 'Tidak ada deskripsi untuk menu ini.' }}
            </div>
        </div>
    </div>

    {{-- Kolom kanan: visual & status --}}
    <div class="space-y-6">
        {{-- Box Foto --}}
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 flex flex-col items-center">
            <span class="block text-sm font-semibold mb-3 self-start">Foto Menu</span>

            <div class="aspect-square w-full rounded-xl overflow-hidden bg-[#f6e7cf] flex items-center justify-center border border-[#e8dfd2]">
                @if($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="{{ $menu?->nama_menu }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center p-4">
                        <svg class="mx-auto h-12 w-12 text-[#a08a6e] mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-xs text-[#a08a6e] font-medium">Belum ada foto produk</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Box Status Aktif --}}
        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
            <span class="{{ $labelClass }}">Status Katalog</span>
            <div class="mt-2 flex items-center gap-3">
                @if($menu?->status_aktif)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        Tampil di Katalog
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                        <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                        Disembunyikan
                    </span>
                @endif
            </div>
            <p class="text-xs text-[#7a6a58] mt-2.5">
                {{ $menu?->status_aktif ? 'Menu ini saat ini dapat dipesan oleh pelanggan.' : 'Menu ini disembunyikan karena stok habis atau sedang dinonaktifkan.' }}
            </p>
        </div>
    </div>
</div>

{{-- Tombol Aksi Akhir --}}
<div class="mt-6 flex items-center gap-3">
    <a href="{{ route('menus.edit', $menu) }}"
       class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition shadow-sm">
        Edit Menu
    </a>
    <a href="{{ route('menus.index') }}" 
       class="px-5 py-2.5 text-sm font-medium rounded-xl border border-[#e0d5c3] bg-white hover:bg-[#f7f5f2] text-gray-700 transition">
        Kembali ke Daftar
    </a>
</div>
@endsection
