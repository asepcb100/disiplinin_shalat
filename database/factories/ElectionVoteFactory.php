<?php

namespace Database\Factories;

use App\Models\ElectionCandidate;
use App\Models\ElectionPeriod;
use App\Models\ElectionVote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ElectionVote>
 */
class ElectionVoteFactory extends Factory
{
    public function definition(): array
    {
        $period = ElectionPeriod::factory()->create();
        $candidate = ElectionCandidate::factory()->create(['election_period_id' => $period->id]);

        return [
            'election_period_id' => $period->id,
            'candidate_id' => $candidate->id,
            'voter_id' => User::factory()->create()->id,
            'voter_role' => $this->faker->randomElement(['student', 'teacher', 'staff']),
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'voted_at' => $this->faker->dateTime(),
        ];
    }
}
