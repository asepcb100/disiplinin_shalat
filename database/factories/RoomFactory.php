<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->lexify('R-???'),
            'name' => 'Ruang ' . $this->faker->numberBetween(100, 999),
            'capacity' => $this->faker->numberBetween(20, 40),
            'type' => $this->faker->randomElement(['classroom', 'lab', 'hall', 'library', 'other']),
        ];
    }
}
