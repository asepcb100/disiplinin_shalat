<?php

namespace Database\Factories;

use App\Models\ElectionCandidate;
use App\Models\ElectionCandidateProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ElectionCandidateProgram>
 */
class ElectionCandidateProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'candidate_id' => ElectionCandidate::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
