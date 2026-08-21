<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    public function definition(): array
    {
        $year = $this->faker->year();
        return [
            'year_label' => $year . '/' . ($year + 1),
            'semester' => $this->faker->randomElement([1, 2]),
            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->date(),
            'is_active' => false,
        ];
    }
}
