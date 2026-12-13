<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Nasi Cekot</title>
    {{-- Memanggil Tailwind CSS bawaan project Anda --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f5f2] text-[#2b2118] antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-4xl bg-white rounded-3xl border border-[#e8dfd2] shadow-xl shadow-[#2b2118]/8 overflow-hidden grid md:grid-cols-5">

        {{-- Panel Branding Kiri --}}
        <div class="md:col-span-2 bg-gradient-to-br from-[#2b2118] via-[#251b13] to-[#1a120c] text-[#f5e9d6] p-8 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -bottom-16 -right-16 w-52 h-52 rounded-full bg-[#c2570c]/20 blur-2xl pointer-events-none"></div>

            <div class="relative">
                <div class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#c2570c] to-[#e0822d] flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-black/30">
                        NC
                    </div>
                    <div>
                        <div class="text-lg font-bold text-white leading-tight">Nasi Cekot</div>
                        <div class="text-xs text-[#d9c4a3]">Sistem Operasional &amp; Dapur</div>
                    </div>
                </div>

                <h1 class="text-xl font-bold text-white mt-8 leading-snug">
                    Kelola pesanan, kuota harian, dan laporan usaha dalam satu panel.
                </h1>
                <p class="text-sm text-[#cbb89b] mt-2 leading-relaxed">
                    Masuk menggunakan akun Admin atau Sales untuk melayani pelanggan dengan cepat.
                </p>
            </div>

            <div class="relative mt-8 pt-6 border-t border-white/10">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-amber-300 hover:text-amber-200 transition">
                    <span>&larr; Kembali ke Katalog Pelanggan</span>
                </a>
            </div>
        </div>

        {{-- Panel Form Login Kanan --}}
        <div class="md:col-span-3 p-7 sm:p-10 flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-[#2b2118]">Selamat Datang Kembali</h2>
                <p class="text-sm text-[#7a6a58] mt-1">Silakan masuk ke panel Nasi Cekot</p>
            </div>

            @error('loginError')
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <form action="/login" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-[#2b2118] mb-1.5">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                           class="w-full px-4 py-2.5 bg-[#faf8f5] border border-[#e0d5c3] rounded-xl text-[#2b2118] placeholder-[#9c8a72] focus:bg-white focus:outline-none focus:border-[#c2570c] focus:ring-2 focus:ring-[#c2570c]/25 transition text-sm"
                           placeholder="Masukkan username Anda">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#2b2118] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               class="w-full pl-4 pr-11 py-2.5 bg-[#faf8f5] border border-[#e0d5c3] rounded-xl text-[#2b2118] placeholder-[#9c8a72] focus:bg-white focus:outline-none focus:border-[#c2570c] focus:ring-2 focus:ring-[#c2570c]/25 transition text-sm"
                               placeholder="••••••••">
                        <button type="button" id="toggle-password" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-[#7a6a58] hover:text-[#2b2118] transition">
                            <svg id="icon-eye" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="icon-eye-off" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full flex justify-center items-center h-11 px-4 bg-[#c2570c] hover:bg-[#a6490a] text-white font-semibold rounded-xl shadow-sm transition duration-150 text-sm mt-2">
                    Masuk ke Panel
                </button>
            </form>
        </div>

    </div>

    <script>
        (function () {
            var btn = document.getElementById('toggle-password');
            var input = document.getElementById('password');
            var eye = document.getElementById('icon-eye');
            var eyeOff = document.getElementById('icon-eye-off');
            if (!btn || !input) { return; }
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                eye.classList.toggle('hidden', show);
                eyeOff.classList.toggle('hidden', !show);
            });
        })();
    </script>

</body>
</html>
