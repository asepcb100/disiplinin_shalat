<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\User;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $classes = ClassRoom::all();

        foreach ($classes as $classRoom) {
            $students = Student::factory(10)->create([
                'class_id' => $classRoom->id,
            ]);

            foreach ($students as $student) {
                if (rand(0, 1)) {
                    $parent = User::factory()->create(['role' => 'parent']);
                    $student->parents()->attach($parent->id, ['relationship' => 'ayah']);
                }
            }
        }
    }
}
