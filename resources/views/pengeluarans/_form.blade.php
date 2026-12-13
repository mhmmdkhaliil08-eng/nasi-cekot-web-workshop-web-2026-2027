@php
    $inputClass = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
@endphp

@if ($errors->any())
    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
        <div class="font-semibold mb-1">Data belum bisa disimpan:</div>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 space-y-4 max-w-2xl">

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="tanggal" class="block text-sm font-semibold mb-1.5">Tanggal <span class="text-red-600">*</span></label>
            <input type="date" id="tanggal" name="tanggal" required
                   value="{{ old('tanggal', $pengeluaran?->tanggal?->format('Y-m-d') ?? now('Asia/Jakarta')->format('Y-m-d')) }}"
                   class="{{ $inputClass }}">
        </div>

        <div>
            <label for="kategori" class="block text-sm font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
            <select id="kategori" name="kategori" required class="{{ $inputClass }}">
                <option value="">Pilih kategori...</option>
                @foreach (\App\Models\Pengeluaran::KATEGORI as $kode => $label)
                    <option value="{{ $kode }}" @selected(old('kategori', $pengeluaran?->kategori) === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label for="keterangan" class="block text-sm font-semibold mb-1.5">Keterangan <span class="text-red-600">*</span></label>
        <input type="text" id="keterangan" name="keterangan" required maxlength="255"
               value="{{ old('keterangan', $pengeluaran?->keterangan) }}" class="{{ $inputClass }}"
               placeholder="Contoh: Beli beras 25 kg">
    </div>

    <div>
        <label for="jumlah" class="block text-sm font-semibold mb-1.5">Jumlah <span class="text-red-600">*</span></label>
        <div class="flex">
            <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
            <input type="number" id="jumlah" name="jumlah" required min="1" step="1"
                   value="{{ old('jumlah', $pengeluaran ? (int) $pengeluaran->jumlah : null) }}"
                   class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40"
                   placeholder="350000">
        </div>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">
        Simpan
    </button>
    <a href="{{ route('pengeluarans.index') }}" class="px-5 py-2.5 text-sm rounded-xl border border-[#e0d5c3] bg-white hover:bg-[#f7f5f2]">Batal</a>
</div>
