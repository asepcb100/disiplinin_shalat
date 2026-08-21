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
        Schema::create('violation_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 20)->unique();
            $table->string('name', 150);
            $table->enum('severity', ['ringan', 'sedang', 'berat'])->default('ringan');
            $table->smallInteger('point_value');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('violations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('violation_category_id')->constrained('violation_categories')->cascadeOnDelete();
            $table->foreignUuid('reported_by')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->smallInteger('point_deducted')->comment('salinan point_value saat kejadian');
            $table->text('description')->nullable();
            $table->enum('status', ['tercatat', 'diverifikasi', 'ditindaklanjuti'])->default('tercatat');
            $table->timestamps();

            $table->index(['student_id', 'date'], 'violations_student_idx');
        });

        Schema::create('violation_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('violation_id')->constrained('violations')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->timestamps();
        });

        Schema::create('student_points', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->integer('total_point')->default(0);
            $table->enum('level', ['aman', 'peringatan', 'sp1', 'sp2', 'terancam_dikeluarkan'])->default('aman');
            $table->timestamps();

            $table->unique(['student_id', 'academic_year_id'], 'student_points_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_points');
        Schema::dropIfExists('violation_images');
        Schema::dropIfExists('violations');
        Schema::dropIfExists('violation_categories');
    }
};
