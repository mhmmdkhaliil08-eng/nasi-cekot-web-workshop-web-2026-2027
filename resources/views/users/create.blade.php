@extends('menus.layout')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke daftar pengguna</a>
        <h1 class="text-2xl font-bold mt-1">Tambah Pengguna</h1>
    </div>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form', ['user' => null])
    </form>
@endsection
