@php
    $urlIni = $jenis === 'nota' ? route('pesanans.nota', $pesanan) : route('pesanans.dapur', $pesanan);
@endphp
<div class="bar no-print">
    <a href="{{ route('pesanans.show', $pesanan) }}">&larr; Kembali ke pesanan</a>

    <a class="tab {{ $jenis === 'nota' ? 'aktif' : '' }}" href="{{ route('pesanans.nota', $pesanan) }}">Nota pelanggan</a>
    <a class="tab {{ $jenis === 'dapur' ? 'aktif' : '' }}" href="{{ route('pesanans.dapur', $pesanan) }}">Struk dapur</a>

    <span class="jarak"></span>

    @if (session('success'))
        <span class="sukses">{{ session('success') }}</span>
    @endif

    <label for="pilih-lebar">Kertas</label>
    <select id="pilih-lebar" onchange="location.href = '{{ $urlIni }}?lebar=' + this.value;">
        <option value="58" @selected($lebar === '58')>Struk 58 mm</option>
        <option value="80" @selected($lebar === '80')>Struk 80 mm</option>
        <option value="a5" @selected($lebar === 'a5')>Kertas A5</option>
    </select>

    @if ($jenis === 'nota')
        <a href="{{ route('nota.pengaturan') }}">Info usaha</a>
    @endif

    <button type="button" class="utama" onclick="window.print()">Cetak</button>
</div>

<div class="petunjuk no-print">
    Di jendela cetak: pilih printer dan ukuran kertas yang sama dengan pilihan di atas, atur Margin ke "Tidak ada" (None),
    dan matikan "Header dan footer".
</div>
