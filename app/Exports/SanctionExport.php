<?php

namespace App\Exports;

use App\Models\Sanction;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SanctionExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $classId = null,
        public ?string $studentId = null,
    ) {}

    public function collection(): Collection
    {
        $query = Sanction::with(['student.classRoom', 'violation.category', 'handler'])
            ->whereHas('student', function ($q) {
                $q->when($this->classId, fn ($sq) => $sq->where('class_id', $this->classId));
            });

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('sanction_date', [$this->startDate, $this->endDate]);
        }

        if ($this->studentId) {
            $query->where('student_id', $this->studentId);
        }

        return $query->orderBy('sanction_date', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama Siswa', 'Kelas', 'Tipe Sanksi', 'Pelanggaran', 'Poin Pelanggaran', 'Penangan', 'Status'];
    }

    public function map($sanction): array
    {
        return [
            $sanction->sanction_date?->format('d/m/Y'),
            $sanction->student->full_name ?? '-',
            $sanction->student->classRoom->name ?? '-',
            match ($sanction->sanction_type) {
                'teguran_lisan' => 'Teguran Lisan',
                'teguran_tertulis' => 'Teguran Tertulis',
                'panggilan_ortu' => 'Panggilan Orang Tua',
                'skorsing' => 'Skorsing',
                'dikeluarkan' => 'Dikeluarkan',
                default => $sanction->sanction_type,
            },
            $sanction->violation?->category->name ?? '-',
            $sanction->violation?->point_deducted ?? '-',
            $sanction->handler->name ?? '-',
            match ($sanction->status) {
                'diproses' => 'Diproses',
                'selesai' => 'Selesai',
                default => $sanction->status,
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
