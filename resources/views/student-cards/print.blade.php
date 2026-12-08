<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Kartu Pelajar</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
            size: 243.78pt 153.07pt landscape; /* 8.6cm x 5.4cm */
        }
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #000;
        }
        .page-break {
            page-break-after: always;
        }
        .card-container {
            width: 243.78pt;
            height: 153.07pt;
            position: relative;
            background-color: #fff;
            overflow: hidden;
            box-sizing: border-box;
        }
        /* Front */
        .header {
            background-color: #2563eb;
            color: #ffffff;
            height: 35pt;
            padding: 4pt 8pt;
            box-sizing: border-box;
        }
        .header-logo {
            float: left;
            width: 25pt;
            height: 25pt;
            margin-right: 5pt;
        }
        .header-text {
            float: left;
            margin-top: 2pt;
        }
        .header-school {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            padding: 0;
            line-height: 1;
        }
        .header-title {
            font-size: 6pt;
            margin-top: 2pt;
            line-height: 1;
        }
        .content {
            padding: 8pt;
            height: 118pt;
            box-sizing: border-box;
        }
        .photo-box {
            float: left;
            width: 65pt;
            height: 85pt;
            border: 1px solid #ccc;
            background-color: #eee;
            text-align: center;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-placeholder {
            font-size: 8pt;
            color: #999;
            margin-top: 35pt;
        }
        .student-details {
            float: left;
            width: 145pt;
            margin-left: 10pt;
            margin-top: 5pt;
        }
        .detail-row {
            margin-bottom: 4pt;
            clear: both;
        }
        .detail-label {
            float: left;
            width: 40pt;
            font-size: 7pt;
            font-weight: bold;
        }
        .detail-colon {
            float: left;
            width: 5pt;
            font-size: 7pt;
        }
        .detail-value {
            float: left;
            width: 95pt;
            font-size: 7pt;
            font-weight: bold;
        }
        .validity {
            margin-top: 10pt;
            border-top: 1px solid #ccc;
            padding-top: 5pt;
        }
        .validity .detail-label, .validity .detail-colon, .validity .detail-value {
            color: #dc2626;
        }
        
        /* Back */
        .back-container {
            padding: 10pt;
            box-sizing: border-box;
            text-align: center;
        }
        .school-address {
            font-size: 7pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .school-contact {
            font-size: 6pt;
            margin-top: 2pt;
            margin-bottom: 8pt;
        }
        .back-content {
            clear: both;
        }
        .qr-box {
            float: left;
            width: 60pt;
            height: 60pt;
            margin-left: 10pt;
        }
        .rules-box {
            float: left;
            width: 130pt;
            margin-left: 15pt;
            text-align: left;
        }
        .rules-text {
            font-size: 5.5pt;
            text-align: justify;
            line-height: 1.2;
            margin-bottom: 10pt;
        }
        .signature-box {
            text-align: center;
        }
        .signature-title {
            font-size: 6pt;
            margin-bottom: 25pt;
        }
        .signature-name {
            font-size: 7pt;
            font-weight: bold;
            text-decoration: underline;
        }
        .card-number {
            position: absolute;
            bottom: 5pt;
            right: 10pt;
            font-size: 5pt;
            color: #999;
        }
    </style>
</head>
<body>
    @foreach($cards as $index => $card)
        <!-- Sisi Depan -->
        <div class="card-container">
            <div class="header">
                @if($schoolProfile && $schoolProfile->logo_path)
                    <?php 
                        $logoPath = public_path($schoolProfile->logo_path);
                        $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
                        $logoSrc = $logoData ? 'data:image/png;base64,'.$logoData : '';
                    ?>
                    @if($logoSrc)
                        <img src="{{ $logoSrc }}" class="header-logo">
                    @endif
                @endif
                <div class="header-text">
                    <div class="header-school">{{ $schoolProfile->name ?? 'NAMA SEKOLAH' }}</div>
                    <div class="header-title">KARTU PELAJAR</div>
                </div>
            </div>
            
            <div class="content">
                <div class="photo-box">
                    @if($card->student->photo_path)
                        <?php 
                            $photoPath = storage_path('app/public/' . $card->student->photo_path);
                            $photoData = file_exists($photoPath) ? base64_encode(file_get_contents($photoPath)) : '';
                            $photoSrc = $photoData ? 'data:image/jpeg;base64,'.$photoData : '';
                        ?>
                        @if($photoSrc)
                            <img src="{{ $photoSrc }}">
                        @else
                            <div class="photo-placeholder">FOTO<br>3x4</div>
                        @endif
                    @else
                        <div class="photo-placeholder">FOTO<br>3x4</div>
                    @endif
                </div>
                
                <div class="student-details">
                    <div class="detail-row">
                        <div class="detail-label">Nama</div>
                        <div class="detail-colon">:</div>
                        <div class="detail-value">{{ substr($card->student->full_name, 0, 22) }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">NIS/NISN</div>
                        <div class="detail-colon">:</div>
                        <div class="detail-value">{{ $card->student->nis }} / {{ $card->student->nisn ?? '-' }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Kelas</div>
                        <div class="detail-colon">:</div>
                        <div class="detail-value">{{ $card->student->classRoom->name }}</div>
                    </div>
                    <div class="detail-row validity">
                        <div class="detail-label">Berlaku s/d</div>
                        <div class="detail-colon">:</div>
                        <div class="detail-value">{{ $card->valid_until->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="page-break"></div>
        
        <!-- Sisi Belakang -->
        <div class="card-container back-container">
            <div class="school-address">ALAMAT SEKOLAH</div>
            <div class="school-contact">
                {{ $schoolProfile->address ?? '-' }}<br>
                Telp: {{ $schoolProfile->phone ?? '-' }} | Email: {{ $schoolProfile->email ?? '-' }}
            </div>
            
            <div class="back-content">
                <div class="qr-box">
                    <?php
                        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->margin(0)->generate($card->student->nis);
                        $qrSrc = 'data:image/svg+xml;base64,' . base64_encode($qrCode);
                    ?>
                    <img src="{{ $qrSrc }}" width="80" height="80">
                </div>
                
                <div class="rules-box">
                    <div class="rules-text">
                        Kartu ini adalah milik sekolah, wajib dikembalikan jika siswa pindah/lulus. Jika menemukan kartu ini, mohon kembalikan ke alamat di atas.
                    </div>
                    <div class="signature-box">
                        <div class="signature-title">Kepala Sekolah,</div>
                        <div class="signature-name">{{ $schoolProfile->principal_name ?? 'Nama Kepala Sekolah' }}</div>
                    </div>
                </div>
            </div>
            
            <div class="card-number">{{ $card->card_number }}</div>
        </div>
        
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
