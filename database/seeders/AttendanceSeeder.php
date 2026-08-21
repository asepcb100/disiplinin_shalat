<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use App\Models\AcademicYear;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $adminUser = User::where('role', 'admin')->first();
        $academicYear = AcademicYear::where('is_active', true)->first();

        if ($students->count() == 0 || !$adminUser || !$academicYear) {
            return;
        }

        for ($i = 0; $i < 30; $i++) {
            $student = $students->random();
            Attendance::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'academic_year_id' => $academicYear->id,
                'date' => now()->subDays(rand(1, 10)),
                'status' => collect(['alpa', 'izin', 'sakit', 'terlambat'])->random(),
                'recorded_by' => $adminUser->id,
            ]);
        }
    }
}
