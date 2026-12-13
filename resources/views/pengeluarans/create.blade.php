@extends('menus.layout')

@section('title', 'Tambah Pengeluaran')

@section('content')
    <div class="mb-6">
        <a href="{{ route('pengeluarans.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke daftar pengeluaran</a>
        <h1 class="text-2xl font-bold mt-1">Tambah Pengeluaran</h1>
    </div>

    <form method="POST" action="{{ route('pengeluarans.store') }}">
        @csrf
        @include('pengeluarans._form', ['pengeluaran' => null])
    </form>
@endsection
