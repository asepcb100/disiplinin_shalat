<?php

namespace Database\Factories;

use App\Models\Scholarship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scholarship>
 */
class ScholarshipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Program Indonesia Pintar (PIP)',
                'Beasiswa Sang Surya Lazismu',
                'Beasiswa Prestasi Akademik',
                'Beasiswa Tahfidz Al-Qur\'an',
                'Bantuan Alumni Peduli',
            ]),
            'code' => 'SCH-'.fake()->unique()->numerify('####'),
            'category' => fake()->randomElement(['prestasi', 'afirmasi_kip', 'tahfidz', 'lazismu', 'yayasan', 'alumni']),
            'source' => fake()->randomElement(['Kemendikbud', 'Lazismu Beji', 'Kas Sekolah', 'Alumni 2015']),
            'default_amount' => fake()->randomElement([500000, 1000000, 1500000, 2000000]),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
