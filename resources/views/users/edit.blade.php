@extends('menus.layout')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke daftar pengguna</a>
        <h1 class="text-2xl font-bold mt-1">Edit Pengguna</h1>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('users._form', ['user' => $user])
    </form>
@endsection
