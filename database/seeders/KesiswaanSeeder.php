<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\DutyLog;
use App\Models\DutySchedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KesiswaanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Data Fundamental
        $academicYear = AcademicYear::factory()->create(['is_active' => true]);
        $period = AcademicPeriod::factory()->forYear($academicYear)->current()->create();

        $teachers = Teacher::factory(10)->create();

        $classes = ClassRoom::factory(3)->create([
            'academic_period_id' => $period->id,
            'homeroom_teacher_id' => $teachers->random()->id,
        ]);

        $students = collect();
        foreach ($classes as $classRoom) {
            $classStudents = Student::factory(10)->create([
                'class_id' => $classRoom->id,
            ]);
            $students = $students->merge($classStudents);

            foreach ($classStudents as $student) {
                if (rand(0, 1)) {
                    $parent = User::factory()->create(['role' => 'parent']);
                    $student->parents()->attach($parent->id, ['relationship' => 'ayah']);
                }
            }
        }

        // 2. Master Kategori Pelanggaran
        $violationCategories = [
            ['code' => 'R01', 'name' => 'Terlambat Masuk Sekolah', 'severity' => 'ringan', 'point_value' => 5],
            ['code' => 'R02', 'name' => 'Atribut Tidak Lengkap', 'severity' => 'ringan', 'point_value' => 10],
            ['code' => 'S01', 'name' => 'Membolos', 'severity' => 'sedang', 'point_value' => 20],
            ['code' => 'B01', 'name' => 'Berkelahi', 'severity' => 'berat', 'point_value' => 50],
            ['code' => 'B02', 'name' => 'Membawa Senjata Tajam', 'severity' => 'berat', 'point_value' => 100],
        ];

        foreach ($violationCategories as $vc) {
            ViolationCategory::create(array_merge($vc, ['id' => Str::uuid()]));
        }
        $vCats = ViolationCategory::all();

        // 6. Catatan Pelanggaran Dummy (Observer will automatically handle points & notifications)
        // Disable events temporarily if you don't want massive notifications sent during seeding,
        // but we want to test Observer point calculation, so we leave it on.
        for ($i = 0; $i < 20; $i++) {
            $student = $students->random();
            $category = $vCats->random();
            Violation::create([
                'student_id' => $student->id,
                'violation_category_id' => $category->id,
                'reported_by' => $teachers->random()->user_id ?? User::where('role', 'teacher')->first()->id,
                'date' => now()->subDays(rand(1, 30)),
                'point_deducted' => $category->point_value,
                'description' => 'Melanggar tata tertib ('.$category->name.')',
                'status' => 'tercatat',
            ]);
        }

        // 7. Absensi Dummy (Alpa, Izin, Terlambat)
        for ($i = 0; $i < 30; $i++) {
            $student = $students->random();
            Attendance::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'academic_period_id' => $period->id,
                'date' => now()->subDays(rand(1, 10)),
                'status' => collect(['alpa', 'izin', 'sakit', 'terlambat'])->random(),
                'recorded_by' => User::where('role', 'admin')->first()->id,
            ]);
        }

        // 8. Guru Piket Dummy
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
