@php
    $inputClass = 'w-full rounded-xl border border-[#e0d5c3] bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#c2570c]/40';
    $baru = ! $user;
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
            <label for="nama" class="block text-sm font-semibold mb-1.5">Nama <span class="text-red-600">*</span></label>
            <input type="text" id="nama" name="nama" required maxlength="100"
                   value="{{ old('nama', $user?->nama) }}" class="{{ $inputClass }}">
        </div>
        <div>
            <label for="username" class="block text-sm font-semibold mb-1.5">Username <span class="text-red-600">*</span></label>
            <input type="text" id="username" name="username" required maxlength="50" autocomplete="off"
                   value="{{ old('username', $user?->username) }}" class="{{ $inputClass }}"
                   placeholder="contoh: sales1">
        </div>
    </div>

    <div>
        <label for="role" class="block text-sm font-semibold mb-1.5">Peran <span class="text-red-600">*</span></label>
        <select id="role" name="role" required class="{{ $inputClass }}">
            <option value="">Pilih peran...</option>
            @foreach (\App\Models\User::ROLE as $kode => $label)
                <option value="{{ $kode }}" @selected(old('role', $user?->role) === $kode)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="text-xs text-[#7a6a58] mt-1.5">
            <strong>Admin:</strong> akses penuh (menu, pesanan, penjualan, pengeluaran, pengguna).
            <strong>Sales:</strong> mengelola pesanan dan melihat penjualan.
        </p>
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="password" class="block text-sm font-semibold mb-1.5">
                {{ $baru ? 'Kata sandi' : 'Kata sandi baru' }}
                @if ($baru) <span class="text-red-600">*</span> @endif
            </label>
            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password"
                   @if ($baru) required @endif class="{{ $inputClass }}">
            <p class="text-xs text-[#7a6a58] mt-1.5">
                {{ $baru ? 'Minimal 8 karakter.' : 'Kosongkan kalau tidak ingin mengganti.' }}
            </p>
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold mb-1.5">Ulangi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                   @if ($baru) required @endif class="{{ $inputClass }}">
        </div>
    </div>

    <div class="border-t border-[#f0e8da] pt-4">
        <input type="hidden" name="status_aktif" value="0">
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" name="status_aktif" value="1"
                   @checked((bool) old('status_aktif', $user?->status_aktif ?? true))
                   class="mt-0.5 rounded border-[#d9c4a3] text-[#c2570c] focus:ring-[#c2570c]">
            <span>
                <span class="block text-sm font-semibold">Akun aktif</span>
                <span class="block text-xs text-[#7a6a58]">Matikan kalau orangnya sudah tidak bekerja, tanpa menghapus riwayat transaksinya.</span>
            </span>
        </label>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit"
            class="bg-[#c2570c] hover:bg-[#a84a0a] text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition">
        Simpan
    </button>
    <a href="{{ route('users.index') }}" class="px-5 py-2.5 text-sm rounded-xl border border-[#e0d5c3] bg-white hover:bg-[#f7f5f2]">Batal</a>
</div>
