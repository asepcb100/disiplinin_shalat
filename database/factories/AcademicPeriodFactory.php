<?php

namespace Database\Factories;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicPeriod>
 */
class AcademicPeriodFactory extends Factory
{
    public function definition(): array
    {
        $semester = $this->faker->randomElement([1, 2]);

        return [
            'academic_year_id' => AcademicYear::factory(),
            'semester' => $semester,
            ...$this->windowFor($semester, $this->faker->numberBetween(2020, 2030)),
            'is_current' => false,
        ];
    }

    /**
     * Pin the parent year and derive the semester window from it.
     */
    public function forYear(AcademicYear|string $year, int $semester = 1): static
    {
        $yearLabel = $year instanceof AcademicYear
            ? $year->year_label
            : $year;

        return $this->state(fn (array $attributes): array => [
            'academic_year_id' => $year instanceof AcademicYear
                ? $year->getKey()
                : AcademicYear::factory()->forYear($yearLabel)->create()->getKey(),
            'semester' => $semester,
            ...self::windowFor($semester, (int) explode('/', $yearLabel)[0]),
        ]);
    }

    public function ganjil(): static
    {
        return $this->semester(1);
    }

    public function genap(): static
    {
        return $this->semester(2);
    }

    public function current(): static
    {
        return $this->state(fn (): array => ['is_current' => true]);
    }

    private function semester(int $semester): static
    {
        return $this->state(function (array $attributes) use ($semester): array {
            $startYear = (int) explode('/', (string) $this->yearLabelFor($attributes))[0];

            return [
                'semester' => $semester,
                ...self::windowFor($semester, $startYear),
            ];
        });
    }

    /**
     * The generated parent year may not exist yet, so fall back to a label that
     * produces valid dates when the semester state is applied on its own.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function yearLabelFor(array $attributes): string
    {
        $yearId = $attributes['academic_year_id'] ?? null;

        if ($yearId instanceof AcademicYear) {
            return $yearId->year_label;
        }

        if (is_string($yearId) && ($label = AcademicYear::find($yearId)?->year_label) !== null) {
            return $label;
        }

        return $this->faker->numberBetween(2020, 2030).'/'.($this->faker->numberBetween(2021, 2031));
    }

    /**
     * @return array<string, string>
     */
    public static function windowFor(int $semester, int $startYear): array
    {
        return $semester === 1
            ? [
                'start_date' => sprintf('%d-07-01', $startYear),
                'end_date' => sprintf('%d-12-31', $startYear),
            ]
            : [
                'start_date' => sprintf('%d-01-01', $startYear + 1),
                'end_date' => sprintf('%d-06-30', $startYear + 1),
            ];
    }
}
