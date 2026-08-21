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
        Schema::create('sanctions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('violation_id')->nullable()->constrained('violations')->nullOnDelete();
            $table->enum('sanction_type', ['teguran_lisan', 'teguran_tertulis', 'panggilan_ortu', 'skorsing', 'dikeluarkan']);
            $table->date('sanction_date');
            $table->foreignUuid('handled_by')->constrained('users')->cascadeOnDelete()->comment('FK ke users.id (BK/Waka Kesiswaan)');
            $table->text('notes')->nullable();
            $table->enum('status', ['diproses', 'selesai'])->default('diproses');
            $table->timestamps();

            $table->index('student_id', 'sanctions_student_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sanctions');
    }
};
