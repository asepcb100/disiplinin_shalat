<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slot_number' => $this->faker->numberBetween(1, 10),
            'label' => 'Jam ke-' . $this->faker->numberBetween(1, 10),
            'start_time' => $this->faker->time('H:i'),
            'end_time' => $this->faker->time('H:i'),
            'is_break' => $this->faker->boolean(20),
        ];
    }
}
