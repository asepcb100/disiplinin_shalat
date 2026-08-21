<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Jadwal Kelas {{ $classRoom->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #999;
            text-align: center;
            vertical-align: middle;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            padding: 8px;
            text-transform: uppercase;
            font-size: 11px;
        }
        td {
            height: 50px;
            padding: 2px;
        }
        .time-col {
            width: 90px;
            font-weight: bold;
            background-color: #fafafa;
        }
        .break-row {
            background-color: #fff3e0;
            font-weight: bold;
            letter-spacing: 2px;
            color: #d84315;
            padding: 10px 0;
        }
        .subject {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .teacher {
            font-size: 10px;
            color: #555;
        }
        .cell-content {
            padding: 5px;
            height: 100%;
            box-sizing: border-box;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Jadwal Pelajaran Kelas {{ $classRoom->name }}</h1>
        <p>Tahun Ajaran {{ $activeYear->year_label }} Semester {{ ucfirst($activeYear->semester) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="time-col">Waktu</th>
                @foreach($days as $dayLabel)
                    <th>{{ $dayLabel }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($timeSlots as $slot)
                <tr>
                    <td class="time-col">
                        {{ $slot->start_time ? substr($slot->start_time, 0, 5) : '' }} - {{ $slot->end_time ? substr($slot->end_time, 0, 5) : '' }}
                    </td>
                    @if($slot->is_break)
                        <td colspan="{{ count($days) }}" class="break-row">ISTIRAHAT</td>
                    @else
                        @foreach($days as $dayKey => $dayLabel)
                            @php
                                $entry = $grid[$dayKey][$slot->id][$schedule->id] ?? null;
                            @endphp
                            <td>
                                @if($entry)
                                    @php
                                        $hex = ltrim($entry->subject->color_hex ?? '#cbd5e1', '#');
                                        $r = hexdec(strlen($hex) == 3 ? str_repeat(substr($hex, 0, 1), 2) : substr($hex, 0, 2));
                                        $g = hexdec(strlen($hex) == 3 ? str_repeat(substr($hex, 1, 1), 2) : substr($hex, 2, 2));
                                        $b = hexdec(strlen($hex) == 3 ? str_repeat(substr($hex, 2, 1), 2) : substr($hex, 4, 2));
                                        $bgRgba = "rgba($r, $g, $b, 0.15)";
                                    @endphp
                                    <div class="cell-content" style="background-color: {{ $bgRgba }}; border-left: 3px solid #{{ $hex }};">
                                        <div class="subject">{{ $entry->subject->name ?? '' }}</div>
                                        <div class="teacher">{{ $entry->teacher->user->name ?? '' }}</div>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
