@extends('menus.layout')

@section('title', 'Pengaturan')

@section('content')
    @php
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $input = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $kecil = 'rounded-lg border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $nilai = fn ($kunci, $bawaan) => old($kunci, $bawaan);
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold">Pengaturan</h1>
        <p class="text-sm text-[#7a6a58]">Jam buka toko, ongkos kirim, dan aturan pesanan.</p>
    </div>

    {{-- Status sekarang --}}
    <div class="mb-6 rounded-2xl border px-5 py-4 flex items-center gap-3
                {{ $status['buka'] ? 'border-green-200 bg-green-50 text-green-900' : 'border-red-200 bg-red-50 text-red-900' }}">
        <span class="w-3 h-3 rounded-full {{ $status['buka'] ? 'bg-green-500' : 'bg-red-500' }}"></span>
        <div>
            <div class="font-semibold">Toko saat ini: {{ $status['buka'] ? 'Buka' : 'Tutup' }}</div>
            <div class="text-sm">{{ $status['buka'] ? $status['info'] : $status['pesan'] }}</div>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <div class="font-semibold mb-1">Pengaturan belum bisa disimpan:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengaturan.simpan') }}" class="space-y-6 max-w-3xl">
        @csrf

        {{-- Tutup sementara --}}
        <div class="{{ $kartu }} p-5 space-y-4">
            <div class="font-semibold">Tutup sementara</div>

            <input type="hidden" name="toko_tutup_manual" value="0">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="toko_tutup_manual" value="1"
                       @checked($nilai('toko_tutup_manual', $tutupManual ? '1' : '0') === '1')
                       class="mt-0.5 rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
                <span>
                    <span class="block text-sm font-semibold">Toko tutup sekarang</span>
                    <span class="block text-xs text-[#7a6a58]">Mengabaikan jadwal di bawah, misalnya saat bahan habis atau ada keperluan mendadak.</span>
                </span>
            </label>

            <div>
                <label for="pesan_tutup" class="block text-sm font-semibold mb-1.5">Pesan untuk pelanggan</label>
                <input type="text" id="pesan_tutup" name="pesan_tutup" maxlength="255" class="{{ $input }}"
                       value="{{ $nilai('pesan_tutup', $pesanTutup) }}" placeholder="Contoh: Maaf, hari ini kami tutup. Buka lagi besok pukul 07.00.">
            </div>
        </div>

        {{-- Jam buka --}}
        <div class="{{ $kartu }} overflow-hidden">
            <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Jam buka</div>
            <table class="w-full text-sm">
                <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Hari</th>
                        <th class="px-5 py-3 font-semibold">Libur</th>
                        <th class="px-5 py-3 font-semibold">Buka</th>
                        <th class="px-5 py-3 font-semibold">Tutup</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0e8da]">
                    @foreach (\App\Services\Toko::HARI as $h => $namaHari)
                        <tr>
                            <td class="px-5 py-2.5 font-medium">{{ $namaHari }}</td>
                            <td class="px-5 py-2.5">
                                <input type="hidden" name="jam[{{ $h }}][libur]" value="0">
                                <input type="checkbox" name="jam[{{ $h }}][libur]" value="1"
                                       @checked((string) old("jam.$h.libur", $jadwal[$h]['libur'] ? '1' : '0') === '1')
                                       class="rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
                            </td>
                            <td class="px-5 py-2.5">
                                <input type="time" name="jam[{{ $h }}][buka]" value="{{ old("jam.$h.buka", $jadwal[$h]['buka']) }}" class="{{ $kecil }}">
                            </td>
                            <td class="px-5 py-2.5">
                                <input type="time" name="jam[{{ $h }}][tutup]" value="{{ old("jam.$h.tutup", $jadwal[$h]['tutup']) }}" class="{{ $kecil }}">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="px-5 py-3 text-xs text-[#7a6a58] border-t border-[#f0e8da]">
                Di luar jam ini, pesanan dari pelanggan di website otomatis ditolak. Pesanan yang dicatat admin tetap bisa dimasukkan kapan saja.
            </p>
        </div>

        {{-- Aturan pesanan --}}
        <div class="{{ $kartu }} p-5 space-y-4">
            <div class="font-semibold">Aturan pesanan dan ongkir</div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label for="minimum_order" class="block text-sm font-semibold mb-1.5">Minimum order</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                        <input type="number" id="minimum_order" name="minimum_order" min="0" step="1"
                               value="{{ $nilai('minimum_order', (int) $minimumOrder) }}"
                               class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                    </div>
                    <p class="text-xs text-[#7a6a58] mt-1">0 = tanpa minimum.</p>
                </div>
                <div>
                    <label for="gratis_ongkir_minimal" class="block text-sm font-semibold mb-1.5">Gratis ongkir mulai</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                        <input type="number" id="gratis_ongkir_minimal" name="gratis_ongkir_minimal" min="0" step="1"
                               value="{{ $nilai('gratis_ongkir_minimal', (int) $gratisMinimal) }}"
                               class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                    </div>
                    <p class="text-xs text-[#7a6a58] mt-1">0 = tidak ada gratis ongkir.</p>
                </div>
                <div>
                    <label for="ongkir_default" class="block text-sm font-semibold mb-1.5">Ongkir standar</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                        <input type="number" id="ongkir_default" name="ongkir_default" min="0" step="500"
                               value="{{ $nilai('ongkir_default', (int) $ongkirDefault) }}"
                               class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                    </div>
                    <p class="text-xs text-[#7a6a58] mt-1">Dipakai kalau tidak memilih zona.</p>
                </div>
            </div>
        </div>

        {{-- Zona --}}
        <div class="{{ $kartu }} overflow-hidden">
            <div class="px-5 py-4 border-b border-[#f0e8da]">
                <div class="font-semibold">Zona pengantaran</div>
                <div class="text-xs text-[#a08a6e]">Tarif ongkir per area. Isi baris kosong di bawah untuk menambah zona baru.</div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama zona</th>
                            <th class="px-5 py-3 font-semibold">Tarif (Rp)</th>
                            <th class="px-5 py-3 font-semibold">Aktif</th>
                            <th class="px-5 py-3 font-semibold">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0e8da]">
                        @foreach ($zonas as $z)
                            <tr>
                                <td class="px-5 py-2.5"><input type="text" name="zona[{{ $z->id_zona }}][nama]" maxlength="100" value="{{ old("zona.{$z->id_zona}.nama", $z->nama) }}" class="{{ $kecil }} w-full min-w-[160px]"></td>
                                <td class="px-5 py-2.5"><input type="number" name="zona[{{ $z->id_zona }}][tarif]" min="0" step="500" value="{{ old("zona.{$z->id_zona}.tarif", (int) $z->tarif) }}" class="{{ $kecil }} w-32"></td>
                                <td class="px-5 py-2.5">
                                    <input type="hidden" name="zona[{{ $z->id_zona }}][aktif]" value="0">
                                    <input type="checkbox" name="zona[{{ $z->id_zona }}][aktif]" value="1"
                                           @checked((string) old("zona.{$z->id_zona}.aktif", $z->aktif ? '1' : '0') === '1')
                                           class="rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
                                </td>
                                <td class="px-5 py-2.5">
                                    <input type="checkbox" name="zona[{{ $z->id_zona }}][hapus]" value="1"
                                           class="rounded border-[#d9c4a3] text-red-600 focus:ring-red-500">
                                </td>
                            </tr>
                        @endforeach

                        @for ($i = 0; $i < 3; $i++)
                            <tr class="bg-[#fffaf2]">
                                <td class="px-5 py-2.5"><input type="text" name="zona_baru[{{ $i }}][nama]" maxlength="100" value="{{ old("zona_baru.$i.nama") }}" placeholder="Zona baru" class="{{ $kecil }} w-full min-w-[160px]"></td>
                                <td class="px-5 py-2.5"><input type="number" name="zona_baru[{{ $i }}][tarif]" min="0" step="500" value="{{ old("zona_baru.$i.tarif") }}" placeholder="0" class="{{ $kecil }} w-32"></td>
                                <td class="px-5 py-2.5 text-xs text-[#a08a6e]" colspan="2">otomatis aktif</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
