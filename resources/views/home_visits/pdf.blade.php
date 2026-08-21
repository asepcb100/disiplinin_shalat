<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Kunjungan Rumah - {{ $homeVisit->student->name }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 2cm;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 {
            margin: 0;
            font-size: 16pt;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 11pt;
        }
        .title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .table-info td {
            padding: 4px 0;
            vertical-align: top;
        }
        .table-info td:first-child {
            width: 35%;
        }
        .table-info td:nth-child(2) {
            width: 5%;
            text-align: center;
        }
        .content-section {
            margin-bottom: 15px;
        }
        .content-section h4 {
            margin-bottom: 5px;
            font-size: 12pt;
        }
        .content-section p {
            margin-top: 0;
            text-align: justify;
        }
        .signatures {
            margin-top: 50px;
            width: 100%;
        }
        .signatures td {
            text-align: center;
            width: 33%;
        }
        .sign-space {
            height: 80px;
        }
        @media print {
            body { padding: 0; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>Bimbingan dan Konseling</h1>
        <p>Laporan Hasil Kunjungan Rumah (Home Visit)</p>
    </div>

    <div class="title">BERITA ACARA KUNJUNGAN RUMAH</div>

    <p>Pada hari ini, tanggal <strong>{{ $homeVisit->visit_date ? $homeVisit->visit_date->translatedFormat('d F Y') : '-' }}</strong>, telah dilaksanakan Kunjungan Rumah kepada siswa berikut:</p>

    <table class="table-info">
        <tr>
            <td>Nama Siswa</td>
            <td>:</td>
            <td><strong>{{ $homeVisit->student->name }}</strong></td>
        </tr>
        <tr>
            <td>NIS</td>
            <td>:</td>
            <td>{{ $homeVisit->student->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>{{ $homeVisit->student->classRoom->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat Kunjungan</td>
            <td>:</td>
            <td>{{ $homeVisit->address_visited ?? '-' }}</td>
        </tr>
        <tr>
            <td>Keluarga yang Ditemui</td>
            <td>:</td>
            <td>{{ $homeVisit->family_met ?? '-' }}</td>
        </tr>
    </table>

    <div class="content-section">
        <h4>A. Hasil Observasi / Temuan Lapangan</h4>
        <p>{{ $homeVisit->findings ?? '-' }}</p>
    </div>

    <div class="content-section">
        <h4>B. Tanggapan & Komitmen Orang Tua</h4>
        <p>{{ $homeVisit->parent_response ?? '-' }}</p>
    </div>

    <div class="content-section">
        <h4>C. Rencana Tindak Lanjut</h4>
        <p>{{ $homeVisit->follow_up_plan ?? '-' }}</p>
    </div>

    <table class="signatures">
        <tr>
            <td>Mengetahui,<br>Orang Tua / Wali</td>
            <td></td>
            <td>Pelaksana Kunjungan,<br>Guru BK / Waka Kesiswaan</td>
        </tr>
        <tr>
            <td class="sign-space"></td>
            <td class="sign-space"></td>
            <td class="sign-space"></td>
        </tr>
        <tr>
            <td>( {{ $homeVisit->family_met ?? '........................' }} )</td>
            <td></td>
            <td>( {{ $homeVisit->conductor->name ?? '........................' }} )</td>
        </tr>
    </table>

</body>
</html>
