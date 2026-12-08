<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\DutyLog;
use App\Models\DutySchedule;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class DutySeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::all();
        $students = Student::all();

        if ($teachers->isEmpty() || $students->isEmpty()) {
            return;
        }

        $period = AcademicPeriod::current();
        $piketTeachers = $teachers->random(min(3, $teachers->count()));
        $days = array_keys(DutySchedule::DAYS);
        $created = 0;

        foreach ($piketTeachers as $index => $teacher) {
            $day = $days[$index % count($days)];

            $dutySchedule = DutySchedule::firstOrCreate(
                [
                    'teacher_id' => $teacher->id,
                    'day_of_week' => $day,
                    'shift' => $index % 2 === 0 ? 'pagi' : 'siang',
                    'academic_period_id' => $period?->id,
                ],
                ['post' => $index % 2 === 0 ? 'Gerbang Depan' : 'Gerbang Belakang'],
            );

            if ($dutySchedule->logs()->exists()) {
                continue;
            }

            DutyLog::create([
                'duty_schedule_id' => $dutySchedule->id,
                'recorded_by' => $teacher->user_id ?? null,
                'student_id' => $students->random()->id,
                'activity_type' => 'terlambat',
                'time' => '07:15',
                'description' => 'Terlambat 15 menit',
            ]);

            $created++;
        }

        $this->command?->info("Duty: {$created} jadwal piket + log terlambat dibuat.");
    }
}
