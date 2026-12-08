<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Services\SemesterPromotionService;
use Database\Factories\AcademicYearFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class PromotionController extends Controller
{
    public function __construct(
        protected SemesterPromotionService $promotionService,
    ) {}

    public function index(AcademicPeriod $period)
    {
        $this->guardPromotable($period);

        $target = $this->resolveTarget($period);

        $classes = ClassRoom::where('academic_period_id', $period->id)
            ->with(['students' => fn ($query) => $query->orderBy('full_name')])
            ->withCount('students')
            ->orderBy('grade')
            ->orderBy('name')
            ->get();

        $targetClasses = ClassRoom::where('academic_period_id', $target->id)
            ->orderBy('grade')
            ->orderBy('name')
            ->get();

        return view('promotion.index', [
            'period' => $period,
            'target' => $target,
            'classes' => $classes,
            'targetClasses' => $targetClasses,
            'advancesGrade' => $target->startsNewSchoolYear(),
        ]);
    }

    public function preview(Request $request, AcademicPeriod $period)
    {
        $this->guardPromotable($period);

        $target = $this->resolveTarget($period);
        $decisions = $this->validatedDecisions($request, $target);
        $classMap = $this->previewClassMap($period, $target);

        $rows = [];

        foreach ($this->sourceStudents($period) as $student) {
            $sourceClass = $student->classRoom;
            $action = $this->actionFor($decisions, $student->id);

            $rows[] = [
                'student' => $student,
                'source_class' => $sourceClass,
                'action' => $action,
                'notes' => $decisions[$student->id]['notes'] ?? null,
                'target_class' => $this->previewTargetClass($action, $decisions[$student->id] ?? [], $classMap, $sourceClass, $target),
            ];
        }

        return view('promotion.preview', [
            'period' => $period,
            'target' => $target,
            'rows' => $rows,
            'counts' => [
                SemesterPromotionService::ACTION_PROMOTE => collect($rows)->where('action', SemesterPromotionService::ACTION_PROMOTE)->count(),
                SemesterPromotionService::ACTION_RETAIN => collect($rows)->where('action', SemesterPromotionService::ACTION_RETAIN)->count(),
                SemesterPromotionService::ACTION_TRANSFER => collect($rows)->where('action', SemesterPromotionService::ACTION_TRANSFER)->count(),
                SemesterPromotionService::ACTION_EXIT => collect($rows)->where('action', SemesterPromotionService::ACTION_EXIT)->count(),
            ],
        ]);
    }

    public function store(Request $request, AcademicPeriod $period)
    {
        $this->guardPromotable($period);

        $target = $this->resolveTarget($period);
        $decisions = $this->validatedDecisions($request, $target);

        try {
            $summary = $this->promotionService->promote($period, $target, $decisions);
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $message = sprintf(
            'Promosi ke %s (%s) selesai. Naik: %d, Tidak naik: %d, Pindah jurusan: %d, Keluar: %d, Belum ada kelas tujuan: %d.',
            $target->semester,
            $target->academicYear->year_label,
            $summary['promoted'],
            $summary['retained'],
            $summary['transferred'],
            $summary['exited'],
            $summary['unassigned'],
        );

        if ($summary['unassigned'] > 0) {
            $message .= ' Siswa tanpa kelas tujuan perlu dipindah manual.';
        }

        $this->advanceCurrentPeriod($period, $target);

        return redirect()
            ->route('academic-years.promotion.index', $target)
            ->with('success', $message);
    }

    /**
     * The period the roster is being moved out of has to be the live one, so a
     * promotion can never be run against a period the school has already left.
     *
     * A missing next period is not an error: `resolveTarget()` creates the year
     * that follows, so the guard only rejects periods that are not the live one.
     */
    private function guardPromotable(AcademicPeriod $period): void
    {
        abort_unless(
            $period->is_current,
            403,
            'Hanya semester yang sedang aktif yang dapat dipromosikan.'
        );
    }

    /**
     * The next semester in the chain, created on demand.
     *
     * Ganjil is followed by the Genap of the same year. Genap is followed by the
     * Ganjil of the following year, and because that year does not exist yet the
     * whole year is created with both of its semester windows.
     */
    private function resolveTarget(AcademicPeriod $source): AcademicPeriod
    {
        if ($next = $source->nextInChain()) {
            return $next;
        }

        $year = $source->academicYear;

        if ($source->semesterCode === 1) {
            return $this->periodFor($year, 2);
        }

        $nextStartYear = ((int) explode('/', $year->year_label)[0]) + 1;
        $nextLabel = $nextStartYear.'/'.($nextStartYear + 1);

        $nextYear = AcademicYear::firstOrCreate(
            ['year_label' => $nextLabel],
            [
                ...AcademicYearFactory::windowFor($nextStartYear),
                'is_active' => false,
            ],
        );

        // A year always carries both of its semesters, so the pair is
        // materialised even though only the Ganjil is the promotion target.
        $ganjil = $this->periodFor($nextYear, 1);
        $this->periodFor($nextYear, 2);

        return $ganjil;
    }

    /**
     * One of the two semesters of a year, derived from the year's own windows.
     */
    private function periodFor(AcademicYear $year, int $semester): AcademicPeriod
    {
        [$startDate, $endDate] = $semester === 1
            ? [$year->ganjil_start, $year->ganjil_end]
            : [$year->genap_start, $year->genap_end];

        return AcademicPeriod::firstOrCreate(
            [
                'academic_year_id' => $year->id,
                'semester' => $semester,
            ],
            [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_current' => false,
            ],
        );
    }

    /**
     * Hand the live flag to the period that was just promoted into, so the
     * school's next promotion starts from there.
     *
     * The year flag is moved alongside it. A Ganjil promoted into its own Genap
     * leaves the year active, while a Genap promoted into a new year hands
     * activeness to that year and retires the one just left behind.
     */
    private function advanceCurrentPeriod(AcademicPeriod $source, AcademicPeriod $target): void
    {
        if (! $source->is_current) {
            return;
        }

        $target->markAsCurrent();

        AcademicYear::whereKey($source->academic_year_id)->update(['is_active' => false]);
        AcademicYear::whereKey($target->academic_year_id)->update(['is_active' => true]);
    }

    /**
     * @return array<string, array{action?: string, target_class_id?: ?string, notes?: ?string}>
     */
    private function validatedDecisions(Request $request, AcademicPeriod $target): array
    {
        $actions = [
            SemesterPromotionService::ACTION_PROMOTE,
            SemesterPromotionService::ACTION_RETAIN,
            SemesterPromotionService::ACTION_TRANSFER,
            SemesterPromotionService::ACTION_EXIT,
        ];

        $validated = $request->validate([
            'decisions' => ['required', 'array'],
            'decisions.*.action' => ['required', Rule::in($actions)],
            // Scoped to the target period, so a class from another semester can
            // never be picked as a transfer destination.
            'decisions.*.target_class_id' => [
                'nullable',
                'uuid',
                Rule::exists('classes', 'id')->where('academic_period_id', $target->id),
            ],
            'decisions.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        return $validated['decisions'];
    }

    /**
     * @return Collection<int, Student>
     */
    private function sourceStudents(AcademicPeriod $period)
    {
        $classIds = ClassRoom::where('academic_period_id', $period->id)->pluck('id');

        return Student::whereIn('class_id', $classIds)
            ->with('classRoom')
            ->orderBy('full_name')
            ->get();
    }

    /**
     * @param  array<string, array{next_grade: ?ClassRoom, same_grade: ?ClassRoom}>  $classMap
     */
    private function previewTargetClass(
        string $action,
        array $decision,
        array $classMap,
        ?ClassRoom $sourceClass,
        AcademicPeriod $target,
    ): ?ClassRoom {
        if (! $sourceClass) {
            return null;
        }

        if ($action === SemesterPromotionService::ACTION_TRANSFER) {
            return isset($decision['target_class_id'])
                ? ClassRoom::where('academic_period_id', $target->id)->find($decision['target_class_id'])
                : null;
        }

        if ($action === SemesterPromotionService::ACTION_EXIT) {
            return null;
        }

        $key = $action === SemesterPromotionService::ACTION_RETAIN ? 'same_grade' : 'next_grade';

        return $classMap[$sourceClass->id][$key] ?? null;
    }

    /**
     * @return array<string, array{next_grade: ?ClassRoom, same_grade: ?ClassRoom}>
     */
    private function previewClassMap(AcademicPeriod $source, AcademicPeriod $target): array
    {
        $byGradeAndMajor = [];

        foreach (ClassRoom::where('academic_period_id', $target->id)->get() as $targetClass) {
            $byGradeAndMajor[$targetClass->grade.'|'.($targetClass->major ?? '')][] = $targetClass;
        }

        $gradeStep = $target->startsNewSchoolYear() ? 1 : 0;

        $map = [];

        foreach (ClassRoom::where('academic_period_id', $source->id)->get() as $sourceClass) {
            $map[$sourceClass->id] = [
                'next_grade' => $byGradeAndMajor[($sourceClass->grade + $gradeStep).'|'.($sourceClass->major ?? '')][0] ?? null,
                'same_grade' => $byGradeAndMajor[$sourceClass->grade.'|'.($sourceClass->major ?? '')][0] ?? null,
            ];
        }

        return $map;
    }

    /**
     * @param  array<string, array{action?: string, target_class_id?: ?string, notes?: ?string}>  $decisions
     */
    private function actionFor(array $decisions, string $studentId): string
    {
        return $decisions[$studentId]['action'] ?? SemesterPromotionService::ACTION_PROMOTE;
    }
}
