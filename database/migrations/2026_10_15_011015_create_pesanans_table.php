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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->string('kode_pesanan')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_hp');
            $table->text('alamat');
            $table->text('catatan');
            $table->decimal('total_harga',10,2);
            $table->enum('status',['menuggu_konfirmasi','dikonfirmasi','diproses','diantar','selesai','dibatalkan']);
            $table->foreignId('id_user_konfirmasi')->nullable()->constrained('users','id_user')->cascadeOnDelete();
            $table->timestamp('tanggal_pesan')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index('tanggal_pesan', 'idx_pesanan_tanggal'); 
            $table->index('status', 'idx_pesanan_status');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
