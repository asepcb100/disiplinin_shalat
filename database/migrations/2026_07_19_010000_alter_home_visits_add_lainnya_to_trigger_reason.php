<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE home_visits MODIFY COLUMN trigger_reason ENUM('poin_ambang', 'permintaan_ortu', 'kasus_khusus', 'tindak_lanjut_sanksi', 'rutin', 'lainnya') NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE home_visits MODIFY COLUMN trigger_reason ENUM('poin_ambang', 'permintaan_ortu', 'kasus_khusus', 'tindak_lanjut_sanksi', 'rutin') NOT NULL");
    }
};
