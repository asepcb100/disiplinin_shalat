<?php

namespace App\Exports;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceMonthlyExport implements FromView, ShouldAutoSize, WithStyles
{
    public function __construct(
        public int $month,
        public int $year,
        public ?string $classId = null,
    ) {}

    public function view(): View
    {
        $carbonMonth = Carbon::createFromDate($this->year, $this->month, 1);
        $daysInMonth = $carbonMonth->daysInMonth;
        $monthName = $carbonMonth->locale('id')->isoFormat('MMMM');

        $activePeriod = AcademicPeriod::current();
        $classRoom = $this->classId ? ClassRoom::find($this->classId) : null;

        $students = Student::with(['classRoom'])
            ->when($activePeriod, fn ($q) => $q->whereHas('classRoom', fn ($cq) => $cq->where('academic_period_id', $activePeriod->id)))
            ->when($this->classId, fn ($q) => $q->where('class_id', $this->classId))
            ->orderBy('class_id')
            ->orderBy('nis')
            ->orderBy('full_name')
            ->get();

        $studentIds = $students->pluck('id');

        $startDate = $carbonMonth->copy()->startOfMonth()->format('Y-m-d');
        $endDate = $carbonMonth->copy()->endOfMonth()->format('Y-m-d');

        $attendances = Attendance::whereIn('student_id', $studentIds)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->whereNull('time_slot_id')
            ->get(['id', 'student_id', 'date', 'status', 'check_in_time', 'check_out_time']);

        $matrix = [];
        $studentRecap = [];

        foreach ($students as $student) {
            $studentRecap[$student->id] = [
                'H' => 0,
                'S' => 0,
                'I' => 0,
                'A' => 0,
                'T' => 0,
            ];
        }

        foreach ($attendances as $att) {
            $day = (int) $att->date->format('j');
            $code = match (strtolower($att->status)) {
                'hadir', 'present' => 'H',
                'sakit' => 'S',
                'izin' => 'I',
                'alpa' => 'A',
                'terlambat', 'late' => 'T',
                default => null,
            };

            if (! $code || ! isset($studentRecap[$att->student_id])) {
                continue;
            }

            $studentRecap[$att->student_id][$code]++;
            $matrix[$att->student_id][$day] = [
                'in' => $att->check_in_time?->format('H:i') ?? $code,
                'out' => $att->check_out_time?->format('H:i') ?? ($code === 'H' ? 'H' : ''),
                'code' => $code,
            ];
        }

        return view('exports.attendance_monthly', [
            'month' => $this->month,
            'year' => $this->year,
            'monthName' => $monthName,
            'daysInMonth' => $daysInMonth,
            'students' => $students,
            'classRoom' => $classRoom,
            'matrix' => $matrix,
            'studentRecap' => $studentRecap,
            'activePeriod' => $activePeriod,
            // The view still reads $activeYear for the year label; the owning
            // agent updates the blade once it switches to the period.
            'activeYear' => $activePeriod?->academicYear,
        ]);
    }

    public function styles(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestRow();
        $highestCol = $sheet->getHighestColumn();

        if ($highestRow >= 4) {
            $sheet->getStyle("A4:{$highestCol}{$highestRow}")
                ->getAlignment()
                ->setVertical(Alignment::VERTICAL_CENTER);

            $sheet->getStyle("A4:{$highestCol}{$highestRow}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);
        }

        return [];
    }
}
