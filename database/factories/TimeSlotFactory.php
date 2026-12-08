<?php

namespace Database\Factories;

use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slot_number' => $this->faker->numberBetween(1, 10),
            'label' => 'Jam ke-'.$this->faker->numberBetween(1, 10),
            'start_time' => $this->faker->time('H:i'),
            'end_time' => $this->faker->time('H:i'),
            'is_break' => $this->faker->boolean(20),
        ];
    }
}
