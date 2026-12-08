<?php

namespace Database\Factories;

use App\Models\AcademicPeriod;
use App\Models\Student;
use App\Models\StudentCard;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentCardFactory extends Factory
{
    protected $model = StudentCard::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'card_number' => date('Y').'-'.str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'rfid_uid' => strtoupper($this->faker->unique()->bothify('??##??##')),
            'academic_period_id' => AcademicPeriod::factory(),
            'issued_date' => now()->subDays($this->faker->numberBetween(1, 100)),
            'valid_until' => now()->addYears(3),
            'status' => 'aktif',
        ];
    }
}
