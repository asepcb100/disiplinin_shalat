<?php

namespace App\Exports;

use App\Models\ExtracurricularAttendance;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExtracurricularAttendanceExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $extracurricularId = null,
        public ?string $classId = null,
    ) {}

    public function collection(): Collection
    {
        $query = ExtracurricularAttendance::with(['session.extracurricular', 'student.classRoom', 'recorder'])
            ->whereHas('session', function ($q) {
                if ($this->startDate && $this->endDate) {
                    $q->whereBetween('date', [$this->startDate, $this->endDate]);
                }
                if ($this->extracurricularId) {
                    $q->where('extracurricular_id', $this->extracurricularId);
                }
            });

        if ($this->classId) {
            $query->whereHas('student', function ($q) {
                $q->where('class_id', $this->classId);
            });
        }

        return $query->get()->sortByDesc(function ($item) {
            return $item->session?->date;
        })->values();
    }

    public function headings(): array
    {
        return ['Tanggal Pertemuan', 'Ekstrakurikuler', 'Agenda Sesi', 'NISN', 'Nama Siswa', 'Kelas', 'Status Kehadiran', 'Dicatat Oleh', 'Catatan'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->session?->date ? Carbon::parse($attendance->session->date)->format('d/m/Y') : '-',
            $attendance->session?->extracurricular?->name ?? '-',
            $attendance->session?->agenda ?? '-',
            $attendance->student?->nisn ?? '-',
            $attendance->student?->full_name ?? '-',
            $attendance->student?->classRoom?->name ?? '-',
            match ($attendance->status) {
                'hadir' => 'Hadir',
                'sakit' => 'Sakit',
                'izin' => 'Izin',
                'alpa' => 'Alpa',
                default => ucfirst($attendance->status ?? '-'),
            },
            $attendance->recorder?->name ?? 'System',
            $attendance->notes ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }
}
