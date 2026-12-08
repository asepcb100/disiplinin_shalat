<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use Database\Factories\AcademicYearFactory;
use Illuminate\Database\Seeder;

/**
 * Seeds one deterministic school year with its two semesters.
 *
 * The factory generates a random year, so seeding twice produced several rows
 * all flagged active, which makes AcademicYear::active() ambiguous. Both flags
 * are cleared first and the year is matched on its label, so a re-seed converges
 * on the same year instead of duplicating it.
 */
class AcademicYearSeeder extends Seeder
{
    private const ACTIVE_YEAR = '2026/2027';

    public function run(): void
    {
        AcademicYear::query()->update(['is_active' => false]);
        AcademicPeriod::query()->update(['is_current' => false]);

        $year = AcademicYear::firstOrCreate(
            ['year_label' => self::ACTIVE_YEAR],
            [
                ...AcademicYearFactory::windowFor((int) explode('/', self::ACTIVE_YEAR)[0]),
                'is_active' => true,
            ],
        );

        $year->forceFill(['is_active' => true])->save();

        foreach ([1, 2] as $semester) {
            $period = AcademicPeriod::firstOrCreate(
                [
                    'academic_year_id' => $year->id,
                    'semester' => $semester,
                ],
                $this->periodAttributes($year, $semester),
            );

            $period->forceFill($this->periodAttributes($year, $semester))->save();
        }

        $year->ganjil()->first()?->markAsCurrent();
    }

    /**
     * @return array<string, string>
     */
    private function periodAttributes(AcademicYear $year, int $semester): array
    {
        return $semester === 1
            ? ['start_date' => $year->ganjil_start, 'end_date' => $year->ganjil_end, 'is_current' => false]
            : ['start_date' => $year->genap_start, 'end_date' => $year->genap_end, 'is_current' => false];
    }
}
