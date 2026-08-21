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

class StudentImportTemplate implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function array(): array
    {
        return [
            ['1001', '0012345678', 'Ahmad Fauzi', '2008-05-14', 'male', 'X IPA 1', 'RFID001', 'pagi', 'Budi Santoso', '081234567890'],
            ['1002', '0087654321', 'Dewi Lestari', '2008-09-22', 'female', 'X IPS 2', '', 'sore', 'Siti Aminah', '089876543210'],
            ['1003', '0098765432', 'Budi Santoso', '2008-11-05', 'male', 'X IPA 2', 'RFID002', 'full', 'Joko Widodo', '085678901234'],
        ];
    }

    public function headings(): array
    {
        return [
            'Nis',
            'Nisn',
            'Nama Lengkap',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Kelas',
            'Rfid Uid',
            'Jenis Absensi',
            'Nama Orang Tua',
            'No Wa Orang Tua',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF97316']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFEA580C']]],
            ],
            2 => [
                'font' => ['italic' => true, 'color' => ['argb' => 'FF6B7280']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF7ED']],
            ],
            3 => [
                'font' => ['italic' => true, 'color' => ['argb' => 'FF6B7280']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFEF3C7']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 18,
            'C' => 30,
            'D' => 20,
            'E' => 18,
            'F' => 20,
            'G' => 20,
            'H' => 20,
            'I' => 30,
            'J' => 20,
        ];
    }
}
