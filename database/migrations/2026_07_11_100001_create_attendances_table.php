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
        Schema::create('attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa', 'terlambat'])->default('hadir');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->foreignUuid('time_slot_id')->nullable()->constrained('time_slots')->cascadeOnDelete()->comment('diisi jika absensi per jam pelajaran');
            $table->foreignUuid('recorded_by')->constrained('users')->cascadeOnDelete()->comment('FK ke users.id');
            $table->text('notes')->nullable();
            $table->string('attachment_path')->nullable()->comment('surat izin/sakit');
            $table->timestamps();

            $table->unique(['student_id', 'date', 'time_slot_id'], 'attendances_unique');
            $table->index(['class_id', 'date'], 'attendances_class_date_idx');

            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->foreignUuid('location_id')->nullable()->constrained('attendance_locations')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
