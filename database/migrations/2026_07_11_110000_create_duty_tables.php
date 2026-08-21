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
        Schema::create('duty_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->date('date');
            $table->enum('shift', ['pagi', 'siang'])->default('pagi');
            $table->string('post', 50)->nullable()->comment('mis. Gerbang Utama, Lobby');
            $table->timestamps();

            $table->unique(['teacher_id', 'date', 'shift'], 'duty_unique');
        });

        Schema::create('duty_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('duty_schedule_id')->constrained('duty_schedules')->cascadeOnDelete();
            $table->foreignUuid('student_id')->nullable()->constrained('students')->nullOnDelete()->comment('nullable, bisa kejadian umum');
            $table->enum('activity_type', ['terlambat', 'izin_keluar', 'tamu', 'kejadian_lain']);
            $table->time('time');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('duty_logs');
        Schema::dropIfExists('duty_schedules');
    }
};
