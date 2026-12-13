<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_pesanan')->index();
            $table->decimal('jumlah', 12, 2);
            $table->string('metode', 20);              // cash, transfer, qris
            $table->string('catatan', 255)->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
