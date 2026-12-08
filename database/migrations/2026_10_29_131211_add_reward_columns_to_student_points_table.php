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
            $table->integer('points_rewarded')->default(0)->after('points_deducted');
            $table->integer('total_reward_records')->default(0)->after('total_point');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_points', function (Blueprint $table) {
            $table->dropColumn(['points_rewarded', 'total_reward_records']);
        });
    }
};
