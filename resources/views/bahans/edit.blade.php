@extends('menus.layout')

@section('title', 'Edit Bahan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('bahans.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke bahan baku</a>
        <h1 class="text-2xl font-bold mt-1">Edit {{ $bahan->nama }}</h1>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($menuDipakai->isNotEmpty())
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 text-amber-900 px-4 py-3 text-sm max-w-3xl">
            Bahan ini dipakai di: <strong>{{ $menuDipakai->implode(', ') }}</strong>.
            Mengubah harga akan mengubah HPP menu-menu itu untuk pesanan berikutnya. Pesanan yang sudah dibuat tidak berubah.
        </div>
    @endif

    <form method="POST" action="{{ route('bahans.update', $bahan) }}" class="bg-white border border-[#e8dfd2] rounded-2xl p-5 max-w-3xl">
        @csrf
        @method('PUT')
        @include('bahans._form', ['bahan' => $bahan])
        <div class="mt-4 flex items-center gap-3">
            <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">Simpan</button>
            <a href="{{ route('bahans.index') }}" class="px-5 py-2.5 text-sm rounded-xl border border-[#e0d5c3] bg-white hover:bg-[#f7f5f2]">Batal</a>
        </div>
    </form>
@endsection
