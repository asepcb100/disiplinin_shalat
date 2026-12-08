<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ClassRoomSeeder extends Seeder
{
    public function run(): void
    {
        $period = AcademicPeriod::current();
        $teachers = Teacher::all();

        if ($period && $teachers->count() > 0) {
            ClassRoom::factory(3)->create([
                'academic_period_id' => $period->id,
                'homeroom_teacher_id' => $teachers->random()->id,
            ]);
        }
    }
}
