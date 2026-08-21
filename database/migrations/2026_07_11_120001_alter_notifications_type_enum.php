<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE notifications MODIFY type ENUM(
            'schedule_published', 
            'schedule_changed', 
            'substitution', 
            'attendance_alert', 
            'violation_recorded', 
            'point_warning', 
            'sanction_issued'
        ) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE notifications MODIFY type ENUM(
            'schedule_published', 
            'schedule_changed', 
            'substitution'
        ) NOT NULL");
    }
};
