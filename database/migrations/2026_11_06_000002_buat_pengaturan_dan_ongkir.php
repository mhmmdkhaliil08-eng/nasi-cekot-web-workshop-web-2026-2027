<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengaturan toko (jam buka, minimum order, dll.) disimpan sebagai pasangan kunci-nilai
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id('id_pengaturan');
            $table->string('kunci', 100)->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });

        // Zona pengantaran dan tarifnya
        Schema::create('zona_ongkirs', function (Blueprint $table) {
            $table->id('id_zona');
            $table->string('nama', 100);
            $table->decimal('tarif', 10, 2)->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Kolom layanan dan ongkir pada pesanan (pesanan lama otomatis dianggap "antar" dengan ongkir 0)
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('jenis_layanan', 10)->default('antar');
            $table->unsignedBigInteger('id_zona')->nullable();
            $table->decimal('ongkir', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['jenis_layanan', 'id_zona', 'ongkir']);
        });

        Schema::dropIfExists('zona_ongkirs');
        Schema::dropIfExists('pengaturans');
    }
};
