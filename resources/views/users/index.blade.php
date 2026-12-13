@extends('menus.layout')

@section('title', 'Pengguna')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Pengguna</h1>
            <p class="text-sm text-[#7a6a58]">Kelola akun admin dan sales yang bisa masuk ke panel ini.</p>
        </div>
        <a href="{{ route('users.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition">
            + Tambah Pengguna
        </a>
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau username..."
               class="flex-1 sm:max-w-xs rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        <button type="submit" class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#f7f5f2]">Cari</button>
        @if ($q !== '')
            <a href="{{ route('users.index') }}" class="px-4 py-2.5 text-sm text-[#7a6a58] hover:underline self-center">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-[#e8dfd2] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Username</th>
                        <th class="px-4 py-3 font-semibold">Peran</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($users as $u)
                        <tr class="hover:bg-[#fffaf2]">
                            <td class="px-4 py-3 font-semibold min-w-[160px]">{{ $u->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-[#7a6a58]">{{ $u->username }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ \App\Models\User::ROLE[$u->role] ?? $u->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <form method="POST" action="{{ route('users.toggle', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            title="Klik untuk {{ $u->status_aktif ? 'menonaktifkan' : 'mengaktifkan' }}"
                                            class="px-3 py-1 rounded-full text-xs font-semibold transition
                                                   {{ $u->status_aktif ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                                        {{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <a href="{{ route('users.edit', $u) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-[#e0d5c3] text-xs font-medium hover:bg-[#f7f5f2]">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline"
                                      onsubmit="return confirm('Hapus pengguna &quot;{{ addslashes($u->nama) }}&quot;?');">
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
                                @if ($q !== '')
                                    Tidak ada pengguna yang cocok dengan "{{ $q }}".
                                @else
                                    Belum ada pengguna.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div class="mt-4">{{ $users->links() }}</div>
    @endif
@endsection
