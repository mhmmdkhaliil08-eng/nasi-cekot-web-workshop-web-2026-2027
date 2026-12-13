<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Dibatasi - Nasi Cekot</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f5f2] text-[#2b2118] antialiased flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-white border border-[#e8dfd2] rounded-2xl p-8 text-center shadow-sm">
        <div class="mx-auto mb-4 w-12 h-12 rounded-full bg-amber-100 text-[#c2570c] flex items-center justify-center font-bold text-lg">
            403
        </div>
        <h1 class="text-xl font-bold">Akses Dibatasi</h1>
        <p class="mt-2 text-sm text-[#7a6a58]">
            Halaman ini hanya dapat diakses oleh <strong class="text-[#2b2118]">Admin</strong>. Akun Anda tidak memiliki izin untuk membuka menu ini.
        </p>
        <div class="mt-6 flex flex-col sm:flex-row gap-2 justify-center">
            @php
                $tujuan = auth()->user()?->isAdmin() ? route('dashboard.index') : route('pesanans.index');
            @endphp
            <a href="{{ $tujuan }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#c2570c] hover:bg-[#a84a0a] text-white text-sm font-semibold transition">
                Kembali ke Panel
            </a>
        </div>
    </div>
</body>
</html>
