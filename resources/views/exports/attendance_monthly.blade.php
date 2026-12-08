<table>
    <thead>
        <tr>
            <th colspan="{{ 5 + ($daysInMonth * 2) + 5 }}" style="font-size: 14pt; font-weight: bold; text-align: left;">
                Presensi : Bulan {{ $monthName }} {{ $year }}
            </th>
        </tr>
        <tr>
            <th colspan="{{ 5 + ($daysInMonth * 2) + 5 }}" style="font-size: 11pt; font-weight: bold; text-align: left;">
                Kelas: {{ $classRoom?->name ?? 'Semua Kelas' }} @if($activeYear) &middot; {{ $activeYear->year_label }} (Semester {{ $activeYear->semester }}) @endif
            </th>
        </tr>
        <tr></tr>
        <tr>
            <th rowspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">No</th>
            <th rowspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">NISN</th>
            <th rowspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">NIS</th>
            <th rowspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">Nama Siswa</th>
            <th rowspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">Kelas</th>
            <th colspan="{{ $daysInMonth * 2 }}" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">
                Bulan {{ $monthName }} {{ $year }}
            </th>
            <th colspan="5" rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #f3f4f6; border: 1px solid #000000;">
                Rekap
            </th>
        </tr>
        <tr>
            @for($d = 1; $d <= $daysInMonth; $d++)
                @php
                    $isSunday = \Carbon\Carbon::createFromDate($year, $month, $d)->isSunday();
                @endphp
                <th colspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: {{ $isSunday ? '#fee2e2' : '#f3f4f6' }}; border: 1px solid #000000;">
                    {{ $d }}
                </th>
            @endfor
        </tr>
        <tr>
            @for($d = 1; $d <= $daysInMonth; $d++)
                @php
                    $isSunday = \Carbon\Carbon::createFromDate($year, $month, $d)->isSunday();
                @endphp
                <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: {{ $isSunday ? '#fee2e2' : '#f3f4f6' }}; border: 1px solid #000000;">Masuk</th>
                <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: {{ $isSunday ? '#fee2e2' : '#f3f4f6' }}; border: 1px solid #000000;">Pulang</th>
            @endfor
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #d1fae5; border: 1px solid #000000;">H</th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #e0f2fe; border: 1px solid #000000;">S</th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #fef3c7; border: 1px solid #000000;">I</th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #fee2e2; border: 1px solid #000000;">A</th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #ffedd5; border: 1px solid #000000;">T</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $index => $student)
            <tr>
                <td style="text-align: center; border: 1px solid #000000;">{{ $index + 1 }}</td>
                <td style="text-align: center; border: 1px solid #000000;">{{ $student->nisn ? '="' . $student->nisn . '"' : '-' }}</td>
                <td style="text-align: center; border: 1px solid #000000;">{{ $student->nis ? '="' . $student->nis . '"' : '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $student->full_name }}</td>
                <td style="text-align: center; border: 1px solid #000000;">{{ $student->classRoom?->name ?? '-' }}</td>
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $day = $matrix[$student->id][$d] ?? null;
                        $code = $day['code'] ?? '';
                        $in = $day['in'] ?? '';
                        $out = $day['out'] ?? '';
                        $isSunday = \Carbon\Carbon::createFromDate($year, $month, $d)->isSunday();
                        $bg = match($code) {
                            'H' => '#d1fae5',
                            'S' => '#e0f2fe',
                            'I' => '#fef3c7',
                            'A' => '#fee2e2',
                            'T' => '#ffedd5',
                            default => $isSunday ? '#fff1f2' : '#ffffff',
                        };
                    @endphp
                    <td style="text-align: center; border: 1px solid #000000; background-color: {{ $bg }}; font-weight: {{ $code ? 'bold' : 'normal' }};">{{ $in }}</td>
                    <td style="text-align: center; border: 1px solid #000000; background-color: {{ $bg }}; font-weight: {{ $code ? 'bold' : 'normal' }};">{{ $out }}</td>
                @endfor
                <td style="text-align: center; font-weight: bold; border: 1px solid #000000; background-color: #d1fae5;">{{ $studentRecap[$student->id]['H'] ?? 0 }}</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid #000000; background-color: #e0f2fe;">{{ $studentRecap[$student->id]['S'] ?? 0 }}</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid #000000; background-color: #fef3c7;">{{ $studentRecap[$student->id]['I'] ?? 0 }}</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid #000000; background-color: #fee2e2;">{{ $studentRecap[$student->id]['A'] ?? 0 }}</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid #000000; background-color: #ffedd5;">{{ $studentRecap[$student->id]['T'] ?? 0 }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ 5 + ($daysInMonth * 2) + 5 }}" style="text-align: center; border: 1px solid #000000; padding: 10px;">
                    Tidak ada data siswa untuk filter yang dipilih.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
