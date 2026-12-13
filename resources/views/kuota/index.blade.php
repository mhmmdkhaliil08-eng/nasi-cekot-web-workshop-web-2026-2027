@extends('menus.layout')

@section('title', 'Kuota Harian')

@section('content')
    @php
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $bisaEditKuota = auth()->user()?->isAdmin() ?? false;
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold">Kuota Harian</h1>
        <p class="text-sm text-[#7a6a58]">
            @if ($bisaEditKuota)
                Batasi jumlah porsi per menu setiap hari. Kuota otomatis penuh lagi tiap hari baru. Kosongkan kolom kuota kalau menu tidak dibatasi.
            @else
                Pantau sisa porsi menu hari ini. Perubahan kuota hanya dapat dilakukan oleh Admin.
            @endif
        </p>
        <p class="text-xs text-[#a08a6e] mt-1">Hari ini: {{ $tanggal }}</p>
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

    <form method="POST" action="{{ route('kuota.simpan') }}">
        @csrf

        <div class="{{ $kartu }} overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Menu</th>
                            <th class="px-5 py-3 font-semibold">Kuota per hari</th>
                            <th class="px-5 py-3 font-semibold text-center">Terjual hari ini</th>
                            <th class="px-5 py-3 font-semibold text-center">Sisa</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0e8da]">
                        @forelse ($baris as $b)
                            @php
                                $pesanKuota = old('kuota.' . $b['id'], $b['kuota']);
                                if ($b['kuota'] === null) {
                                    $statusLabel = 'Tanpa batas';
                                    $statusKelas = 'bg-gray-100 text-gray-700';
                                } elseif ($b['sisa'] <= 0) {
                                    $statusLabel = 'Habis';
                                    $statusKelas = 'bg-red-100 text-red-800';
                                } elseif ($b['sisa'] <= max(2, (int) ceil($b['kuota'] * 0.2))) {
                                    $statusLabel = 'Hampir habis';
                                    $statusKelas = 'bg-amber-100 text-amber-800';
                                } else {
                                    $statusLabel = 'Tersedia';
                                    $statusKelas = 'bg-green-100 text-green-800';
                                }
                            @endphp
                            <tr>
                                <td class="px-5 py-3 min-w-[180px]">
                                    <div class="font-medium">{{ $b['nama'] }}</div>
                                    <div class="text-xs text-[#a08a6e]">{{ $b['kategori'] }}</div>
                                </td>
                                <td class="px-5 py-3">
                                    @if ($bisaEditKuota)
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="kuota[{{ $b['id'] }}]" min="0" max="9999" step="1"
                                                   value="{{ $pesanKuota }}" placeholder="Tanpa batas"
                                                   class="w-28 rounded-lg border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                                            <span class="text-xs text-[#a08a6e]">porsi</span>
                                        </div>
                                    @else
                                        <span class="font-medium">{{ $b['kuota'] === null ? 'Tanpa batas' : $b['kuota'] . ' porsi' }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center">{{ $b['terjual'] }}</td>
                                <td class="px-5 py-3 text-center font-semibold">{{ $b['sisa'] === null ? '-' : $b['sisa'] }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusKelas }}">{{ $statusLabel }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-[#7a6a58]">
                                    Belum ada menu aktif. <a href="{{ route('menus.create') }}" class="text-[#c2570c] underline">Tambah menu</a> dulu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($baris->isNotEmpty() && $bisaEditKuota)
            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">
                    Simpan Kuota
                </button>
                <span class="text-xs text-[#7a6a58]">Pesanan yang dibatalkan otomatis mengembalikan kuotanya.</span>
            </div>
        @endif
    </form>
@endsection
