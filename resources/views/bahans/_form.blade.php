@php
    $input = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
    $uid = $bahan ? 'e' . $bahan->getKey() : 'baru';
@endphp

<div class="grid sm:grid-cols-3 gap-4">
    <div>
        <label for="nama-{{ $uid }}" class="block text-sm font-semibold mb-1.5">Nama bahan <span class="text-red-600">*</span></label>
        <input type="text" id="nama-{{ $uid }}" name="nama" required maxlength="100" value="{{ old('nama', $bahan?->nama) }}"
               class="{{ $input }}" placeholder="Contoh: Beras">
    </div>
    <div>
        <label for="satuan-{{ $uid }}" class="block text-sm font-semibold mb-1.5">Satuan <span class="text-red-600">*</span></label>
        <input type="text" id="satuan-{{ $uid }}" name="satuan" required maxlength="30" list="daftar-satuan" value="{{ old('satuan', $bahan?->satuan) }}"
               class="{{ $input }}" placeholder="kg, liter, butir...">
        <datalist id="daftar-satuan">
            @foreach (['kg', 'gram', 'liter', 'ml', 'butir', 'buah', 'ikat', 'bungkus', 'lembar', 'sachet', 'batang', 'siung'] as $s)
                <option value="{{ $s }}">
            @endforeach
        </datalist>
    </div>
    <div>
        <label for="harga-{{ $uid }}" class="block text-sm font-semibold mb-1.5">Harga per satuan <span class="text-red-600">*</span></label>
        <div class="flex">
            <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
            <input type="number" id="harga-{{ $uid }}" name="harga_satuan" required min="0" step="any"
                   value="{{ old('harga_satuan', $bahan ? (float) $bahan->harga_satuan : null) }}"
                   class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
        </div>
    </div>
</div>

{{-- Pembantu: hitung harga per satuan dari pembelian --}}
<div class="mt-4 rounded-xl bg-[#faf6ef] border border-[#e8dfd2] px-4 py-3">
    <div class="text-xs font-semibold text-[#7a6a58] mb-2">Bingung hitung harga per satuan? Isi dari pembelian:</div>
    <div class="flex flex-wrap items-center gap-2 text-sm">
        <span>Beli</span>
        <input type="number" id="beli-jumlah-{{ $uid }}" min="0" step="any" placeholder="25"
               class="w-24 rounded-lg border border-[#e0d5c3] bg-white px-3 py-1.5 text-sm">
        <span>satuan seharga Rp</span>
        <input type="number" id="beli-harga-{{ $uid }}" min="0" step="any" placeholder="350000"
               class="w-32 rounded-lg border border-[#e0d5c3] bg-white px-3 py-1.5 text-sm">
        <span id="beli-hasil-{{ $uid }}" class="font-semibold text-[#c2570c]"></span>
    </div>
</div>

<script>
    (function () {
        var uid = @json($uid);
        var jumlah = document.getElementById('beli-jumlah-' + uid);
        var harga = document.getElementById('beli-harga-' + uid);
        var hasil = document.getElementById('beli-hasil-' + uid);
        var tujuan = document.getElementById('harga-' + uid);

        function hitung() {
            var j = parseFloat(jumlah.value), h = parseFloat(harga.value);
            if (j > 0 && h >= 0) {
                var per = h / j;
                tujuan.value = Math.round(per * 100) / 100;
                hasil.textContent = '= Rp ' + Math.round(per).toLocaleString('id-ID') + ' per satuan';
            } else {
                hasil.textContent = '';
            }
        }

        jumlah.addEventListener('input', hitung);
        harga.addEventListener('input', hitung);
    })();
</script>
