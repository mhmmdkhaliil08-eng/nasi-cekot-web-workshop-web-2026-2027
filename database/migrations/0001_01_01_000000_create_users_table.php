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
        // 1. Ini tabel users kustom sesuai kebutuhan Anda
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user'); // Menggunakan id_user sesuai database Anda
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'sales']);
            $table->unsignedTinyInteger('status_aktif')->default(1);
            $table->timestamps();
        });

        // 2. Ini tetap dipertahankan untuk fitur reset password bawaan Laravel
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. Ini tetap dipertahankan untuk mengelola login session user
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            // PERBAIKAN: Disesuaikan menjadi id_user karena primary key tabel users Anda adalah id_user
            $table->foreignId('user_id')->nullable()->index()->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
