<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TeacherImportTemplate implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function array(): array
    {
        return [
            ['Budi Santoso', 'budi.santoso@sekolah.sch.id', 'password123', '198501012010011001', 'Matematika', 24],
            ['Siti Rahayu', 'siti.rahayu@sekolah.sch.id', 'password123', '197803152005012002', 'Bahasa Indonesia', 20],
        ];
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'Alamat Email',
            'Password',
            'Employee Number',
            'Specialization',
            'Max Hours Per Week',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF7C3AED']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF6D28D9']]],
            ],
            2 => [
                'font' => ['italic' => true, 'color' => ['argb' => 'FF6B7280']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF9FAFB']],
            ],
            3 => [
                'font' => ['italic' => true, 'color' => ['argb' => 'FF6B7280']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF3F4F6']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 35,
            'C' => 20,
            'D' => 25,
            'E' => 25,
            'F' => 22,
        ];
    }
}
