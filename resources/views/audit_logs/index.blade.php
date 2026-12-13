@extends('menus.layout')

@section('title', 'Audit Log')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Audit Log &amp; Riwayat Pelayanan</h1>
            <p class="text-sm text-[#7a6a58]">Pantau siapa yang melayani pesanan pelanggan serta seluruh perubahan penting di panel.</p>
        </div>
    </div>

    {{-- Ringkasan Petugas yang Melayani Hari Ini --}}
    @if ($rekapHariIni->isNotEmpty())
        <div class="mb-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#7a6a58] mb-2.5">Aktivitas Pelayanan Hari Ini</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($rekapHariIni as $r)
                    <div class="bg-white border border-[#e8dfd2] rounded-2xl p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm truncate">{{ $r->nama_user }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $r->role_user === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ \App\Models\User::ROLE[$r->role_user] ?? $r->role_user }}
                            </span>
                        </div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-xl font-bold text-[#c2570c]">{{ $r->total_pesanan }}</span>
                            <span class="text-xs text-[#7a6a58]">pesanan dilayani ({{ $r->total_aksi }} aksi)</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('audit-logs.index') }}" class="bg-white border border-[#e8dfd2] rounded-2xl p-4 mb-4">
        <div class="grid sm:grid-cols-2 lg:grid-cols-6 gap-2.5">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, petugas, keterangan..."
                   class="lg:col-span-2 rounded-xl border border-[#e0d5c3] bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">

            <select name="id_user" class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                <option value="">Semua petugas</option>
                @foreach ($daftarPengguna as $u)
                    <option value="{{ $u->id_user }}" @selected((string) $idUser === (string) $u->id_user)>
                        {{ $u->nama }} ({{ \App\Models\User::ROLE[$u->role] ?? $u->role }})
                    </option>
                @endforeach
            </select>

            <select name="role" class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                <option value="">Semua peran</option>
                @foreach (\App\Models\User::ROLE as $kode => $label)
                    <option value="{{ $kode }}" @selected($role === $kode)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="entitas" class="rounded-xl border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\AuditLog::ENTITAS_LABEL as $kode => $label)
                    <option value="{{ $kode }}" @selected($entitas === $kode)>{{ $label }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-4 py-2 rounded-xl transition">
                    Filter
                </button>
                @if ($q !== '' || $idUser || $role || $entitas || $dari || $sampai)
                    <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 rounded-xl border border-[#e0d5c3] text-sm text-[#7a6a58] hover:bg-[#f7f5f2]">Reset</a>
                @endif
            </div>
        </div>

        <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-[#7a6a58]">
            <span>Rentang tanggal:</span>
            <input type="date" name="dari" value="{{ $dari }}" class="rounded-lg border border-[#e0d5c3] bg-white px-2.5 py-1.5 text-xs">
            <span>s.d.</span>
            <input type="date" name="sampai" value="{{ $sampai }}" class="rounded-lg border border-[#e0d5c3] bg-white px-2.5 py-1.5 text-xs">
        </div>
    </form>

    {{-- Tabel Audit Log --}}
    <div class="bg-white border border-[#e8dfd2] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Waktu (WIB)</th>
                        <th class="px-4 py-3 font-semibold">Petugas</th>
                        <th class="px-4 py-3 font-semibold">Aktivitas</th>
                        <th class="px-4 py-3 font-semibold">Referensi</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-4 py-3 font-semibold">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @forelse ($logs as $log)
                        @php
                            $aksiLabel = \App\Models\AuditLog::AKSI_LABEL[$log->aksi] ?? $log->aksi;
                            $roleCls = $log->role_user === 'admin'
                                ? 'bg-purple-100 text-purple-800'
                                : ($log->role_user === 'sales' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700');
                        @endphp
                        <tr class="hover:bg-[#fffaf2]">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-[#7a6a58]">
                                {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold">{{ $log->nama_user ?? 'Sistem' }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $roleCls }}">
                                    {{ \App\Models\User::ROLE[$log->role_user] ?? ucfirst((string) $log->role_user) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full bg-[#f6e7cf] text-[#8a4410] text-xs font-semibold">
                                    {{ $aksiLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs font-semibold">
                                @if ($log->entitas === 'pesanan' && $log->id_entitas)
                                    <a href="{{ route('pesanans.show', $log->id_entitas) }}" class="text-[#c2570c] hover:underline">
                                        {{ $log->kode_referensi ?? ('#' . $log->id_entitas) }}
                                    </a>
                                @else
                                    <span class="text-[#7a6a58]">{{ $log->kode_referensi ?? '-' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 min-w-[240px] text-[#2b2118]">
                                {{ $log->keterangan }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-[#a08a6e]">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-[#7a6a58]">
                                Belum ada catatan audit log yang sesuai filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($logs->hasPages())
        <div class="mt-4">{{ $logs->links() }}</div>
    @endif
@endsection
