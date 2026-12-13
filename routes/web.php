<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\CetakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Detail_PesananController;
use App\Http\Controllers\HppController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KuotaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\NotaPengaturanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

// Katalog publik (tanpa login)
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::post('pesan', [KatalogController::class, 'store'])->middleware('throttle:6,1')->name('katalog.pesan');
Route::get('pesan/berhasil/{pesanan}', [KatalogController::class, 'sukses'])->middleware('signed')->name('katalog.sukses');
Route::get('lacak', [KatalogController::class, 'lacak'])->name('lacak.form');
Route::post('lacak', [KatalogController::class, 'lacakCari'])->middleware('throttle:15,1')->name('lacak.cari');

// Autentikasi panel
Route::get('/login', [UsersController::class, 'loginView'])->name('login')->middleware('guest');
Route::post('/login', [UsersController::class, 'authenticate'])->middleware('guest');
Route::post('/logout', [UsersController::class, 'logout'])->name('logout')->middleware('auth');

// Operasional pelayanan pelanggan (Admin & Sales)
Route::middleware(['auth', 'role:admin,sales'])->group(function (): void {
    Route::get('pesanans', [PesananController::class, 'index'])->name('pesanans.index');
    Route::get('pesanans/create', [PesananController::class, 'create'])->name('pesanans.create');
    Route::post('pesanans', [PesananController::class, 'store'])->name('pesanans.store');
    Route::get('pesanans/{pesanan}', [PesananController::class, 'show'])->name('pesanans.show');
    Route::patch('pesanans/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanans.status');

    Route::post('pesanans/{pesanan}/pembayaran', [PembayaranController::class, 'store'])->name('pesanans.pembayaran.store');

    Route::get('pesanans/{pesanan}/nota', [CetakController::class, 'nota'])->name('pesanans.nota');
    Route::get('pesanans/{pesanan}/dapur', [CetakController::class, 'dapur'])->name('pesanans.dapur');

    Route::get('notifikasi/pesanan-baru', [NotifikasiController::class, 'pesananBaru'])->name('notifikasi.pesanan');

    // Sales boleh melihat sisa kuota harian (hanya admin yang boleh mengubah)
    Route::get('kuota', [KuotaController::class, 'index'])->name('kuota.index');
});

// Manajemen penuh & laporan keuangan (Admin saja)
Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::patch('/menus/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
    Route::resource('menus', MenuController::class);

    Route::get('penjualans', [PenjualanController::class, 'index'])->name('penjualans.index');
    Route::resource('pengeluarans', PengeluaranController::class)->except(['show']);

    Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('rekap/export', [RekapController::class, 'exportTahun'])->name('rekap.export');
    Route::get('rekap/ringkasan', [RekapController::class, 'ringkasan'])->name('rekap.ringkasan');
    Route::get('rekap/ringkasan/export', [RekapController::class, 'exportRingkasan'])->name('rekap.ringkasan.export');
    Route::get('rekap/penjualan', [RekapController::class, 'penjualan'])->name('rekap.penjualan');
    Route::get('rekap/penjualan/export', [RekapController::class, 'exportPenjualan'])->name('rekap.penjualan.export');
    Route::get('rekap/pengeluaran', [RekapController::class, 'pengeluaran'])->name('rekap.pengeluaran');
    Route::get('rekap/pengeluaran/export', [RekapController::class, 'exportPengeluaran'])->name('rekap.pengeluaran.export');

    Route::get('hpp', [HppController::class, 'index'])->name('hpp.index');
    Route::get('hpp/laba', [HppController::class, 'laba'])->name('hpp.laba');
    Route::get('hpp/menu/{menu}', [HppController::class, 'edit'])->name('hpp.edit');
    Route::put('hpp/menu/{menu}', [HppController::class, 'simpan'])->name('hpp.simpan');

    Route::resource('bahans', BahanController::class)->except(['show', 'create']);

    Route::post('kuota', [KuotaController::class, 'simpan'])->name('kuota.simpan');

    Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');

    Route::get('nota/pengaturan', [NotaPengaturanController::class, 'index'])->name('nota.pengaturan');
    Route::post('nota/pengaturan', [NotaPengaturanController::class, 'simpan'])->name('nota.pengaturan.simpan');

    Route::patch('users/{user}/toggle', [UsersController::class, 'toggle'])->name('users.toggle');
    Route::resource('users', UsersController::class)->except(['show']);

    Route::delete('pembayarans/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayarans.destroy');
    Route::resource('detail_pesanans', Detail_PesananController::class);

    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
