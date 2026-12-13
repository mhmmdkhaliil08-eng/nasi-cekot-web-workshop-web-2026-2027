<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bahan baku dan harga per satuannya
        Schema::create('bahans', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->string('nama', 100);
            $table->string('satuan', 30);
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->timestamps();
        });

        // Pengaturan HPP per menu: satu resep menghasilkan berapa porsi, dan biaya lain per porsi
        Schema::create('hpp_menus', function (Blueprint $table) {
            $table->id('id_hpp');
            $table->unsignedBigInteger('id_menu')->unique();
            $table->unsignedInteger('hasil_porsi')->default(1);
            $table->decimal('biaya_lain', 12, 2)->default(0);
            $table->timestamps();
        });

        // Daftar bahan di resep tiap menu (jumlah untuk SATU KALI MASAK)
        Schema::create('resep_menus', function (Blueprint $table) {
            $table->id('id_resep');
            $table->unsignedBigInteger('id_menu')->index();
            $table->unsignedBigInteger('id_bahan')->index();
            $table->decimal('jumlah', 12, 3);
            $table->timestamps();
            $table->unique(['id_menu', 'id_bahan']);
        });

        // HPP per porsi yang dicatat saat pesanan dibuat (kosong untuk pesanan lama)
        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->decimal('hpp_satuan', 12, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->dropColumn('hpp_satuan');
        });

        Schema::dropIfExists('resep_menus');
        Schema::dropIfExists('hpp_menus');
        Schema::dropIfExists('bahans');
    }
};
