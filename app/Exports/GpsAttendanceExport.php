<?php

namespace App\Exports;

use App\Models\Attendance;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GpsAttendanceExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?string $classId = null,
        public ?string $status = null,
    ) {}

    public function collection(): Collection
    {
        $query = Attendance::with(['student.classRoom', 'location'])
            ->where('source', 'gps');

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        if ($this->classId) {
            $query->where('class_id', $this->classId);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('date', 'desc')->orderBy('check_in_time', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'NISN', 'Nama Siswa', 'Kelas', 'Waktu Masuk (Check In)', 'Waktu Pulang (Check Out)', 'Lokasi', 'Status', 'Catatan'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->date?->format('d/m/Y'),
            $attendance->student->nisn ?? '-',
            $attendance->student->full_name ?? '-',
            $attendance->student->classRoom->name ?? '-',
            $attendance->check_in_time ?? '-',
            $attendance->check_out_time ?? 'Belum Pulang',
            $attendance->location?->name ?? '-',
            match ($attendance->status) {
                'hadir', 'present' => 'Hadir Tepat Waktu',
                'terlambat', 'late' => 'Terlambat',
                default => ucfirst($attendance->status ?? '-'),
            },
            $attendance->notes ?? 'Presensi GPS',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }
}
