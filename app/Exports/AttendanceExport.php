<?php

namespace App\Exports;

use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $classId = null,
    ) {}

    public function collection(): Collection
    {
        $query = Attendance::with(['student.classRoom', 'timeSlot'])
            ->where('academic_year_id', $this->getActiveYearId());

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        if ($this->classId) {
            $query->where('class_id', $this->classId);
        }

        return $query->orderBy('date')->orderBy('student_id')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'NISN', 'Nama Siswa', 'Kelas', 'Status', 'Waktu Masuk', 'Catatan'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->date?->format('d/m/Y'),
            $attendance->student->nisn ?? '-',
            $attendance->student->full_name ?? '-',
            $attendance->student->classRoom->name ?? '-',
            match ($attendance->status) {
                'hadir' => 'Hadir',
                'sakit' => 'Sakit',
                'izin' => 'Izin',
                'alpa' => 'Alpa',
                'terlambat' => 'Terlambat',
                default => $attendance->status,
            },
            $attendance->check_in_time ?? '-',
            $attendance->notes ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }

    private function getActiveYearId(): ?string
    {
        return \App\Models\AcademicYear::where('is_active', true)->value('id');
    }
}
