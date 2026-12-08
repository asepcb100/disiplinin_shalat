<?php

namespace Database\Factories;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassRoom>
 */
class ClassRoomFactory extends Factory
{
    public function definition(): array
    {
        $grade = $this->faker->numberBetween(10, 12);

        return [
            'academic_period_id' => AcademicPeriod::factory(),
            'homeroom_teacher_id' => Teacher::factory(),
            'name' => 'Kelas '.$grade.'-'.strtoupper($this->faker->randomLetter()),
            'grade' => $grade,
            'major' => $this->faker->randomElement(['IPA', 'IPS', 'Bahasa']),
            'capacity' => $this->faker->numberBetween(30, 36),
        ];
    }
}
