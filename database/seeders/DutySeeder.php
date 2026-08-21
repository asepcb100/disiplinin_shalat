<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DutySchedule;
use App\Models\DutyLog;
use App\Models\Teacher;
use App\Models\Student;

class DutySeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::all();
        $students = Student::all();

        if ($teachers->count() == 0 || $students->count() == 0) return;

        $piketTeacher = $teachers->random();
        
        $dutySchedule = DutySchedule::create([
            'teacher_id' => $piketTeacher->id,
            'date' => now()->toDateString(),
            'shift' => 'pagi',
            'post' => 'Gerbang Depan',
        ]);

        DutyLog::create([
            'duty_schedule_id' => $dutySchedule->id,
            'student_id' => $students->random()->id,
            'activity_type' => 'terlambat',
            'time' => '07:15',
            'description' => 'Terlambat 15 menit',
        ]);
    }
}
