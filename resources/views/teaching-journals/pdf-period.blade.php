<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Rekap Jurnal Mengajar</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; color: #222; margin: 0; padding: 0; }
        .kop-table { width: 100%; border-collapse: collapse; margin-bottom: 2px; }
        .kop-logo-cell { width: 100px; text-align: left; vertical-align: middle; }
        .kop-logo { max-width: 80px; max-height: 80px; }
        .kop-center { text-align: center; vertical-align: middle; }
        .kop-school { font-size: 15px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop-address { font-size: 9px; margin-top: 1px; }
        .kop-contact { font-size: 9px; margin-top: 2px; }
        .kop-contact span { margin: 0 6px; }
        .kop-line { border-bottom: 3px solid #000; margin-top: 4px; }
        .kop-line-thin { border-bottom: 1px solid #000; margin-bottom: 14px; }

        .doc-title { text-align: center; margin-bottom: 12px; }
        .doc-title h2 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; }
        .doc-title .period { font-weight: bold; font-size: 11px; margin-top: 3px; }

        table.period { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.period th, table.period td { border: 1px solid #666; padding: 4px 5px; text-align: left; }
        table.period th { background: #f1f1f1; font-size: 9px; text-transform: uppercase; }
        table.period td { font-size: 9px; vertical-align: top; }
        table.period tr:nth-child(even) td { background: #fafafa; }
        .materi { max-height: 40px; overflow: hidden; }

        .summary { width: 100%; margin-top: 10px; }
        .summary td { padding: 2px 6px; font-size: 10px; }
        .summary .count { font-weight: bold; }

        .signature { width: 100%; margin-top: 40px; }
        .signature td { width: 50%; text-align: center; vertical-align: bottom; padding: 0 10px; }
        .signature .name { font-weight: bold; text-decoration: underline; margin-top: 70px; }
        .signature .nip { font-size: 10px; margin-top: 2px; }
    </style>
</head>
<body>
    @include('partials.pdf-kop', ['schoolProfile' => $schoolProfile])

    <div class="doc-title">
        <h2>Rekapitulasi Jurnal Mengajar</h2>
        @if($activeYear)
            <p>Tahun Ajaran {{ $activeYear->year_label }} - Semester {{ $activeYear->semester }}</p>
        @endif
        <div class="period">Periode: {{ $periodLabel }}</div>
    </div>

    @if($journals->isEmpty())
        <p style="text-align:center; margin-top:40px;">Tidak ada jurnal mengajar pada periode tersebut.</p>
    @else
    <table class="period">
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:11%">Tanggal</th>
                <th style="width:9%">Kelas</th>
                <th style="width:15%">Mapel</th>
                <th style="width:6%">Jam</th>
                <th style="width:31%">Materi</th>
                <th style="width:7%">Hadir</th>
                <th style="width:17%">Tugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($journals as $journal)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($journal->date)->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $journal->classRoom->name ?? '-' }}</td>
                    <td>{{ $journal->subject->name ?? '-' }}</td>
                    <td>{{ $journal->timeSlot ? ($journal->timeSlot->sequence ?? $journal->timeSlot->slot_number) : '-' }}</td>
                    <td>
                        <div style="font-weight:bold">{{ $journal->materi }}</div>
                        <div style="font-size:8px; color:#666; margin-top:2px">{{ $journal->teacher->user->name ?? '' }}</div>
                    </td>
                    <td style="text-align:center">{{ $journal->attendances->where('status','hadir')->count() }}</td>
                    <td>
                        @php $assignment = $journal->assignments->first(); @endphp
                        {{ $assignment ? $assignment->title : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Jumlah Pertemuan</td>
            <td class="count">: {{ $journals->count() }} jurnal</td>
            <td>Kehadiran Siswa</td>
            <td class="count">: {{ $totalHadir }} Hadir</td>
            <td class="count">{{ $totalIzin }} Izin</td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td></td>
            <td class="count">{{ $totalSakit }} Sakit</td>
            <td class="count">{{ $totalAlpa }} Alpa</td>
        </tr>
    </table>

    <table class="signature">
        <tr>
            <td>
                <div>Mengetahui,<br>Kepala Sekolah,</div>
                <div class="name">{{ $schoolProfile->principal_name ?? '........................' }}</div>
                <div class="nip">NIP. {{ $schoolProfile->principal_nip ?? '........................' }}</div>
            </td>
            <td>
                <div>
                    {{ ucfirst(\Carbon\Carbon::now()->translatedFormat('F Y')) }}<br>
                    Guru Mata Pelajaran / Wali Kelas,
                </div>
                @php
                    $signerNames = $journals->pluck('teacher.user.name')->filter()->unique()->values();
                    $signer = $signerNames->count() === 1 ? $signerNames->first() : null;
                @endphp
                <div class="name">{{ $signer ?? '........................' }}</div>
                <div class="nip">NIP. ........................</div>
            </td>
        </tr>
    </table>
    @endif
</body>
</html>