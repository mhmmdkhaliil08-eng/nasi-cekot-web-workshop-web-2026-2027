<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pesanans MODIFY catatan TEXT NULL");
            DB::statement("ALTER TABLE pesanans MODIFY status ENUM('menuggu_konfirmasi','menunggu_konfirmasi','dikonfirmasi','diproses','diantar','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_konfirmasi'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pesanans MODIFY catatan TEXT NOT NULL");
        }
    }
};

