<?php

namespace App\Exports;

use App\Models\Violation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ViolationExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $classId = null,
        public ?string $studentId = null,
    ) {}

    public function collection(): Collection
    {
        $query = Violation::with(['student.classRoom', 'category', 'reporter'])
            ->whereHas('student', function ($q) {
                $q->when($this->classId, fn ($sq) => $sq->where('class_id', $this->classId));
            });

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        if ($this->studentId) {
            $query->where('student_id', $this->studentId);
        }

        return $query->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'NISN', 'Nama Siswa', 'Kelas', 'Kategori', 'Severity', 'Poin', 'Pelapor', 'Status'];
    }

    public function map($violation): array
    {
        return [
            $violation->date?->format('d/m/Y'),
            $violation->student->nisn ?? '-',
            $violation->student->full_name ?? '-',
            $violation->student->classRoom->name ?? '-',
            $violation->category->name ?? '-',
            match ($violation->category->severity ?? null) {
                'ringan' => 'Ringan',
                'sedang' => 'Sedang',
                'berat' => 'Berat',
                default => '-',
            },
            $violation->point_deducted,
            $violation->reporter->name ?? '-',
            match ($violation->status) {
                'tercatat' => 'Tercatat',
                'diverifikasi' => 'Diverifikasi',
                'ditindaklanjuti' => 'Ditindaklanjuti',
                default => $violation->status,
            },
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }
}
