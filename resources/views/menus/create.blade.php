@extends('menus.layout')

@section('title', 'Tambah Menu')

@section('content')
    <div class="mb-6">
        <a href="{{ route('menus.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke daftar menu</a>
        <h1 class="text-2xl font-bold mt-1">Tambah Menu</h1>
    </div>

    <form method="POST" action="{{ route('menus.store') }}" enctype="multipart/form-data">
        @csrf
        @include('menus._form', ['menu' => null])
    </form>
@endsection
