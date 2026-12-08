<table>
    <tr>
        <th colspan="7">LAPORAN LIVE PREVIEW KEHADIRAN HARI INI</th>
    </tr>
    <tr>
        <th colspan="7">Tanggal {{ $dateLabel }} | Dicetak: {{ $generatedAt }}</th>
    </tr>
    <tr></tr>
    <tr>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">No</th>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">Kelas</th>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">Total Siswa</th>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">Hadir</th>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">Terlambat</th>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">Belum Absen</th>
        <th style="font-weight:bold; border:1px solid #000000; background-color:#e2e8f0; text-align:center;">Persentase</th>
    </tr>
    @forelse(($data['classMatrix'] ?? []) as $index => $row)
        <tr>
            <td style="border:1px solid #000000; text-align:center;">{{ $index + 1 }}</td>
            <td style="border:1px solid #000000;">{{ $row['class_name'] ?? '-' }}</td>
            <td style="border:1px solid #000000; text-align:center;">{{ $row['total'] ?? 0 }}</td>
            <td style="border:1px solid #000000; text-align:center;">{{ $row['hadir'] ?? 0 }}</td>
            <td style="border:1px solid #000000; text-align:center;">{{ $row['terlambat'] ?? 0 }}</td>
            <td style="border:1px solid #000000; text-align:center;">{{ $row['belum'] ?? 0 }}</td>
            <td style="border:1px solid #000000; text-align:center;">{{ ($row['persentase'] ?? 0) }}%</td>
        </tr>
    @empty
        <tr>
            <td colspan="7" style="border:1px solid #000000; text-align:center;">Belum ada data kelas.</td>
        </tr>
    @endforelse
    <tr></tr>
    <tr>
        <td colspan="2" style="font-weight:bold; border:1px solid #000000; background-color:#f8fafc;">TOTAL</td>
        <td style="font-weight:bold; border:1px solid #000000; text-align:center; background-color:#f8fafc;">{{ $data['stats']['total'] ?? 0 }}</td>
        <td style="font-weight:bold; border:1px solid #000000; text-align:center; background-color:#f8fafc;">{{ $data['stats']['hadir'] ?? 0 }}</td>
        <td style="font-weight:bold; border:1px solid #000000; text-align:center; background-color:#f8fafc;">{{ $data['stats']['terlambat'] ?? 0 }}</td>
        <td style="font-weight:bold; border:1px solid #000000; text-align:center; background-color:#f8fafc;">{{ $data['stats']['belum'] ?? 0 }}</td>
        <td style="font-weight:bold; border:1px solid #000000; text-align:center; background-color:#f8fafc;">
            @php
                $total = (int) ($data['stats']['total'] ?? 0);
                $hadir = (int) ($data['stats']['hadir'] ?? 0);
            @endphp
            {{ $total > 0 ? round(($hadir / $total) * 100) : 0 }}%
        </td>
    </tr>
</table>
