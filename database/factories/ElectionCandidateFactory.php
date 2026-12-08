<?php

namespace Database\Factories;

use App\Models\ElectionCandidate;
use App\Models\ElectionPeriod;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ElectionCandidate>
 */
class ElectionCandidateFactory extends Factory
{
    public function definition(): array
    {
        $chairman = Student::factory()->create();
        $vice = Student::factory()->create();

        return [
            'election_period_id' => ElectionPeriod::factory(),
            'candidate_number' => $this->faker->unique()->numberBetween(1, 10),
            'chairman_name' => $chairman->full_name,
            'chairman_student_id' => $chairman->id,
            'chairman_photo_path' => null,
            'vice_chairman_name' => $vice->full_name,
            'vice_chairman_student_id' => $vice->id,
            'vice_chairman_photo_path' => null,
            'pair_photo_path' => null,
            'vision' => $this->faker->paragraph(),
            'mission' => implode("\n", $this->faker->sentences(3)),
            'document_path' => null,
            'is_active' => true,
        ];
    }
}
