@extends('menus.layout')

@section('title', 'Resep ' . $menu->nama_menu)

@section('content')
    @php
        $input = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
        $kartu = 'bg-white border border-[#e8dfd2] rounded-2xl';
    @endphp

    <div class="mb-6">
        <a href="{{ route('hpp.index') }}" class="text-sm text-[#7a6a58] hover:underline">&larr; Kembali ke HPP menu</a>
        <h1 class="text-2xl font-bold mt-1">Resep {{ $menu->nama_menu }}</h1>
        <p class="text-sm text-[#7a6a58]">Harga jual saat ini Rp {{ number_format($menu->harga, 0, ',', '.') }} per porsi.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <div class="font-semibold mb-1">Resep belum bisa disimpan:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (count($daftarBahan) === 0)
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-900 text-sm">
            Belum ada bahan baku. <a href="{{ route('bahans.index') }}" class="font-semibold underline">Isi bahan baku</a> dulu, lalu kembali ke sini.
        </div>
    @endif

    <form method="POST" action="{{ route('hpp.simpan', $menu) }}">
        @csrf
        @method('PUT')

        <div class="grid lg:grid-cols-3 gap-6 items-start">

            {{-- KIRI: resep --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="{{ $kartu }} p-5">
                    <label for="hasil_porsi" class="block text-sm font-semibold mb-1.5">Satu kali masak menghasilkan berapa porsi?</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="hasil_porsi" name="hasil_porsi" min="1" max="9999" step="1" required
                               value="{{ old('hasil_porsi', $hasilPorsi) }}"
                               class="w-28 rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                        <span class="text-sm text-[#7a6a58]">porsi</span>
                    </div>
                    <p class="text-xs text-[#7a6a58] mt-2">
                        Jumlah bahan di bawah ditulis untuk SATU KALI MASAK. Contoh: untuk 20 porsi dipakai 4 kg beras, isi 20 porsi dan 4 kg beras.
                        Kalau resepnya per porsi, isi 1.
                    </p>
                </div>

                <div class="{{ $kartu }} overflow-hidden">
                    <div class="px-5 py-4 border-b border-[#f0e8da] font-semibold">Bahan yang dipakai</div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#faf6ef] text-left text-xs uppercase tracking-wide text-[#7a6a58]">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Bahan</th>
                                    <th class="px-4 py-3 font-semibold">Jumlah</th>
                                    <th class="px-4 py-3 font-semibold text-right">Biaya</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody id="baris-resep"></tbody>
                        </table>
                    </div>
                    <div class="px-5 py-4 border-t border-[#f0e8da]">
                        <button type="button" id="btn-tambah-bahan"
                                class="px-4 py-2 rounded-xl border border-[#e0d5c3] bg-white text-sm font-semibold hover:bg-[#faf6ef] transition">
                            + Tambah bahan
                        </button>
                    </div>
                </div>

                <div class="{{ $kartu }} p-5">
                    <label for="biaya_lain" class="block text-sm font-semibold mb-1.5">Biaya lain per porsi</label>
                    <div class="flex max-w-xs">
                        <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                        <input type="number" id="biaya_lain" name="biaya_lain" min="0" step="1"
                               value="{{ old('biaya_lain', $biayaLain) }}"
                               class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40">
                    </div>
                    <p class="text-xs text-[#7a6a58] mt-2">Kemasan, gas, tenaga masak, dan biaya lain yang bisa dihitung per porsi.</p>
                </div>
            </div>

            {{-- KANAN: ringkasan --}}
            <div class="space-y-6 lg:sticky lg:top-6">
                <div class="{{ $kartu }} p-5">
                    <div class="font-semibold mb-4">Hasil perhitungan</div>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-[#7a6a58]">Biaya bahan satu kali masak</dt><dd id="r-batch" class="font-medium">Rp 0</dd></div>
                        <div class="flex justify-between"><dt class="text-[#7a6a58]">Bahan per porsi</dt><dd id="r-bahan" class="font-medium">Rp 0</dd></div>
                        <div class="flex justify-between"><dt class="text-[#7a6a58]">Biaya lain per porsi</dt><dd id="r-lain" class="font-medium">Rp 0</dd></div>
                        <div class="flex justify-between border-t border-[#f0e8da] pt-2"><dt class="font-semibold">HPP per porsi</dt><dd id="r-hpp" class="font-bold text-[#c2570c]">Rp 0</dd></div>
                        <div class="flex justify-between"><dt class="text-[#7a6a58]">Harga jual</dt><dd class="font-medium">Rp {{ number_format($menu->harga, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between"><dt class="text-[#7a6a58]">Laba per porsi</dt><dd id="r-laba" class="font-bold">Rp 0</dd></div>
                        <div class="flex justify-between items-center"><dt class="text-[#7a6a58]">Margin</dt><dd><span id="r-margin" class="font-bold">0%</span> <span id="r-status" class="ml-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold"></span></dd></div>
                    </dl>

                    <div class="mt-4 border-t border-[#f0e8da] pt-4">
                        <div class="text-xs font-semibold text-[#7a6a58] mb-2">Harga jual yang disarankan</div>
                        <ul id="r-saran" class="space-y-1 text-sm"></ul>
                        <p class="text-[11px] text-[#a08a6e] mt-2">Dibulatkan ke atas per Rp 500.</p>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-5 py-3 rounded-xl transition">
                    Simpan Resep
                </button>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        (function () {
            var BAHAN = @json($daftarBahan);
            var AWAL = @json($barisResep);
            var HARGA_JUAL = {{ (float) $menu->harga }};
            var MARGIN_SEHAT = {{ \App\Services\Hpp::MARGIN_SEHAT }};

            var tbody = document.getElementById('baris-resep');
            var inPorsi = document.getElementById('hasil_porsi');
            var inLain = document.getElementById('biaya_lain');

            function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
            function cariBahan(id) {
                for (var i = 0; i < BAHAN.length; i++) { if (String(BAHAN[i].id) === String(id)) { return BAHAN[i]; } }
                return null;
            }

            function tambahBaris(idBahan, jumlah) {
                var tr = document.createElement('tr');
                tr.className = 'border-t border-[#f0e8da] baris';

                var td1 = document.createElement('td');
                td1.className = 'px-4 py-2';
                var sel = document.createElement('select');
                sel.name = 'bahan[]';
                sel.className = 'w-full min-w-[170px] rounded-lg border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
                var kosong = document.createElement('option');
                kosong.value = '';
                kosong.textContent = 'Pilih bahan...';
                sel.appendChild(kosong);
                BAHAN.forEach(function (b) {
                    var o = document.createElement('option');
                    o.value = b.id;
                    o.textContent = b.nama + ' (' + rupiah(b.harga) + ' / ' + b.satuan + ')';
                    if (String(b.id) === String(idBahan)) { o.selected = true; }
                    sel.appendChild(o);
                });
                td1.appendChild(sel);

                var td2 = document.createElement('td');
                td2.className = 'px-4 py-2';
                var wrap = document.createElement('div');
                wrap.className = 'flex items-center gap-2';
                var inp = document.createElement('input');
                inp.type = 'number';
                inp.name = 'jumlah[]';
                inp.step = 'any';
                inp.min = '0';
                inp.value = (jumlah === undefined || jumlah === null) ? '' : jumlah;
                inp.className = 'w-28 rounded-lg border border-[#e0d5c3] bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
                var sat = document.createElement('span');
                sat.className = 'satuan text-xs text-[#7a6a58] whitespace-nowrap';
                wrap.appendChild(inp);
                wrap.appendChild(sat);
                td2.appendChild(wrap);

                var td3 = document.createElement('td');
                td3.className = 'px-4 py-2 text-right whitespace-nowrap biaya';
                td3.textContent = 'Rp 0';

                var td4 = document.createElement('td');
                td4.className = 'px-4 py-2 text-right';
                var hapus = document.createElement('button');
                hapus.type = 'button';
                hapus.className = 'text-xs text-red-700 hover:underline';
                hapus.textContent = 'Hapus';
                hapus.addEventListener('click', function () { tr.remove(); hitung(); });
                td4.appendChild(hapus);

                tr.appendChild(td1); tr.appendChild(td2); tr.appendChild(td3); tr.appendChild(td4);
                tbody.appendChild(tr);

                sel.addEventListener('change', hitung);
                inp.addEventListener('input', hitung);
            }

            function hitung() {
                var batch = 0;

                tbody.querySelectorAll('.baris').forEach(function (tr) {
                    var b = cariBahan(tr.querySelector('select').value);
                    var q = parseFloat(tr.querySelector('input').value) || 0;
                    var biaya = b ? q * b.harga : 0;
                    tr.querySelector('.satuan').textContent = b ? b.satuan : '';
                    tr.querySelector('.biaya').textContent = rupiah(biaya);
                    batch += biaya;
                });

                var porsi = Math.max(1, parseInt(inPorsi.value, 10) || 1);
                var lain = parseFloat(inLain.value) || 0;
                var perPorsi = batch / porsi;
                var hpp = perPorsi + lain;
                var laba = HARGA_JUAL - hpp;
                var margin = HARGA_JUAL > 0 ? laba / HARGA_JUAL * 100 : 0;

                document.getElementById('r-batch').textContent = rupiah(batch);
                document.getElementById('r-bahan').textContent = rupiah(perPorsi);
                document.getElementById('r-lain').textContent = rupiah(lain);
                document.getElementById('r-hpp').textContent = rupiah(hpp);

                var elLaba = document.getElementById('r-laba');
                elLaba.textContent = (laba < 0 ? '-' : '') + rupiah(Math.abs(laba));
                elLaba.className = 'font-bold ' + (laba < 0 ? 'text-red-700' : 'text-green-700');

                document.getElementById('r-margin').textContent = margin.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '%';

                var st = document.getElementById('r-status');
                if (hpp <= 0) {
                    st.textContent = 'Belum diisi'; st.className = 'ml-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700';
                } else if (laba < 0) {
                    st.textContent = 'Rugi'; st.className = 'ml-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-800';
                } else if (margin < MARGIN_SEHAT) {
                    st.textContent = 'Tipis'; st.className = 'ml-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800';
                } else {
                    st.textContent = 'Sehat'; st.className = 'ml-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold bg-green-100 text-green-800';
                }

                var saran = document.getElementById('r-saran');
                saran.innerHTML = '';
                [25, 35, 50].forEach(function (m) {
                    var li = document.createElement('li');
                    li.className = 'flex justify-between';
                    var harga = hpp > 0 ? Math.ceil(hpp / (1 - m / 100) / 500) * 500 : 0;
                    var kiri = document.createElement('span');
                    kiri.className = 'text-[#7a6a58]';
                    kiri.textContent = 'Margin ' + m + '%';
                    var kanan = document.createElement('span');
                    kanan.className = 'font-semibold';
                    kanan.textContent = hpp > 0 ? rupiah(harga) : '-';
                    li.appendChild(kiri); li.appendChild(kanan);
                    saran.appendChild(li);
                });
            }

            document.getElementById('btn-tambah-bahan').addEventListener('click', function () { tambahBaris('', ''); hitung(); });
            inPorsi.addEventListener('input', hitung);
            inLain.addEventListener('input', hitung);

            if (AWAL.length) {
                AWAL.forEach(function (r) { tambahBaris(r.bahan, r.jumlah); });
            } else {
                tambahBaris('', '');
            }
            hitung();
        })();
    </script>
    @endpush
@endsection
