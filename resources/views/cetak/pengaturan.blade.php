@extends('menus.layout')

@section('title', 'Info Nota')

@section('content')
    @php
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
        $input = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $nilaiAktif = fn ($kunci) => old($kunci, $nilai[$kunci]);
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold">Info Nota</h1>
        <p class="text-sm text-[#7a6a58]">Tulisan yang tampil di nota pelanggan, dan ukuran kertas bawaan untuk nota dan struk dapur.</p>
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

    <form method="POST" action="{{ route('nota.pengaturan.simpan') }}" class="space-y-6 max-w-2xl">
        @csrf

        <div class="{{ $kartu }} p-5 space-y-4">
            <div class="font-semibold">Info usaha di nota</div>

            <div>
                <label for="usaha_nama" class="block text-sm font-semibold mb-1.5">Nama usaha</label>
                <input type="text" id="usaha_nama" name="usaha_nama" maxlength="100" value="{{ $nilaiAktif('usaha_nama') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="usaha_alamat" class="block text-sm font-semibold mb-1.5">Alamat</label>
                <input type="text" id="usaha_alamat" name="usaha_alamat" maxlength="255" value="{{ $nilaiAktif('usaha_alamat') }}" class="{{ $input }}"
                       placeholder="Contoh: Jl. Merdeka No. 10, Meulaboh">
            </div>
            <div>
                <label for="usaha_telepon" class="block text-sm font-semibold mb-1.5">Nomor telepon / WhatsApp</label>
                <input type="text" id="usaha_telepon" name="usaha_telepon" maxlength="30" value="{{ $nilaiAktif('usaha_telepon') }}" class="{{ $input }}"
                       placeholder="08xxxxxxxxxx">
            </div>
            <div>
                <label for="nota_catatan_kaki" class="block text-sm font-semibold mb-1.5">Tulisan di bagian bawah nota</label>
                <input type="text" id="nota_catatan_kaki" name="nota_catatan_kaki" maxlength="255" value="{{ $nilaiAktif('nota_catatan_kaki') }}" class="{{ $input }}"
                       placeholder="Terima kasih sudah memesan!">
            </div>
        </div>

        <div class="{{ $kartu }} p-5 space-y-4">
            <div class="font-semibold">Ukuran kertas bawaan</div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="nota_lebar" class="block text-sm font-semibold mb-1.5">Nota pelanggan</label>
                    <select id="nota_lebar" name="nota_lebar" class="{{ $input }}">
                        @foreach (['58' => 'Struk 58 mm', '80' => 'Struk 80 mm', 'a5' => 'Kertas A5'] as $kode => $label)
                            <option value="{{ $kode }}" @selected((string) $nilaiAktif('nota_lebar') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="dapur_lebar" class="block text-sm font-semibold mb-1.5">Struk dapur</label>
                    <select id="dapur_lebar" name="dapur_lebar" class="{{ $input }}">
                        @foreach (['58' => 'Struk 58 mm', '80' => 'Struk 80 mm', 'a5' => 'Kertas A5'] as $kode => $label)
                            <option value="{{ $kode }}" @selected((string) $nilaiAktif('dapur_lebar') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <p class="text-xs text-[#7a6a58]">Ukuran ini bisa diganti sementara langsung di halaman cetak.</p>
        </div>

        <div>
            <button type="submit" class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">Simpan</button>
        </div>
    </form>
@endsection
