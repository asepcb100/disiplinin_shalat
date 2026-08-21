<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\Teacher;

class ClassRoomSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $teachers = Teacher::all();

        if ($academicYear && $teachers->count() > 0) {
            ClassRoom::factory(3)->create([
                'academic_year_id' => $academicYear->id,
                'homeroom_teacher_id' => $teachers->random()->id,
            ]);
        }
    }
}
