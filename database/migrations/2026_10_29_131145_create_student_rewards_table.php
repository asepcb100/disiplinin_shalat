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
        Schema::create('student_rewards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('academic_period_id')->nullable()->constrained('academic_periods')->nullOnDelete();
            $table->foreignUuid('reward_category_id')->constrained('reward_categories')->cascadeOnDelete();
            $table->foreignUuid('attendance_id')->nullable()->constrained('attendances')->nullOnDelete();
            $table->integer('point_awarded')->default(1);
            $table->date('date');
            $table->text('notes')->nullable();
            $table->string('attachment_path')->nullable();
            $table->foreignUuid('awarded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'date']);
            $table->unique(['student_id', 'date', 'reward_category_id'], 'uniq_student_reward_per_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_rewards');
    }
};
