<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id('id_audit_log');
            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();
            $table->string('nama_user', 100)->nullable();
            $table->string('role_user', 30)->nullable();
            $table->string('aksi', 60)->index();
            $table->string('entitas', 50)->index();
            $table->unsignedBigInteger('id_entitas')->nullable()->index();
            $table->string('kode_referensi', 60)->nullable()->index();
            $table->text('keterangan');
            $table->json('data_tambahan')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
