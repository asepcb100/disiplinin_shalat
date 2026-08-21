<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_extracurriculars', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('extracurricular_id')->constrained('extracurriculars')->cascadeOnDelete();
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->date('joined_date');
            $table->enum('status', ['aktif', 'nonaktif', 'keluar'])->default('aktif');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'extracurricular_id', 'academic_year_id'], 'student_extracurriculars_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_extracurriculars');
    }
};
