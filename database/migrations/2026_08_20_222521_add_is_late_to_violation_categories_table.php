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
        Schema::table('violation_categories', function (Blueprint $table) {
            $table->boolean('is_late')->default(false)->after('is_active')
                ->comment('Jika true, kategori ini dipakai otomatis saat siswa terlambat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violation_categories', function (Blueprint $table) {
            $table->dropColumn('is_late');
        });
    }
};
