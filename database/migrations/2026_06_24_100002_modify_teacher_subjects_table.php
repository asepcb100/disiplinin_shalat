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
        Schema::dropIfExists('teacher_subjects');
        
        Schema::create('teacher_subjects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignUuid('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignUuid('class_room_id')->constrained('classes')->cascadeOnDelete();
            $table->integer('hours')->default(2);
            $table->timestamps();

            // Memastikan satu guru tidak mengajar mapel yang sama di kelas yang sama lebih dari satu kali
            $table->unique(['teacher_id', 'subject_id', 'class_room_id'], 'ts_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_subjects');
    }
};
