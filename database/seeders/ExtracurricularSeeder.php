<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Extracurricular;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        $period = AcademicPeriod::current();
        if (! $period) {
            return;
        }

        $pembinaEkskulRole = Role::where('name', 'pembina_ekskul')->first();

        $teachers = Teacher::inRandomOrder()->take(2)->get();
        if ($teachers->isEmpty()) {
            return;
        }

        $ekskuls = [
            [
                'code' => 'PRMK',
                'name' => 'Pramuka',
                'schedule_day' => 'sabtu',
                'schedule_time' => '14:00:00',
                'location' => 'Lapangan Utama',
                'quota' => 100,
                'description' => 'Ekstrakurikuler wajib untuk pembentukan karakter.',
            ],
            [
                'code' => 'FTSL',
                'name' => 'Futsal',
                'schedule_day' => 'jumat',
                'schedule_time' => '15:30:00',
                'location' => 'Lapangan Olahraga',
                'quota' => 30,
                'description' => 'Ekstrakurikuler olahraga futsal putra dan putri.',
            ],
        ];

        foreach ($ekskuls as $index => $ekskul) {
            $teacher = $teachers[$index % $teachers->count()];

            if ($pembinaEkskulRole && $teacher->user) {
                // Attach role to user if not already attached
                if (! $teacher->user->roles()->where('role_id', $pembinaEkskulRole->id)->exists()) {
                    $teacher->user->roles()->attach($pembinaEkskulRole->id, [
                        'id' => Str::uuid(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $extracurricular = Extracurricular::create(array_merge($ekskul, [
                'id' => Str::uuid(),
                'coach_teacher_id' => $teacher->id,
                'academic_period_id' => $period->id,
                'is_active' => true,
            ]));

            // Enroll some students
            $students = Student::inRandomOrder()->take(5)->get();
            foreach ($students as $student) {
                $extracurricular->students()->attach($student->id, [
                    'id' => Str::uuid(),
                    'academic_period_id' => $period->id,
                    'joined_date' => now(),
                    'status' => 'aktif',
                ]);
            }
        }
    }
}
