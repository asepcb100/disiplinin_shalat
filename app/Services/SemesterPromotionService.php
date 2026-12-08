<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Moves a student roster from one semester into the next one in the chain.
 *
 * The chain reads Ganjil, Genap, Ganjil of the following year, so the roster can
 * be advanced one semester at a time without any single step having to know
 * about the whole year boundary.
 *
 * The roster is read from `students.class_id` because that column is what the
 * rest of the application scopes on (homeroom attendance, violation forms, the
 * schedule grid). `student_enrollments` records the history of those moves, so a
 * period that predates this table still promotes correctly while later periods
 * keep an auditable trail.
 */
class SemesterPromotionService
{
    public const ACTION_PROMOTE = 'promote';

    public const ACTION_RETAIN = 'retain';

    public const ACTION_TRANSFER = 'transfer';

    public const ACTION_EXIT = 'exit';

    /**
     * @param  array<string, array{action?: string, target_class_id?: ?string, notes?: ?string}>  $decisions
     * @return array<string, int>
     */
    public function promote(AcademicPeriod $source, AcademicPeriod $target, array $decisions = []): array
    {
        $this->guardValidPeriods($source, $target);

        return DB::transaction(function () use ($source, $target, $decisions): array {
            app(AcademicPeriodCloner::class)->promoteSemester($source, $target);

            $classMap = $this->buildClassMap($source, $target);

            $summary = [
                'enrolled' => 0,
                'promoted' => 0,
                'retained' => 0,
                'transferred' => 0,
                'exited' => 0,
                'unassigned' => 0,
            ];

            $sourceClasses = ClassRoom::where('academic_period_id', $source->id)->get()->keyBy('id');

            foreach ($this->rosterFor($source) as $student) {
                $sourceClass = $sourceClasses->get($student->class_id);

                if (! $sourceClass) {
                    $summary['unassigned']++;

                    continue;
                }

                $decision = $decisions[$student->id] ?? [];
                $action = $this->normalizeAction($decision['action'] ?? self::ACTION_PROMOTE);

                if ($action === self::ACTION_EXIT) {
                    $student->update(['class_id' => null]);
                    $summary['exited']++;

                    continue;
                }

                $targetClass = $this->resolveTargetClass($sourceClass, $action, $decision, $classMap, $target);

                if (! $targetClass) {
                    $summary['unassigned']++;

                    continue;
                }

                StudentEnrollment::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'academic_period_id' => $target->id,
                    ],
                    [
                        'class_room_id' => $targetClass->id,
                        'grade' => $targetClass->grade,
                        'major' => $targetClass->major,
                        'status' => 'active',
                        'promoted' => $action !== self::ACTION_RETAIN,
                        'from_class_room_id' => $sourceClass->id,
                        'notes' => $decision['notes'] ?? null,
                    ],
                );

                $student->update(['class_id' => $targetClass->id]);

                $summary['enrolled']++;
                $summary[$this->summaryKeyFor($action)]++;
            }

            return $summary;
        }, 3);
    }

    /**
     * The target has to be the very next semester in the chain, so a promotion
     * can neither skip a semester nor move backwards.
     */
    private function guardValidPeriods(AcademicPeriod $source, AcademicPeriod $target): void
    {
        if ($source->is($target)) {
            throw new InvalidArgumentException('Periode sumber dan tujuan tidak boleh sama.');
        }

        $expected = $source->nextInChain();

        if ($expected === null || ! $target->is($expected)) {
            throw new InvalidArgumentException(
                'Promosi hanya boleh ke semester berikutnya: Ganjil ke Genap, atau Genap ke Ganjil tahun berikutnya.'
            );
        }
    }

    /**
     * The students the source period is responsible for.
     *
     * @return Collection<int, Student>
     */
    private function rosterFor(AcademicPeriod $source)
    {
        $sourceClassIds = ClassRoom::where('academic_period_id', $source->id)->pluck('id');

        return Student::query()
            ->whereIn('class_id', $sourceClassIds)
            ->orderBy('full_name')
            ->get();
    }

    /**
     * Grade and major both carry over, so the target class is looked up by the
     * pair. A class that only has a promoted counterpart has no same-grade match,
     * which is what makes a repeating student unassignable until the school
     * creates a class for them.
     *
     * @param  array<string, array{next_grade: ?ClassRoom, same_grade: ?ClassRoom}>  $classMap
     */
    private function resolveTargetClass(
        ClassRoom $sourceClass,
        string $action,
        array $decision,
        array $classMap,
        AcademicPeriod $target,
    ): ?ClassRoom {
        if ($action === self::ACTION_TRANSFER) {
            $requested = $decision['target_class_id'] ?? null;

            if (! $requested) {
                return null;
            }

            return ClassRoom::where('academic_period_id', $target->id)->find($requested);
        }

        $key = $action === self::ACTION_RETAIN ? 'same_grade' : 'next_grade';

        $mapped = $classMap[$sourceClass->id][$key] ?? null;

        if ($mapped) {
            return $mapped;
        }

        // A repeating student stays in the same grade, and a Ganjil to Genap clone
        // keeps grades as they are, so the target class may not exist yet. It is
        // created on demand instead of leaving the student unassigned.
        if ($action !== self::ACTION_RETAIN) {
            return null;
        }

        return ClassRoom::firstOrCreate(
            [
                'academic_period_id' => $target->id,
                'name' => $this->retainClassName($sourceClass, $target),
            ],
            [
                'homeroom_teacher_id' => null,
                'grade' => $sourceClass->grade,
                'major' => $sourceClass->major,
                'capacity' => $sourceClass->capacity,
                'shift' => $sourceClass->shift,
            ],
        );
    }

    /**
     * A retained roster needs its own class, so the source name is suffixed to
     * keep it distinct from the promoted class of the same grade.
     */
    private function retainClassName(ClassRoom $sourceClass, AcademicPeriod $target): string
    {
        $base = Str::of($sourceClass->name)
            ->replaceMatches('/\s*\(repeat(\s*\(\d+\))?\)$/i', '')
            ->trim()
            ->append(' (Repeat)')
            ->toString();

        if (! ClassRoom::where('academic_period_id', $target->id)->where('name', $base)->exists()) {
            return $base;
        }

        $suffix = 2;

        while (ClassRoom::where('academic_period_id', $target->id)->where('name', "{$base} ({$suffix})")->exists()) {
            $suffix++;
        }

        return "{$base} ({$suffix})";
    }

    /**
     * Map every source class to the class it promotes into.
     *
     * The promoted grade only advances when the target opens a new school year,
     * so a Ganjil to Genap promotion resolves back to the class of the same
     * grade, which the cloner copied over under the same name.
     *
     * @return array<string, array{next_grade: ?ClassRoom, same_grade: ?ClassRoom}>
     */
    private function buildClassMap(AcademicPeriod $source, AcademicPeriod $target): array
    {
        $byGradeAndMajor = [];

        foreach (ClassRoom::where('academic_period_id', $target->id)->get() as $targetClass) {
            $byGradeAndMajor[$this->gradeMajorKey($targetClass->grade, $targetClass->major)][] = $targetClass;
        }

        $gradeStep = $target->startsNewSchoolYear() ? 1 : 0;

        $map = [];

        foreach (ClassRoom::where('academic_period_id', $source->id)->get() as $sourceClass) {
            $map[$sourceClass->id] = [
                'next_grade' => $byGradeAndMajor[$this->gradeMajorKey($sourceClass->grade + $gradeStep, $sourceClass->major)][0] ?? null,
                'same_grade' => $byGradeAndMajor[$this->gradeMajorKey($sourceClass->grade, $sourceClass->major)][0] ?? null,
            ];
        }

        return $map;
    }

    private function gradeMajorKey(?int $grade, ?string $major): string
    {
        return $grade.'|'.($major ?? '');
    }

    private function normalizeAction(string $action): string
    {
        return in_array($action, [
            self::ACTION_PROMOTE,
            self::ACTION_RETAIN,
            self::ACTION_TRANSFER,
            self::ACTION_EXIT,
        ], true) ? $action : self::ACTION_PROMOTE;
    }

    private function summaryKeyFor(string $action): string
    {
        return match ($action) {
            self::ACTION_RETAIN => 'retained',
            self::ACTION_TRANSFER => 'transferred',
            default => 'promoted',
        };
    }
}
