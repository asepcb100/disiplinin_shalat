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
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id();
            $table->string('day_name', 20)->unique()->comment('Senin, Selasa, dst');
            
            // Check In Config
            $table->time('checkin_start_time')->default('05:30:00')->comment('Jam mulai boleh absen masuk');
            $table->time('late_threshold_time')->default('07:15:00')->comment('Batas waktu masuk');
            $table->integer('late_tolerance_minutes')->default(0)->comment('Toleransi telat dalam menit');
            
            // Check Out Config
            $table->time('checkout_start_time')->default('14:00:00')->comment('Jam mulai boleh absen pulang');
            $table->time('checkout_end_time')->default('18:00:00')->comment('Batas akhir absen pulang');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_rules');
    }
};
