<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table): void {
            $table->text('deskripsi')->nullable()->change();
            $table->string('gambar')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table): void {
            $table->text('deskripsi')->nullable(false)->change();
            $table->string('gambar')->nullable(false)->change();
        });
    }
};
