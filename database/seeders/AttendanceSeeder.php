<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $adminUser = User::where('role', 'admin')->first();
        $period = AcademicPeriod::current();

        if ($students->count() == 0 || ! $adminUser || ! $period) {
            return;
        }

        for ($i = 0; $i < 30; $i++) {
            $student = $students->random();
            Attendance::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'academic_period_id' => $period->id,
                'date' => now()->subDays(rand(1, 10)),
                'status' => collect(['alpa', 'izin', 'sakit', 'terlambat'])->random(),
                'recorded_by' => $adminUser->id,
            ]);
        }
    }
}
