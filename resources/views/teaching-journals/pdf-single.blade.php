<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Jurnal Mengajar</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #222; margin: 0; padding: 0; }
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

        .doc-title { text-align: center; margin-bottom: 4px; }
        .doc-title h2 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; }
        .doc-title p { margin: 2px 0 0 0; font-size: 10px; font-weight: bold; }

        table.info { width: 100%; border-collapse: collapse; margin: 10px 0; }
        table.info td { padding: 4px 6px; border: 1px solid #666; vertical-align: top; }
        table.info .label { width: 32%; font-weight: bold; background: #f1f1f1; }

        h3.section { font-size: 11px; text-transform: uppercase; border-bottom: 2px solid #000; padding-bottom: 2px; margin: 14px 0 6px 0; }
        .content-text { text-align: justify; line-height: 1.5; }

        table.rekap { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.rekap th, table.rekap td { border: 1px solid #666; padding: 4px 6px; text-align: left; }
        table.rekap th { background: #f1f1f1; font-size: 10px; text-transform: uppercase; }
        table.rekap td { font-size: 10px; }
        .status { font-size: 9px; font-weight: bold; padding: 1px 6px; }
        .st-hadir { background: #d1fae5; color: #065f46; }
        .st-izin { background: #dbeafe; color: #1e40af; }
        .st-sakit { background: #fef3c7; color: #92400e; }
        .st-alpa { background: #fee2e2; color: #991b1b; }

        .signature { width: 100%; margin-top: 30px; }
        .signature td { width: 50%; text-align: center; vertical-align: bottom; padding: 0 10px; }
        .signature .name { font-weight: bold; text-decoration: underline; margin-top: 60px; }
        .signature .nip { font-size: 10px; margin-top: 2px; }
    </style>
</head>
<body>
    @include('partials.pdf-kop', ['schoolProfile' => $schoolProfile])

    <div class="doc-title">
        <h2>Jurnal Mengajar</h2>
        <p>Tahun Ajaran {{ $activeYear->year_label ?? '-' }} - Semester {{ $activeYear->semester ?? '-' }}</p>
    </div>

    <table class="info">
        <tr>
            <td class="label">Mata Pelajaran</td>
            <td>{{ $teachingJournal->subject->name ?? '-' }}</td>
            <td class="label">Hari / Tanggal</td>
            <td>{{ \Carbon\Carbon::parse($teachingJournal->date)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Kelas</td>
            <td>{{ $teachingJournal->classRoom->name ?? '-' }}</td>
            <td class="label">Jam Ke</td>
            <td>{{ $teachingJournal->timeSlot ? 'Jam ke-' . ($teachingJournal->timeSlot->sequence ?? $teachingJournal->timeSlot->slot_number) . ' (' . substr($teachingJournal->timeSlot->start_time, 0, 5) . ' - ' . substr($teachingJournal->timeSlot->end_time, 0, 5) . ')' : '-' }}</td>
        </tr>
        <tr>
            <td class="label">Guru Mata Pelajaran</td>
            <td>{{ $teachingJournal->teacher->user->name ?? '-' }}</td>
            <td class="label">Jumlah Siswa</td>
            <td>{{ $teachingJournal->attendances->count() }} Siswa</td>
        </tr>
        @if($teachingJournal->standar_kompetensi)
        <tr>
            <td class="label">Standar Kompetensi</td>
            <td colspan="3">{{ $teachingJournal->standar_kompetensi }}</td>
        </tr>
        @endif
        @if($teachingJournal->kompetensi_dasar)
        <tr>
            <td class="label">Kompetensi Dasar</td>
            <td colspan="3">{{ $teachingJournal->kompetensi_dasar }}</td>
        </tr>
        @endif
    </table>

    <h3 class="section">Materi Pembelajaran</h3>
    <p class="content-text">{{ $teachingJournal->materi }}</p>

    @if($teachingJournal->catatan)
        <h3 class="section">Catatan</h3>
        <p class="content-text">{{ $teachingJournal->catatan }}</p>
    @endif

    @php $assignment = $teachingJournal->assignments->first(); @endphp
    @if($assignment)
        <h3 class="section">Penugasan</h3>
        <table class="info">
            <tr>
                <td class="label">Judul Tugas</td>
                <td>{{ $assignment->title }}</td>
                <td class="label">Jenis</td>
                <td>{{ ucfirst($assignment->type) }}</td>
            </tr>
            @if($assignment->description)
            <tr>
                <td class="label">Deskripsi</td>
                <td colspan="3">{{ $assignment->description }}</td>
            </tr>
            @endif
            @if($assignment->due_date)
            <tr>
                <td class="label">Batas Pengumpulan</td>
                <td colspan="3">{{ \Carbon\Carbon::parse($assignment->due_date)->translatedFormat('l, d F Y') }}</td>
            </tr>
            @endif
        </table>
    @endif

    <h3 class="section">Rekapitulasi Kehadiran Siswa</h3>
    <table class="rekap">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:18%">NIS</th>
                <th style="width:52%">Nama Siswa</th>
                <th style="width:25%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachingJournal->attendances->sortBy('student.full_name') as $attendance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $attendance->student->nis ?? '-' }}</td>
                    <td>{{ $attendance->student->full_name ?? '-' }}</td>
                    <td>
                        <span class="status st-{{ $attendance->status }}">{{ strtoupper($attendance->status) }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center">Tidak ada data absensi</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td>
                <div>Mengetahui,<br>Kepala Sekolah,</div>
                <div class="name">{{ $schoolProfile->principal_name ?? '........................' }}</div>
                <div class="nip">NIP. {{ $schoolProfile->principal_nip ?? '........................' }}</div>
            </td>
            <td>
                <div>{{ $teachingJournal->classRoom->name ?? '' }}, {{ \Carbon\Carbon::parse($teachingJournal->date)->translatedFormat('d F Y') }}<br>Guru Mata Pelajaran,</div>
                <div class="name">{{ $teachingJournal->teacher->user->name ?? '........................' }}</div>
                <div class="nip">NIP. {{ $teachingJournal->teacher->employee_number ?? '........................' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>