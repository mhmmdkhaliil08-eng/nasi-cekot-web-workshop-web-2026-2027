<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $pesanan->kode_pesanan }}</title>
    @include('cetak._gaya')
</head>
<body>
    @include('cetak._bar', ['jenis' => 'nota'])

    @php
        $rp     = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $angka  = fn ($n) => number_format((float) $n, 0, ',', '.');
        $ongkir = (float) ($pesanan->ongkir ?? 0);
        $subtotal = (float) $pesanan->total_harga - $ongkir;
        $antar  = ($pesanan->jenis_layanan ?? 'antar') !== 'ambil';
        $lunas  = $pesanan->status_bayar === 'lunas';
        $tanggal = $pesanan->tanggal?->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i');
    @endphp

    <div class="kertas w{{ $lebar }}">

        <div class="tengah">
            <div class="judul">{{ $usaha['nama'] }}</div>
            @if ($usaha['alamat'] !== '') <div class="kecil">{{ $usaha['alamat'] }}</div> @endif
            @if ($usaha['telepon'] !== '') <div class="kecil">Telp/WA {{ $usaha['telepon'] }}</div> @endif
        </div>

        <div class="garis"></div>

        <div class="tengah tebal">NOTA PESANAN</div>
        @if ($pesanan->status === 'dibatalkan')
            <div class="tengah tebal" style="border:2px solid #000; margin:4px 0; padding:2px;">*** DIBATALKAN ***</div>
        @endif

        <div class="baris"><span>No</span><span class="tebal">{{ $pesanan->kode_pesanan }}</span></div>
        <div class="baris"><span>Tanggal</span><span>{{ $tanggal }}</span></div>
        <div class="baris"><span>Pelanggan</span><span>{{ $pesanan->nama_pelanggan }}</span></div>
        <div class="baris"><span>HP</span><span>{{ $pesanan->no_hp }}</span></div>
        <div class="baris">
            <span>Layanan</span>
            <span>{{ $antar ? 'Antar' : 'Ambil sendiri' }}@if ($antar && $pesanan->zona) ({{ $pesanan->zona->nama }})@endif</span>
        </div>
        @if ($antar)
            <div style="margin-top:2px;">Alamat: {{ $pesanan->alamat }}</div>
        @endif

        <div class="garis"></div>

        @foreach ($pesanan->details as $d)
            <div class="item-nama">{{ $d->menu?->nama_menu ?? 'Menu' }}</div>
            <div class="baris">
                <span>{{ $d->qty }} x {{ $angka($d->harga_satuan) }}</span>
                <span>{{ $angka($d->subtotal) }}</span>
            </div>
        @endforeach

        <div class="garis"></div>

        @if ($ongkir > 0 || ! $antar)
            <div class="baris"><span>Subtotal</span><span>{{ $rp($subtotal) }}</span></div>
            <div class="baris">
                <span>Ongkir</span>
                <span>{{ $ongkir > 0 ? $rp($ongkir) : ($antar ? 'Gratis' : '-') }}</span>
            </div>
        @endif
        <div class="baris total"><span>TOTAL</span><span>{{ $rp($pesanan->total_harga) }}</span></div>

        <div class="garis"></div>

        @foreach ($pesanan->pembayarans as $b)
            <div class="baris">
                <span>Bayar {{ \App\Models\Penjualan::METODE[$b->metode] ?? $b->metode }}</span>
                <span>{{ $rp($b->jumlah) }}</span>
            </div>
        @endforeach

        @if ($lunas)
            <div class="tengah tebal" style="margin-top:4px;">*** LUNAS ***</div>
        @elseif ($pesanan->status !== 'dibatalkan')
            <div class="baris tebal"><span>SISA BAYAR</span><span>{{ $rp($pesanan->sisa_bayar) }}</span></div>
        @endif

        @if ($pesanan->catatan)
            <div class="garis"></div>
            <div>Catatan: {{ $pesanan->catatan }}</div>
        @endif

        <div class="garis"></div>

        <div class="tengah">
            @if ($usaha['kaki'] !== '') <div>{{ $usaha['kaki'] }}</div> @endif
            <div class="kecil" style="margin-top:4px;">Dicetak {{ now('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    @if ($cetakOtomatis)
        <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
    @endif
</body>
</html>
