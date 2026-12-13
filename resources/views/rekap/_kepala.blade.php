@php
    $sekarangWib = now('Asia/Jakarta');
    $bulanTab = $bulan ?? ($tahun === $sekarangWib->year ? $sekarangWib->month : 1);
    $namaBulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                  7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];

    $tab = [
        'tahunan'     => ['Rekap Tahunan',   route('rekap.index', ['tahun' => $tahun])],
        'ringkasan'   => ['Ringkasan Bulan', route('rekap.ringkasan', ['tahun' => $tahun, 'bulan' => $bulanTab])],
        'penjualan'   => ['Penjualan',       route('rekap.penjualan', ['tahun' => $tahun, 'bulan' => $bulanTab])],
        'pengeluaran' => ['Pengeluaran',     route('rekap.pengeluaran', ['tahun' => $tahun, 'bulan' => $bulanTab])],
    ];

    $aksi = match ($aktif) {
        'tahunan'     => route('rekap.index'),
        'ringkasan'   => route('rekap.ringkasan'),
        'penjualan'   => route('rekap.penjualan'),
        'pengeluaran' => route('rekap.pengeluaran'),
    };

    $pilih = 'rounded-xl border border-[#e0d5c3] bg-white px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
@endphp

<style>
    .hanya-cetak { display: none; }
    @media print {
        #sidebar, #overlay, header, .no-print { display: none !important; }
        .hanya-cetak { display: block; }
        body { background: #fff !important; }
        main { padding: 0 !important; max-width: none !important; }
        .kartu-cetak { break-inside: avoid; }
    }
</style>

<div class="no-print mb-6">
    <h1 class="text-2xl font-bold">Rekap</h1>
    
    {{-- Tab --}}
    <div class="flex flex-wrap gap-2 mt-4">
        @foreach ($tab as $kode => [$label, $url])
            <a href="{{ $url }}"
               class="px-4 py-2 rounded-full text-sm font-semibold border transition
                      {{ $aktif === $kode ? 'bg-[#c2570c] text-white border-[#c2570c]' : 'bg-white text-[#2b2118] border-[#e0d5c3] hover:bg-[#faf6ef]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Pilih periode, unduh, cetak --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
        <div class="flex flex-wrap items-center gap-2">
            @if (! empty($sebelum))
                <a href="{{ $aksi }}?tahun={{ $sebelum['tahun'] }}&bulan={{ $sebelum['bulan'] }}" title="{{ $sebelum['label'] }}"
                   class="px-3 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#faf6ef] transition">&larr;</a>
            @endif

            <form method="GET" action="{{ $aksi }}" class="flex flex-wrap items-center gap-2">
                @if ($aktif !== 'tahunan')
                    <select name="bulan" onchange="this.form.submit()" class="{{ $pilih }}">
                        @foreach ($namaBulan as $no => $nama)
                            <option value="{{ $no }}" @selected($no === $bulan)>{{ $nama }}</option>
                        @endforeach
                    </select>
                @endif
                <select name="tahun" onchange="this.form.submit()" class="{{ $pilih }}">
                    @foreach ($daftarTahun as $t)
                        <option value="{{ $t }}" @selected($t === $tahun)>{{ $aktif === 'tahunan' ? 'Tahun ' : '' }}{{ $t }}</option>
                    @endforeach
                </select>
            </form>

            @if ($aktif !== 'tahunan')
                @if (! empty($berikut))
                    <a href="{{ $aksi }}?tahun={{ $berikut['tahun'] }}&bulan={{ $berikut['bulan'] }}" title="{{ $berikut['label'] }}"
                       class="px-3 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-medium hover:bg-[#faf6ef] transition">&rarr;</a>
                @endif
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $urlExport }}"
               class="px-4 py-2.5 rounded-xl border border-[#e0d5c3] bg-white text-sm font-semibold hover:bg-[#faf6ef] transition">Unduh CSV (Excel)</a>
            <button type="button" onclick="window.print()"
                    class="px-4 py-2.5 rounded-xl bg-[#c2570c] hover:bg-[#a84a0a] text-white text-sm font-semibold transition">Cetak / Simpan PDF</button>
        </div>
    </div>
</div>
