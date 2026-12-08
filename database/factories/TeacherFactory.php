<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create(['role' => 'teacher'])->id,
            'nip' => $this->faker->unique()->numerify('198##########'),
            'employee_number' => $this->faker->unique()->numerify('19##########'),
            'specialization' => $this->faker->randomElement(['Matematika', 'Sains', 'Bahasa', 'Umum', 'Seni']),
            'max_hours_per_week' => $this->faker->numberBetween(16, 24),
        ];
    }
}
