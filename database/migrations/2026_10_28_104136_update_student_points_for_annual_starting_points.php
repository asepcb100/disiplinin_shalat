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
        Schema::table('student_points', function (Blueprint $table) {
            $table->foreignUuid('academic_year_id')->nullable()->after('student_id')->constrained('academic_years')->cascadeOnDelete();
            $table->uuid('academic_period_id')->nullable()->change();
            $table->integer('starting_point')->default(100)->after('academic_period_id');
            $table->integer('points_deducted')->default(0)->after('starting_point');
            $table->integer('remaining_point')->default(100)->after('points_deducted');
            $table->string('stage_code', 50)->nullable()->after('level');
            $table->timestamp('last_recalculated_at')->nullable()->after('stage_code');
            $table->index(['student_id', 'academic_year_id'], 'student_points_student_year_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_points', function (Blueprint $table) {
            $table->dropIndex('student_points_student_year_idx');
            $table->dropForeign(['academic_year_id']);
            $table->dropColumn([
                'academic_year_id',
                'starting_point',
                'points_deducted',
                'remaining_point',
                'stage_code',
                'last_recalculated_at',
            ]);
        });
    }
};
