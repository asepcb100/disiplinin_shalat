<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('duty_schedules', function (Blueprint $table) {
                $table->dropIndex('duty_unique');
                $table->dropForeign(['teacher_id']);
                $table->dropColumn(['date']);
                $table->string('day_of_week')->after('teacher_id');
                $table->uuid('academic_year_id')->nullable()->after('day_of_week');
                $table->index('teacher_id', 'duty_teacher_idx');
            });

            Schema::table('duty_schedules', function (Blueprint $table) {
                $table->foreign('teacher_id')->references('id')->on('teachers')->cascadeOnDelete();
                $table->foreign('academic_year_id')->references('id')->on('academic_years')->nullOnDelete();
                $table->unique(['teacher_id', 'day_of_week', 'shift', 'academic_year_id'], 'duty_weekly_unique');
            });
        } else {
            DB::statement('ALTER TABLE duty_schedules ADD INDEX duty_teacher_idx (teacher_id)');
            DB::statement('ALTER TABLE duty_schedules DROP INDEX duty_unique');
            DB::statement('ALTER TABLE duty_schedules DROP COLUMN date');
            DB::statement('ALTER TABLE duty_schedules ADD COLUMN day_of_week ENUM("senin","selasa","rabu","kamis","jumat","sabtu") NOT NULL AFTER teacher_id');
            DB::statement('ALTER TABLE duty_schedules ADD COLUMN academic_year_id CHAR(36) NULL AFTER day_of_week');
            DB::statement('ALTER TABLE duty_schedules ADD CONSTRAINT duty_schedules_academic_year_id_foreign FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE SET NULL');
            DB::statement('ALTER TABLE duty_schedules ADD UNIQUE INDEX duty_weekly_unique (teacher_id, day_of_week, shift, academic_year_id)');
            DB::statement('ALTER TABLE duty_schedules DROP INDEX duty_teacher_idx');
        }

        Schema::table('duty_logs', function (Blueprint $table) {
            $table->foreignUuid('recorded_by')->nullable()->after('duty_schedule_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('duty_logs', function (Blueprint $table) {
            $table->dropForeign(['recorded_by']);
            $table->dropColumn('recorded_by');
        });

        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            Schema::table('duty_schedules', function (Blueprint $table) {
                $table->dropIndex('duty_weekly_unique');
                $table->dropForeign(['academic_year_id']);
                $table->dropColumn(['academic_year_id', 'day_of_week']);
                $table->date('date');
                $table->unique(['teacher_id', 'date', 'shift'], 'duty_unique');
            });
        } else {
            DB::statement('ALTER TABLE duty_schedules DROP INDEX duty_weekly_unique');
            DB::statement('ALTER TABLE duty_schedules DROP FOREIGN KEY duty_schedules_academic_year_id_foreign');
            DB::statement('ALTER TABLE duty_schedules DROP COLUMN academic_year_id');
            DB::statement('ALTER TABLE duty_schedules DROP COLUMN day_of_week');
            DB::statement('ALTER TABLE duty_schedules ADD COLUMN date DATE NOT NULL AFTER teacher_id');
            DB::statement('ALTER TABLE duty_schedules ADD UNIQUE INDEX duty_unique (teacher_id, date, shift)');
        }
    }
};
