<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menu tanpa baris di tabel ini = tanpa batas
        Schema::create('kuota_menus', function (Blueprint $table) {
            $table->id('id_kuota');
            $table->unsignedBigInteger('id_menu')->unique();
            $table->unsignedInteger('kuota_harian')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuota_menus');
    }
};
