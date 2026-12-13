<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id('id_penjualan');
            $table->foreignId('id_pesanan')->constrained('pesanans','id_pesanan')->cascadeOnDelete();
            $table->timestamp('tanggal_transaksi')->nullable();
            $table->decimal('total',10,2);
            $table->enum('metode_bayar',['cash','transfer','qris']);
            $table->foreignId('id_user')->nullable()->constrained('users','id_user')->cascadeOnDelete();

            $table->index('tanggal_transaksi', 'idx_penjualan_tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
