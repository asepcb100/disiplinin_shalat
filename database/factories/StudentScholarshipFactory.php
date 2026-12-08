<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\StudentScholarship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentScholarship>
 */
class StudentScholarshipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'scholarship_id' => Scholarship::factory(),
            'student_id' => Student::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'assistance_type' => fake()->randomElement(['tunai', 'potongan_spp', 'seragam_buku']),
            'amount' => fake()->randomElement([500000, 1000000, 1500000, 2000000]),
            'received_date' => fake()->date(),
            'reference_number' => 'SK-'.fake()->numerify('####/BS/2026'),
            'notes' => fake()->sentence(),
            'proof_file_path' => null,
            'recorded_by' => null,
        ];
    }
}
