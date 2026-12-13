@extends('menus.layout')

@section('title', 'Tambah Pesanan')

@section('content')
    @php
        $inputClass = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $stepBtn    = 'w-8 h-8 rounded-lg border border-[#d9c4a3] bg-white text-lg leading-none hover:bg-[#faf6ef] active:scale-95';
    @endphp

    <div class="mb-6">
        <a href="{{ route('pesanans.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke daftar pesanan</a>
        <h1 class="text-2xl font-bold mt-1">Tambah Pesanan</h1>
        <p class="text-sm text-[#7a6a58]">Catat pesanan yang masuk lewat WhatsApp atau langsung di tempat.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <div class="font-semibold mb-1">Pesanan belum bisa disimpan:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pesanans.store') }}">
        @csrf

        <div class="grid lg:grid-cols-3 gap-6 items-start">

            {{-- KIRI: pilih menu --}}
            <div class="lg:col-span-2 bg-white border border-[#e8dfd2] rounded-2xl overflow-hidden">
                <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <span class="font-semibold">Pilih menu</span>
                    <input type="search" id="cari-menu" placeholder="Cari menu..."
                           class="sm:w-56 rounded-xl border border-[#e0d5c3] bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                </div>

                @if ($menus->isEmpty())
                    <div class="px-5 py-12 text-center text-[#7a6a58] border-t border-[#f0e8da]">
                        Belum ada menu aktif.
                        <a href="{{ route('menus.create') }}" class="text-[#c2570c] underline">Tambah menu</a> dulu.
                    </div>
                @else
                    @foreach ($menus->groupBy(fn ($m) => $m->kategori ?: 'Lainnya') as $kategori => $daftar)
                        <div class="grup-kategori">
                            <div class="px-5 py-2 bg-[#faf6ef] border-t border-[#f0e8da] text-xs font-semibold uppercase tracking-wide text-[#7a6a58]">
                                {{ $kategori }}
                            </div>

                            @foreach ($daftar as $m)
                                @php $k = $kuota[$m->id_menu] ?? null; @endphp
                                <div class="baris-menu flex items-center justify-between gap-3 px-5 py-3 border-t border-[#f0e8da]"
                                     data-harga="{{ (float) $m->harga }}"
                                     data-sisa="{{ $k ? $k['sisa'] : '' }}"
                                     data-nama="{{ \Illuminate\Support\Str::lower($m->nama_menu) }}">
                                    <div class="min-w-0">
                                        <div class="font-medium">{{ $m->nama_menu }}</div>
                                        <div class="text-sm font-semibold text-[#c2570c]">Rp {{ number_format($m->harga, 0, ',', '.') }}</div>
                                        @if ($k)
                                            <div class="text-xs {{ $k['habis'] ? 'text-red-700 font-semibold' : 'text-[#a08a6e]' }}">
                                                {{ $k['habis'] ? 'Habis hari ini' : 'Sisa ' . $k['sisa'] . ' porsi hari ini' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" class="btn-kurang {{ $stepBtn }}" aria-label="Kurangi">&minus;</button>
                                        <input type="number" name="qty[{{ $m->id_menu }}]" min="0" max="99"
                                               value="{{ old('qty.' . $m->id_menu, 0) }}"
                                               class="input-qty w-14 text-center rounded-lg border border-[#d9c4a3] bg-white px-1 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                                        <button type="button" class="btn-tambah {{ $stepBtn }} !bg-[#c2570c] !border-[#c2570c] !text-white hover:!bg-[#a84a0a]" aria-label="Tambah">+</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- KANAN: data pelanggan, layanan, pembayaran, ringkasan --}}
            <div class="space-y-6 lg:sticky lg:top-6">

                <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 space-y-4">
                    <div class="font-semibold">Data pelanggan</div>

                    <div>
                        <label for="nama_pelanggan" class="block text-sm font-semibold mb-1.5">Nama <span class="text-red-600">*</span></label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" required maxlength="100"
                               value="{{ old('nama_pelanggan') }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label for="no_hp" class="block text-sm font-semibold mb-1.5">Nomor HP / WhatsApp <span class="text-red-600">*</span></label>
                        <input type="tel" id="no_hp" name="no_hp" required
                               value="{{ old('no_hp') }}" class="{{ $inputClass }}" placeholder="08xxxxxxxxxx">
                    </div>
                    <div>
                        <label for="alamat" class="block text-sm font-semibold mb-1.5">Alamat <span id="tanda-alamat" class="text-red-600">*</span></label>
                        <textarea id="alamat" name="alamat" rows="2" required maxlength="500" class="{{ $inputClass }}"
                                  placeholder="Alamat antar, atau tulis &quot;Ambil sendiri&quot;">{{ old('alamat') }}</textarea>
                    </div>
                    <div>
                        <label for="catatan" class="block text-sm font-semibold mb-1.5">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="2" maxlength="500" class="{{ $inputClass }}"
                                  placeholder="Contoh: pedas, tanpa telur">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 space-y-4">
                    <div class="font-semibold">Layanan</div>

                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis_layanan" value="antar" class="peer sr-only"
                                   @checked(old('jenis_layanan', 'antar') === 'antar')>
                            <span class="block text-center rounded-xl border border-[#e0d5c3] px-3 py-2.5 text-sm font-semibold peer-checked:bg-[#c2570c] peer-checked:text-white peer-checked:border-[#c2570c]">Antar</span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis_layanan" value="ambil" class="peer sr-only"
                                   @checked(old('jenis_layanan') === 'ambil')>
                            <span class="block text-center rounded-xl border border-[#e0d5c3] px-3 py-2.5 text-sm font-semibold peer-checked:bg-[#c2570c] peer-checked:text-white peer-checked:border-[#c2570c]">Ambil sendiri</span>
                        </label>
                    </div>

                    <div id="blok-zona" class="space-y-3">
                        <div>
                            <label for="id_zona" class="block text-sm font-semibold mb-1.5">Zona pengantaran</label>
                            <select id="id_zona" name="id_zona" class="{{ $inputClass }}">
                                <option value="" data-tarif="{{ (float) $ongkirDefault }}">Tanpa zona (tarif standar)</option>
                                @foreach ($zonas as $z)
                                    <option value="{{ $z->id_zona }}" data-tarif="{{ (float) $z->tarif }}" @selected((string) old('id_zona') === (string) $z->id_zona)>
                                        {{ $z->nama }} - Rp {{ number_format($z->tarif, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ongkir" class="block text-sm font-semibold mb-1.5">Ongkos kirim</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                                <input type="number" id="ongkir" name="ongkir" min="0" step="500" value="{{ old('ongkir', 0) }}"
                                       class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                            </div>
                            <p id="info-ongkir" class="text-xs text-[#7a6a58] mt-1.5">Terisi otomatis dari zona, bisa diubah manual.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 space-y-4">
                    <div class="font-semibold">Pembayaran</div>

                    <div>
                        <label for="bayar_awal" class="block text-sm font-semibold mb-1.5">Status pembayaran</label>
                        <select id="bayar_awal" name="bayar_awal" class="{{ $inputClass }}">
                            <option value="belum" @selected(old('bayar_awal', 'belum') === 'belum')>Belum bayar</option>
                            <option value="dp" @selected(old('bayar_awal') === 'dp')>Sudah bayar sebagian (DP)</option>
                            <option value="lunas" @selected(old('bayar_awal') === 'lunas')>Sudah lunas</option>
                        </select>
                    </div>

                    <div id="blok-dp" class="hidden">
                        <label for="bayar_jumlah" class="block text-sm font-semibold mb-1.5">Jumlah dibayar</label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                            <input type="number" id="bayar_jumlah" name="bayar_jumlah" min="1" step="1" value="{{ old('bayar_jumlah') }}"
                                   class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                        </div>
                    </div>

                    <div id="blok-metode" class="hidden">
                        <label for="bayar_metode" class="block text-sm font-semibold mb-1.5">Dibayar dengan</label>
                        <select id="bayar_metode" name="bayar_metode" class="{{ $inputClass }}">
                            @foreach (\App\Models\Penjualan::METODE as $kode => $label)
                                <option value="{{ $kode }}" @selected(old('bayar_metode') === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-semibold mb-1.5">Status awal</label>
                        <select id="status" name="status" class="{{ $inputClass }}">
                            <option value="dikonfirmasi" @selected(old('status', 'dikonfirmasi') === 'dikonfirmasi')>Sudah dikonfirmasi (dari WhatsApp)</option>
                            <option value="menunggu_konfirmasi" @selected(old('status') === 'menunggu_konfirmasi')>Menunggu konfirmasi</option>
                        </select>
                    </div>

                    <div class="space-y-1 text-sm border-t border-[#f0e8da] pt-4">
                        <div class="flex justify-between"><span class="text-[#7a6a58]">Subtotal menu</span><span id="subtotal-teks">Rp 0</span></div>
                        <div class="flex justify-between"><span class="text-[#7a6a58]">Ongkir</span><span id="ongkir-teks">Rp 0</span></div>
                    </div>

                    <div class="flex items-end justify-between border-t border-[#f0e8da] pt-4">
                        <div>
                            <div class="text-xs text-[#7a6a58]">Total</div>
                            <div id="jumlah-item" class="text-xs text-[#7a6a58]">0 porsi</div>
                        </div>
                        <div id="total" class="text-2xl font-bold text-[#c2570c]">Rp 0</div>
                    </div>

                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="cetak_dapur" value="1" @checked(old('cetak_dapur'))
                               class="mt-0.5 rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
                        <span>
                            <span class="block text-sm font-semibold">Langsung cetak struk dapur</span>
                            <span class="block text-xs text-[#7a6a58]">Setelah disimpan, struk untuk dapur terbuka dan siap dicetak.</span>
                        </span>
                    </label>

                    <button type="submit" id="btn-simpan"
                            class="w-full bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-3 rounded-xl transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Simpan Pesanan
                    </button>
                    <p class="text-xs text-[#7a6a58]">Harga dihitung ulang oleh sistem saat disimpan.</p>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        (function () {
            var baris   = document.querySelectorAll('.baris-menu');
            var elTotal = document.getElementById('total');
            var elItem  = document.getElementById('jumlah-item');
            var btn     = document.getElementById('btn-simpan');
            var elAlamat = document.getElementById('alamat');
            var tandaAlamat = document.getElementById('tanda-alamat');

            var elSub       = document.getElementById('subtotal-teks');
            var elOngkir    = document.getElementById('ongkir-teks');
            var inOngkir    = document.getElementById('ongkir');
            var selZona     = document.getElementById('id_zona');
            var blokZona    = document.getElementById('blok-zona');
            var infoOngkir  = document.getElementById('info-ongkir');
            var GRATIS_MIN  = {{ (float) $gratisMinimal }};
            var ongkirManual = false;

            function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

            // Batas porsi per menu (99, atau sisa kuota harian)
            function maks(r) {
                if (r.dataset.sisa !== undefined && r.dataset.sisa !== '') {
                    return Math.min(99, parseInt(r.dataset.sisa, 10));
                }
                return 99;
            }

            function layananAntar() {
                var r = document.querySelector('input[name=jenis_layanan]:checked');
                return !r || r.value === 'antar';
            }

            function hitungOngkir(subtotal) {
                if (!layananAntar()) { return 0; }

                if (!ongkirManual) {
                    var opt = selZona.options[selZona.selectedIndex];
                    var tarif = parseFloat(opt ? opt.dataset.tarif : 0) || 0;
                    var gratis = GRATIS_MIN > 0 && subtotal >= GRATIS_MIN;
                    inOngkir.value = gratis ? 0 : tarif;
                    infoOngkir.textContent = gratis
                        ? 'Gratis ongkir (belanja minimal ' + rupiah(GRATIS_MIN) + ').'
                        : 'Terisi otomatis dari zona, bisa diubah manual.';
                }

                return parseFloat(inOngkir.value) || 0;
            }

            function perbaruiLayanan() {
                var antar = layananAntar();
                blokZona.classList.toggle('hidden', !antar);
                elAlamat.required = antar;
                tandaAlamat.classList.toggle('hidden', !antar);
                elAlamat.placeholder = antar ? 'Alamat pengantaran' : 'Boleh dikosongkan (ambil sendiri)';
                hitung();
            }

            function hitung() {
                var subtotal = 0, item = 0;

                baris.forEach(function (r) {
                    var input = r.querySelector('.input-qty');
                    var q = parseInt(input.value, 10) || 0;
                    q = Math.max(0, Math.min(maks(r), q));
                    if (input.value !== '' && String(q) !== input.value) { input.value = q; }

                    subtotal += (parseFloat(r.dataset.harga) || 0) * q;
                    item     += q;
                    r.querySelector('.btn-tambah').disabled = q >= maks(r);
                    r.classList.toggle('opacity-60', maks(r) === 0);
                });

                var ongkir = hitungOngkir(subtotal);
                var total  = subtotal + ongkir;
                elSub.textContent    = rupiah(subtotal);
                elOngkir.textContent = ongkir > 0 ? rupiah(ongkir) : (layananAntar() ? 'Gratis' : 'Ambil sendiri');

                elTotal.textContent = rupiah(total);
                elItem.textContent  = item + ' porsi';
                btn.disabled = item === 0;
            }

            baris.forEach(function (r) {
                var input = r.querySelector('.input-qty');
                r.querySelector('.btn-kurang').addEventListener('click', function () {
                    input.value = Math.max(0, (parseInt(input.value, 10) || 0) - 1);
                    hitung();
                });
                r.querySelector('.btn-tambah').addEventListener('click', function () {
                    input.value = Math.min(maks(r), (parseInt(input.value, 10) || 0) + 1);
                    hitung();
                });
                input.addEventListener('input', hitung);
            });

            document.querySelectorAll('input[name=jenis_layanan]').forEach(function (el) {
                el.addEventListener('change', function () { ongkirManual = false; perbaruiLayanan(); });
            });
            selZona.addEventListener('change', function () { ongkirManual = false; hitung(); });
            inOngkir.addEventListener('input', function () { ongkirManual = true; hitung(); });

            var selBayar = document.getElementById('bayar_awal');
            function tampilBayar() {
                var v = selBayar.value;
                document.getElementById('blok-dp').classList.toggle('hidden', v !== 'dp');
                document.getElementById('blok-metode').classList.toggle('hidden', v === 'belum');
                document.getElementById('bayar_jumlah').required = (v === 'dp');
            }
            selBayar.addEventListener('change', tampilBayar);
            tampilBayar();

            document.getElementById('cari-menu').addEventListener('input', function () {
                var kata = this.value.trim().toLowerCase();
                baris.forEach(function (r) {
                    r.classList.toggle('hidden', kata !== '' && r.dataset.nama.indexOf(kata) === -1);
                });
                document.querySelectorAll('.grup-kategori').forEach(function (g) {
                    g.classList.toggle('hidden', g.querySelectorAll('.baris-menu:not(.hidden)').length === 0);
                });
            });

            perbaruiLayanan();
        })();
    </script>
    @endpush
@endsection
