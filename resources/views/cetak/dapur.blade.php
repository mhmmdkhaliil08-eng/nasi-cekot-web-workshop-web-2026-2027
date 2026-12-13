<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dapur {{ $pesanan->kode_pesanan }}</title>
    @include('cetak._gaya')
</head>
<body>
    @include('cetak._bar', ['jenis' => 'dapur'])

    @php
        $antar   = ($pesanan->jenis_layanan ?? 'antar') !== 'ambil';
        $tanggal = $pesanan->tanggal?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i');
        $totalPorsi = (int) $pesanan->details->sum('qty');
    @endphp

    <div class="kertas w{{ $lebar }}">

        <div class="tengah tebal">STRUK DAPUR</div>
        <div class="kode-besar">{{ $pesanan->kode_pesanan }}</div>

        @if ($pesanan->status === 'dibatalkan')
            <div class="tengah tebal" style="border:2px solid #000; margin:4px 0; padding:2px;">*** DIBATALKAN, JANGAN DIBUAT ***</div>
        @endif

        <div class="layanan-besar">
            {{ $antar ? 'ANTAR' : 'AMBIL SENDIRI' }}@if ($antar && $pesanan->zona) - {{ strtoupper($pesanan->zona->nama) }}@endif
        </div>

        <div class="baris"><span>Waktu</span><span>{{ $tanggal }}</span></div>
        <div class="baris"><span>Pelanggan</span><span class="tebal">{{ $pesanan->nama_pelanggan }}</span></div>

        <div class="garis-tebal"></div>

        @foreach ($pesanan->details as $d)
            <div class="item-dapur">
                <span class="kotak"></span>
                <span class="qty">{{ $d->qty }}x</span>
                <span>{{ $d->menu?->nama_menu ?? 'Menu' }}</span>
            </div>
        @endforeach

        <div class="garis-tebal"></div>

        <div class="baris tebal"><span>Total porsi</span><span>{{ $totalPorsi }}</span></div>

        @if ($pesanan->catatan)
            <div class="catatan-box">Catatan: {{ $pesanan->catatan }}</div>
        @endif

        <div class="tengah kecil" style="margin-top:6px;">Dicetak {{ now('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
    </div>

    @if ($cetakOtomatis)
        <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
    @endif
</body>
</html>
