<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Altering enum column is best done with raw SQL in Laravel.
        DB::statement("ALTER TABLE notifications MODIFY type enum(
            'schedule_published','schedule_changed','substitution',
            'attendance_alert','violation_recorded','point_warning','sanction_issued',
            'home_visit_scheduled','home_visit_completed'
        ) NOT NULL");
    }

    public function down(): void
    {
        // We cannot reliably remove enum values without potentially breaking existing rows that use them.
        // For safety, we keep the down migration simple or empty for this specific alter.
    }
};
