<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A school year is one row carrying both semester windows, so the factory
 * generates the four dates together instead of picking a semester.
 *
 * @extends Factory<AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    /**
     * Year labels already handed out in this process.
     *
     * `academic_years` is unique on `year_label`, so a purely random year
     * collides as soon as a test creates more than one. Collisions push the year
     * forward instead of failing the insert.
     *
     * @var array<string, true>
     */
    private static array $used = [];

    public function definition(): array
    {
        $startYear = $this->uniqueStartYear();

        self::$used[(string) $startYear] = true;

        return [
            'year_label' => $startYear.'/'.($startYear + 1),
            ...self::windowFor($startYear),
            'is_active' => false,
        ];
    }

    private function uniqueStartYear(): int
    {
        $startYear = $this->faker->numberBetween(2020, 2030);

        while (isset(self::$used[(string) $startYear])) {
            $startYear++;
        }

        return $startYear;
    }

    /**
     * Pin the year label and derive both semester windows from it.
     *
     * Prefer this over passing `year_label` straight to create(), because an
     * override applied after the state would leave the dates pointing at the
     * originally generated year.
     */
    public function forYear(string $yearLabel): static
    {
        $startYear = (int) explode('/', $yearLabel)[0];

        return $this->state(fn (): array => [
            'year_label' => $yearLabel,
            ...self::windowFor($startYear),
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (): array => ['is_active' => true]);
    }

    /**
     * The four semester dates plus the year-wide bounds derived from them.
     *
     * @return array<string, string>
     */
    public static function windowFor(int $startYear): array
    {
        return [
            'ganjil_start' => sprintf('%d-07-01', $startYear),
            'ganjil_end' => sprintf('%d-12-31', $startYear),
            'genap_start' => sprintf('%d-01-01', $startYear + 1),
            'genap_end' => sprintf('%d-06-30', $startYear + 1),
            'start_date' => sprintf('%d-07-01', $startYear),
            'end_date' => sprintf('%d-06-30', $startYear + 1),
        ];
    }
}
