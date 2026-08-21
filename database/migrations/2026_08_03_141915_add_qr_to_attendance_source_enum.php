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
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('source', ['manual', 'rfid', 'gps', 'qr'])->default('manual')->comment('manual = guru piket, rfid = scan kartu, gps = presensi mandiri, qr = scan QR code')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('source', ['manual', 'rfid', 'gps'])->default('manual')->change();
        });
    }
};
