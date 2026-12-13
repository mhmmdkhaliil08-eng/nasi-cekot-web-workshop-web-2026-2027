@php
    $inputClass = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
    $fotoUrl = $menu?->foto_url;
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

<div class="grid lg:grid-cols-3 gap-6">

    {{-- Kolom kiri: data menu --}}
    <div class="lg:col-span-2 bg-white border border-[#e8dfd2] rounded-2xl p-6 shadow-2xs space-y-4">

         <div>
            <label for="kode_menu" class="block text-sm font-semibold mb-1.5">Kode menu <span class="text-red-600">*</span></label>
            <input type="text" id="kode_menu" name="kode_menu" required maxlength="100"
                   value="{{ old('kode_menu', $menu?->kode_menu) }}" class="{{ $inputClass }}"
                   placeholder="Contoh: Nasi-89">
        </div>

        <div>
            <label for="nama_menu" class="block text-sm font-semibold mb-1.5">Nama menu <span class="text-red-600">*</span></label>
            <input type="text" id="nama_menu" name="nama_menu" required maxlength="100"
                   value="{{ old('nama_menu', $menu?->nama_menu) }}" class="{{ $inputClass }}"
                   placeholder="Contoh: Nasi Cekot Ayam"  autocomplete="off">
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="kategori" class="block text-sm font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
                <input type="text" id="kategori" name="kategori" list="daftar-kategori" required maxlength="50"
                       value="{{ old('kategori', $menu?->kategori) }}" class="{{ $inputClass }}"
                       placeholder="Sambal merah,......">
                <datalist id="daftar-kategori">
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}">
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="harga" class="block text-sm font-semibold mb-1.5">Harga <span class="text-red-600">*</span></label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-[#e0d5c3] bg-[#faf6ef] text-sm text-[#7a6a58]">Rp</span>
                    <input type="number" id="harga" name="harga" required min="0" step="1"
                           value="{{ old('harga', isset($menu) ? (int) $menu->harga : null) }}"
                           class="w-full rounded-r-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40"
                           placeholder="15000">
                </div>
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold mb-1.5">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="500" class="{{ $inputClass }}"
                      placeholder="Deskripsi singkat yang tampil di katalog">{{ old('deskripsi', $menu?->deskripsi) }}</textarea>
        </div>
    </div>

    {{-- Kolom kanan: foto & status --}}
    <div class="space-y-6">

        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 shadow-2xs">
            <label class="block text-sm font-semibold mb-2">Foto menu</label>

            <label id="dropzone-gambar" for="gambar"
                   class="group relative block aspect-square w-full rounded-2xl overflow-hidden border-2 border-dashed border-[#dccbb2] bg-[#faf6ef] hover:border-[#c2570c] hover:bg-[#fff8ee] transition cursor-pointer mb-3">
                <img id="preview-img" src="{{ $fotoUrl }}" alt="Pratinjau foto"
                     class="w-full h-full object-cover {{ $fotoUrl ? '' : 'hidden' }}">

                <div id="preview-empty"
                     class="absolute inset-0 flex flex-col items-center justify-center p-4 text-center {{ $fotoUrl ? 'hidden' : '' }}">
                    <span class="w-12 h-12 rounded-2xl bg-[#f2e2ca] text-[#a35118] flex items-center justify-center mb-2.5 group-hover:scale-105 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <span class="text-sm font-semibold text-[#2b2118]">Klik atau seret foto ke sini</span>
                    <span class="text-xs text-[#7a6a58] mt-0.5">JPG, PNG, WEBP &middot; maks. 2 MB</span>
                </div>

                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 to-transparent p-3 text-center opacity-0 group-hover:opacity-100 transition {{ $fotoUrl ? '' : 'hidden' }}"
                     id="preview-overlay">
                    <span class="inline-block rounded-lg bg-white/95 px-3 py-1 text-xs font-semibold text-[#2b2118]">
                        Ganti foto
                    </span>
                </div>
            </label>

            <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp" class="sr-only">
            <div class="flex items-center justify-between gap-2 text-xs text-[#7a6a58]">
                <span id="nama-file-gambar" class="truncate">Disarankan foto persegi (1:1).</span>
                <label for="gambar" class="shrink-0 font-semibold text-[#c2570c] hover:underline cursor-pointer">Pilih file</label>
            </div>

            @if ($fotoUrl)
                <label class="flex items-center gap-2 mt-3 pt-3 border-t border-[#f0e8da] text-sm">
                    <input type="checkbox" name="hapus_gambar" value="1" class="rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
                    Hapus foto saat ini
                </label>
            @endif
        </div>

        <div class="bg-white border border-[#e8dfd2] rounded-2xl p-5 shadow-2xs">
            <input type="hidden" name="status_aktif" value="0">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="status_aktif" value="1"
                       @checked((bool) old('status_aktif', $menu?->status_aktif ?? true))
                       class="mt-0.5 rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
                <span>
                    <span class="block text-sm font-semibold">Tampilkan di katalog</span>
                    <span class="block text-xs text-[#7a6a58]">Matikan kalau menu sedang habis atau tidak dijual.</span>
                </span>
            </label>
        </div>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-2xs transition">
        Simpan
    </button>
    <a href="{{ route('menus.index') }}" class="px-5 py-2.5 text-sm rounded-xl border border-[#e0d5c3] bg-white hover:bg-[#f7f5f2] transition">Batal</a>
</div>

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('gambar');
        var dropzone = document.getElementById('dropzone-gambar');
        var img = document.getElementById('preview-img');
        var empty = document.getElementById('preview-empty');
        var overlay = document.getElementById('preview-overlay');
        var namaFile = document.getElementById('nama-file-gambar');

        function tampilkanPreview(file) {
            if (!file) { return; }
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
            empty.classList.add('hidden');
            if (overlay) { overlay.classList.remove('hidden'); }
            if (namaFile) { namaFile.textContent = file.name; }
        }

        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                tampilkanPreview(this.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach(function (ev) {
            dropzone.addEventListener(ev, function (e) {
                e.preventDefault();
                dropzone.classList.add('border-[#c2570c]', 'bg-[#fff8ee]');
            });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            dropzone.addEventListener(ev, function (e) {
                e.preventDefault();
                dropzone.classList.remove('border-[#c2570c]', 'bg-[#fff8ee]');
            });
        });
        dropzone.addEventListener('drop', function (e) {
            var files = e.dataTransfer && e.dataTransfer.files;
            if (!files || !files.length) { return; }
            input.files = files;
            tampilkanPreview(files[0]);
        });
    })();
</script>
@endpush
