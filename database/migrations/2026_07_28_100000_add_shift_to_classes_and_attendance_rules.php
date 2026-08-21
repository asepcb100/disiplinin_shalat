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
        Schema::table('classes', function (Blueprint $table) {
            $table->enum('shift', ['full', 'pagi', 'sore'])->default('full')->after('capacity');
        });

        Schema::table('attendance_rules', function (Blueprint $table) {
            $table->dropUnique('attendance_rules_day_name_unique');
            $table->enum('shift', ['full', 'pagi', 'sore'])->default('full')->after('day_name');
            $table->unique(['day_name', 'shift'], 'attendance_rules_day_shift_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_rules', function (Blueprint $table) {
            $table->dropUnique('attendance_rules_day_shift_unique');
            $table->dropColumn('shift');
            $table->unique('day_name', 'attendance_rules_day_name_unique');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn('shift');
        });
    }
};
