<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
        $subjects = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Biologi', 'Fisika', 'Kimia', 'Sejarah', 'Geografi', 'Ekonomi', 'Sosiologi', 'Pendidikan Agama', 'PJOK', 'Seni Budaya', 'Prakarya', 'TIK'];
        return [
            'code' => $this->faker->unique()->lexify('SUB-????'),
            'name' => $this->faker->randomElement($subjects) . ' ' . $this->faker->word(),
            'hours_per_week' => $this->faker->numberBetween(2, 6),
            'color_hex' => $this->faker->hexColor(),
            'is_active' => true,
        ];
    }
}
