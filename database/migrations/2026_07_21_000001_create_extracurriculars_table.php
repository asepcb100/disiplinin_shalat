<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 20);
            $table->string('name', 100)->comment('mis. Pramuka, Futsal, PMR, Paskibra');
            $table->foreignUuid('coach_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->enum('schedule_day', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'])->nullable();
            $table->time('schedule_time')->nullable();
            $table->string('location', 100)->nullable();
            $table->unsignedSmallInteger('quota')->nullable()->comment('batas maksimal peserta, null = tanpa batas');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['code', 'academic_year_id'], 'extracurriculars_code_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extracurriculars');
    }
};
