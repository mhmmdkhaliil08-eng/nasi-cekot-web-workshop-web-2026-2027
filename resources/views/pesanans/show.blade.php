@extends('menus.layout')

@section('title', 'Detail Pesanan')

@section('content')
    @php
        $alur     = \App\Models\Pesanan::ALUR;
        $posisi   = array_search($pesanan->status, $alur, true);
        $final    = in_array($pesanan->status, ['selesai', 'dibatalkan'], true);
        $next     = $pesanan->status_berikutnya;
        $batal    = $pesanan->status === 'dibatalkan';
    @endphp

    <div class="mb-6">
        <a href="{{ route('pesanans.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke daftar pesanan</a>
        <div class="flex flex-wrap items-center gap-3 mt-1">
            <h1 class="text-2xl font-bold">{{ $pesanan->kode_pesanan }}</h1>
            @include('pesanans._badge', ['status' => $pesanan->status])
            @include('pesanans._badge_bayar', ['status' => $pesanan->status_bayar])
        </div>
        <p class="text-sm text-[#7a6a58] mt-1">
            Dipesan {{ $pesanan->tanggal?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}
            @if ($pesanan->userKonfirmasi)
                &middot; Dilayani oleh <span class="font-semibold text-[#2b2118]">{{ $pesanan->userKonfirmasi->nama }}</span>
                ({{ \App\Models\User::ROLE[$pesanan->userKonfirmasi->role] ?? $pesanan->userKonfirmasi->role }})
            @endif
        </p>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- KIRI: item & pelanggan --}}
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white border border-[#e8dfd2] rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Item pesanan</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Menu</th>
                                <th class="px-5 py-3 font-semibold text-right">Harga</th>
                                <th class="px-5 py-3 font-semibold text-center">Qty</th>
                                <th class="px-5 py-3 font-semibold text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f0e8da]">
                            @foreach ($pesanan->details as $d)
                                <tr>
                                    <td class="px-5 py-3 font-medium">{{ $d->menu?->nama_menu ?? 'Menu #' . $d->id_menu }}</td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-center">{{ $d->qty }}</td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap font-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-[#faf6ef]">
                                <td colspan="3" class="px-5 pt-3 pb-1 text-right text-[#7a6a58]">Subtotal menu</td>
                                <td class="px-5 pt-3 pb-1 text-right whitespace-nowrap">Rp {{ number_format($pesanan->total_harga - $pesanan->ongkir, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="bg-[#faf6ef]">
                                <td colspan="3" class="px-5 py-1 text-right text-[#7a6a58]">
                                    Ongkir 
                                    @if ($pesanan->zona) 
                                     ({{ $pesanan->zona->nama }})
                                    @endif
                                </td>
                                <td class="px-5 py-1 text-right whitespace-nowrap">
                                    @if ($pesanan->ongkir > 0)
                                        Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}
                                    @else
                                        {{ $pesanan->jenis_layanan === 'ambil' ? 'Ambil sendiri' : 'Gratis' }}
                                    @endif
                                </td>
                            </tr>
                            <tr class="bg-[#faf6ef]">
                                <td colspan="3" class="px-5 py-3 text-right font-semibold">Total</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap text-base font-bold text-[#c2570c]">
                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="font-semibold">Data pelanggan</div>
                    <a href="{{ $pesanan->wa_link }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#1fa855] hover:bg-[#188f47] text-white text-xs font-semibold transition">
                        Hubungi via WhatsApp
                    </a>
                </div>
                <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-[#7a6a58]">Nama</dt>
                        <dd class="font-medium">{{ $pesanan->nama_pelanggan }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#7a6a58]">Nomor HP</dt>
                        <dd class="font-medium">{{ $pesanan->no_hp }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[#7a6a58]">Alamat pengantaran</dt>
                        <dd class="font-medium whitespace-pre-line">{{ $pesanan->alamat }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#7a6a58]">Layanan</dt>
                        <dd class="font-medium">
                            {{ $pesanan->jenis_layanan === 'ambil' ? 'Ambil sendiri' : 'Antar' }}@if ($pesanan->zona) &middot; {{ $pesanan->zona->nama }}@endif
                        </dd>
                    </div>
                    @if ($pesanan->catatan)
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-[#7a6a58]">Catatan</dt>
                            <dd class="font-medium whitespace-pre-line">{{ $pesanan->catatan }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div class="font-semibold">Riwayat pelayanan &amp; audit</div>
                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('audit-logs.index', ['q' => $pesanan->kode_pesanan]) }}" class="text-xs text-[#c2570c] hover:underline">
                            Buka di Audit Log
                        </a>
                    @endif
                </div>

                @if ($pesanan->auditLogs->isNotEmpty())
                    <ul class="divide-y divide-[#f0e8da] text-sm">
                        @foreach ($pesanan->auditLogs as $log)
                            <li class="py-2.5 flex items-start justify-between gap-4">
                                <div>
                                    <div class="font-medium text-[#2b2118]">{{ $log->keterangan }}</div>
                                    <div class="text-xs text-[#7a6a58] mt-0.5">
                                        Petugas: <span class="font-semibold text-[#2b2118]">{{ $log->nama_user ?? 'Sistem' }}</span>
                                        ({{ \App\Models\User::ROLE[$log->role_user] ?? ucfirst((string) $log->role_user) }})
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs text-[#a08a6e] whitespace-nowrap">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-xs text-[#7a6a58]">Belum ada riwayat aktivitas petugas tercatat pada pesanan ini.</p>
                @endif
            </div>
        </div>

        {{-- KANAN: status --}}
        <div class="space-y-6">
            <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
                <div class="font-semibold mb-4">Status pesanan</div>

                @if ($batal)
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
                        Pesanan ini dibatalkan.
                    </div>
                @endif

                <ol class="space-y-3 mb-5">
                    @foreach ($alur as $i => $kode)
                        @php
                            $selesaiLangkah = ! $batal && $posisi !== false && $i < $posisi;
                            $sekarang       = ! $batal && $i === $posisi;
                        @endphp
                        <li class="flex items-center gap-3 text-sm">
                            <span class="flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold shrink-0
                                {{ $selesaiLangkah ? 'bg-green-500 text-white' : ($sekarang ? 'bg-[#c2570c] text-white' : 'bg-[#efe6d6] text-[#a08a6e]') }}">
                                @if ($selesaiLangkah) &#10003; @else {{ $i + 1 }} @endif
                            </span>
                            <span class="{{ $sekarang ? 'font-semibold' : ($selesaiLangkah ? 'text-[#2b2118]' : 'text-[#a08a6e]') }}">
                                {{ \App\Models\Pesanan::STATUS[$kode] }}
                            </span>
                        </li>
                    @endforeach
                </ol>

                @if (! $final && $next)
                    <form method="POST" action="{{ route('pesanans.status', $pesanan) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="aksi" value="lanjut">

                        @if ($next === 'selesai')
                            @if ($pesanan->sisa_bayar > 0)
                                <div>
                                    <label for="metode_bayar" class="block text-sm font-semibold mb-1.5">
                                        Sisa Rp {{ number_format($pesanan->sisa_bayar, 0, ',', '.') }} dibayar dengan
                                    </label>
                                    <select id="metode_bayar" name="metode_bayar" required
                                            class="w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                                        <option value="">Pilih metode...</option>
                                        @foreach (\App\Models\Penjualan::METODE as $kode => $label)
                                            <option value="{{ $kode }}" @selected(old('metode_bayar') === $kode)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('metode_bayar')
                                        <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                                    @enderror
                                    <p class="text-xs text-[#7a6a58] mt-1.5">Sisa pembayaran otomatis dicatat, lalu pesanan masuk ke Penjualan.</p>
                                </div>
                            @else
                                <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 px-4 py-3 text-sm">
                                    Pesanan sudah lunas. Tidak ada pembayaran tersisa.
                                </div>
                            @endif
                        @endif

                        <button type="submit"
                                class="w-full bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-3 rounded-xl transition">
                            {{ \App\Models\Pesanan::AKSI_LABEL[$next] }}
                        </button>
                    </form>
                @endif

                @if (! $final)
                    <form method="POST" action="{{ route('pesanans.status', $pesanan) }}" class="mt-3"
                          onsubmit="return confirm('Batalkan pesanan {{ $pesanan->kode_pesanan }}?');">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="aksi" value="batal">
                        <button type="submit"
                                class="w-full border border-red-200 text-red-700 hover:bg-red-50 font-medium text-sm px-5 py-2.5 rounded-xl transition">
                            Batalkan Pesanan
                        </button>
                    </form>
                @endif

                @if ($pesanan->status === 'selesai' && $pesanan->penjualan)
                    <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 px-4 py-3 text-sm">
                        Tercatat di penjualan:
                        <strong>Rp {{ number_format($pesanan->penjualan->total, 0, ',', '.') }}</strong>
                        ({{ \App\Models\Penjualan::METODE[$pesanan->penjualan->metode_bayar] ?? $pesanan->penjualan->metode_bayar }}).
                        <a href="{{ route('penjualans.index') }}" class="underline">Lihat penjualan</a>
                    </div>
                @endif
            </div>

            @php
                $bisaBayar = ! $final;
                $sisaBayar = $pesanan->sisa_bayar;
            @endphp
            <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="font-semibold">Pembayaran</div>
                    @include('pesanans._badge_bayar', ['status' => $pesanan->status_bayar])
                </div>

                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-[#7a6a58]">Total tagihan</dt>
                        <dd class="font-semibold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#7a6a58]">Sudah dibayar</dt>
                        <dd class="font-semibold text-green-700">Rp {{ number_format($pesanan->total_dibayar, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-[#f0e8da] pt-2">
                        <dt class="text-[#7a6a58]">Sisa</dt>
                        <dd class="font-bold {{ $sisaBayar > 0 ? 'text-[#c2570c]' : 'text-green-700' }}">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                @if ($pesanan->pembayarans->isNotEmpty())
                    <ul class="mt-4 divide-y divide-[#f0e8da] border-t border-[#f0e8da] text-sm">
                        @foreach ($pesanan->pembayarans as $b)
                            <li class="flex items-start justify-between gap-3 py-2.5">
                                <div class="min-w-0">
                                    <div class="font-medium">
                                        Rp {{ number_format($b->jumlah, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-[#7a6a58]">&middot; {{ \App\Models\Penjualan::METODE[$b->metode] ?? $b->metode }}</span>
                                    </div>
                                    <div class="text-xs text-[#a08a6e]">
                                        {{ $b->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}@if ($b->user) &middot; oleh {{ $b->user->nama }}@endif @if ($b->catatan) &middot; {{ $b->catatan }}@endif
                                    </div>
                                </div>
                                @if ($bisaBayar && auth()->user()?->isAdmin())
                                    <form method="POST" action="{{ route('pembayarans.destroy', $b) }}"
                                          onsubmit="return confirm('Hapus catatan pembayaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-700 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($bisaBayar && $sisaBayar > 0)
                    <form method="POST" action="{{ route('pesanans.pembayaran.store', $pesanan) }}"
                          class="mt-4 space-y-3 border-t border-[#f0e8da] pt-4">
                        @csrf
                        <div class="text-sm font-semibold">Catat pembayaran</div>

                        <div>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                                <input type="number" name="jumlah" min="1" step="1" required
                                       value="{{ old('jumlah', (int) $sisaBayar) }}"
                                       class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                            </div>
                            @error('jumlah')
                                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <select name="metode" required
                                    class="w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                                @foreach (\App\Models\Penjualan::METODE as $kode => $label)
                                    <option value="{{ $kode }}" @selected(old('metode') === $kode)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('metode')
                                <p class="text-xs text-red-700 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <input type="text" name="catatan" maxlength="255" value="{{ old('catatan') }}" placeholder="Catatan (opsional), mis. DP via transfer"
                               class="w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">

                        <button type="submit"
                                class="w-full bg-[#1fa855] hover:bg-[#188f47] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition">
                            Catat Pembayaran
                        </button>
                    </form>
                @endif
            </div>

            <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5">
                <div class="font-semibold mb-4">Cetak</div>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('pesanans.nota', $pesanan) }}" target="_blank" rel="noopener"
                       class="text-center px-3 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-semibold hover:bg-[#faf6ef] transition">
                        Nota pelanggan
                    </a>
                    <a href="{{ route('pesanans.dapur', $pesanan) }}" target="_blank" rel="noopener"
                       class="text-center px-3 py-2.5 rounded-xl bg-[#c2570c] hover:bg-[#a84a0a] text-white text-sm font-semibold transition">
                        Struk dapur
                    </a>
                </div>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('nota.pengaturan') }}" class="inline-block mt-3 text-xs text-[#7a6a58] hover:underline">
                        Atur info usaha dan ukuran kertas
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
