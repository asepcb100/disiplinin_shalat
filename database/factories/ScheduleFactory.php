<?php

namespace Database\Factories;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'academic_period_id' => AcademicPeriod::factory(),
            'class_id' => ClassRoom::factory(),
            'status' => $this->faker->randomElement(['draft', 'published', 'archived']),
            'published_at' => $this->faker->optional()->dateTimeThisYear(),
            'published_by' => User::factory()->create(['role' => 'admin'])->id,
        ];
    }
}
