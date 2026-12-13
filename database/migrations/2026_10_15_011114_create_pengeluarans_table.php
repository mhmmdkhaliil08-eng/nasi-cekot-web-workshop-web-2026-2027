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
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id('id_pengeluaran');
            $table->timestamp('tanggal')->nullable();
            $table->enum('kategori',['bahan_baku','operasional','gaji','lainnya']);
            $table->string('keterangan');
            $table->decimal('jumlah',10,2);
            $table->foreignId('id_user')->constrained('users','id_user')->cascadeOnDelete();

            $table->index('tanggal', 'idx_pengeluaran_tanggal'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
