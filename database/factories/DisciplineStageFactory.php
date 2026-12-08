<?php

namespace Database\Factories;

use App\Models\DisciplineStage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DisciplineStage>
 */
class DisciplineStageFactory extends Factory
{
    protected $model = DisciplineStage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stage_code' => fake()->unique()->slug(2),
            'name' => fake()->words(3, true),
            'min_points' => 0,
            'max_points' => 30,
            'handler_role' => 'Wali Kelas',
            'counseling_action' => fake()->sentence(),
            'sanction_recommendation' => 'Teguran Lisan',
            'badge_color' => 'emerald',
            'order' => 1,
            'is_active' => true,
        ];
    }
}
