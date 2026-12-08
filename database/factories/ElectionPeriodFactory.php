<?php

namespace Database\Factories;

use App\Models\AcademicPeriod;
use App\Models\ElectionPeriod;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ElectionPeriod>
 */
class ElectionPeriodFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-1 week', 'now');

        return [
            'academic_period_id' => AcademicPeriod::factory()->create()->id,
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'start_datetime' => $start,
            'end_datetime' => (clone $start)->modify('+1 day'),
            'status' => $this->faker->randomElement(['draft', 'scheduled', 'ongoing', 'closed']),
            'is_active' => false,
            'created_by' => User::factory()->create()->id,
        ];
    }
}
