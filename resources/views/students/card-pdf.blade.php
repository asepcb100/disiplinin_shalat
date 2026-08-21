<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pelajar - {{ $student->nis }}</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            margin: 0px;
            padding: 0px;
            font-family: Arial, sans-serif;
            font-size: 10px;
        }
        
        /* 
           ID Card standard (CR80) is 86mm x 54mm (landscape). 
           We'll use 100% width and height as it's defined in setPaper().
        */
        .card-container {
            width: 100%;
            height: 100%;
            position: relative;
            background-color: #ffffff;
            box-sizing: border-box;
            border: 1px solid #ddd;
            overflow: hidden;
        }

        .page-break {
            page-break-before: always;
        }

        /* Variables for Templates */
        /* Template 1: Amber/Blue */
        .t1-bg { background-color: #1e3a5f; color: #ffffff; }
        .t1-accent { background-color: #f59e0b; }
        .t1-text-accent { color: #f59e0b; }
        .t1-border-accent { border-color: #f59e0b; }

        /* Template 2: Emerald/Navy */
        .t2-bg { background-color: #0f2d52; color: #ffffff; }
        .t2-accent { background-color: #10b981; }
        .t2-text-accent { color: #10b981; }
        .t2-border-accent { border-color: #10b981; }

        /* Template 3: Violet/Indigo */
        .t3-bg { background-color: #1e1b4b; color: #ffffff; }
        .t3-accent { background-color: #8b5cf6; }
        .t3-text-accent { color: #8b5cf6; }
        .t3-border-accent { border-color: #8b5cf6; }

        /* Common Elements */
        .header-bar {
            height: 4px;
            width: 100%;
        }
        
        .footer-bar {
            height: 3px;
            width: 100%;
            position: absolute;
            bottom: 0;
            left: 0;
        }

        .school-info {
            padding: 10px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin: 0 10px;
        }
        
        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        
        table.info-table td {
            vertical-align: top;
            padding: 2px;
            font-size: 8px;
            color: #ffffff;
        }
        
        .label-cell {
            width: 45px;
            color: rgba(255,255,255,0.7);
        }

        .colon-cell {
            width: 5px;
        }

        .student-name {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        /* Back side specific */
        .back-container {
            width: 100%;
            height: 100%;
            position: relative;
            background-color: #ffffff;
            box-sizing: border-box;
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
        }

        .back-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 5px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
            display: inline-block;
        }
        
        .back-rules {
            font-size: 8px;
            color: #475569;
            text-align: left;
            margin-top: 10px;
            line-height: 1.4;
        }
        
        .back-rules ol {
            padding-left: 15px;
            margin: 5px 0;
        }

        .signature-box {
            position: absolute;
            bottom: 15px;
            right: 15px;
            text-align: center;
            width: 100px;
        }

        .qr-main {
            width: 80px;
            height: 80px;
            background-color: white;
            padding: 5px;
            border-radius: 5px;
        }

        .qr-mini {
            position: absolute;
            bottom: 15px;
            right: 15px;
            width: 35px;
            height: 35px;
            background-color: white;
            padding: 2px;
            border-radius: 3px;
        }

        .photo-box {
            width: 60px;
            height: 80px;
            background-color: rgba(255,255,255,0.2);
            border: 2px solid;
            border-radius: 5px;
            object-fit: cover;
        }
        
        .logo-img {
            width: 25px;
            height: 25px;
            object-fit: contain;
            float: left;
            margin-right: 10px;
        }
    </style>
</head>
<body>

@php
    $template = $schoolProfile->card_template ?? 1;
    
    // Set variables based on template
    if ($template == 1) {
        $bgClass = 't1-bg';
        $accentClass = 't1-accent';
        $textAccentClass = 't1-text-accent';
        $borderAccentClass = 't1-border-accent';
    } elseif ($template == 2) {
        $bgClass = 't2-bg';
        $accentClass = 't2-accent';
        $textAccentClass = 't2-text-accent';
        $borderAccentClass = 't2-border-accent';
    } else {
        $bgClass = 't3-bg';
        $accentClass = 't3-accent';
        $textAccentClass = 't3-text-accent';
        $borderAccentClass = 't3-border-accent';
    }
    
    // Helpers
    $logoUrl = $schoolProfile->logo_path ? public_path($schoolProfile->logo_path) : null;
    $photoUrl = $student->photo_path ? public_path('storage/' . $student->photo_path) : null;
    $signatureUrl = $schoolProfile->principal_signature_path ? public_path($schoolProfile->principal_signature_path) : null;
    $stampUrl = $schoolProfile->school_stamp_path ? public_path($schoolProfile->school_stamp_path) : null;
    
    // Generate QR using basic placeholder or actual integration if you have one
    // We'll use simple text for now or generate QR base64 if needed.
    // For DOMPDF, it's best to pre-generate QR code as image or use an API.
    // Here we'll use a placeholder styled block.
@endphp

<!-- FRONT SIDE -->
<div class="card-container {{ $bgClass }}">
    <div class="header-bar {{ $accentClass }}"></div>
    
    <div class="school-info">
        @if($logoUrl && file_exists($logoUrl))
            <img src="{{ $logoUrl }}" class="logo-img" alt="Logo">
        @endif
        <div style="padding-top:2px;">
            <div style="font-size: 11px; font-weight: bold; letter-spacing: 0.5px;">{{ strtoupper($schoolProfile->name ?? 'NAMA SEKOLAH') }}</div>
            <div style="font-size: 7px; color: rgba(255,255,255,0.7); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 250px;">{{ $schoolProfile->address ?? '' }} {{ $schoolProfile->city ?? '' }}</div>
            <div style="font-size: 7px; color: rgba(255,255,255,0.7); margin-top: 2px;">NPSN: {{ $schoolProfile->npsn ?? '-' }} | Telp: {{ $schoolProfile->phone ?? '-' }}</div>
        </div>
        <div style="clear: both;"></div>
    </div>
    
    <div style="padding: 10px 15px;">
        <table style="width: 100%;">
            <tr>
                @if($template == 1)
                <!-- T1: QR on left, No Photo -->
                <td style="width: 85px; vertical-align: top;">
                    <div style="background: white; padding: 4px; border-radius: 5px; width: 75px; height: 75px; text-align: center; color: black; font-size: 7px;">
                        <br><br>[ QR CODE ]<br>{{ $student->nis }}
                    </div>
                </td>
                @else
                <!-- T2 & T3: Photo on left -->
                <td style="width: 70px; vertical-align: top;">
                    @if($photoUrl && file_exists($photoUrl))
                        <img src="{{ $photoUrl }}" class="photo-box {{ $borderAccentClass }}" alt="Foto">
                    @else
                        <div class="photo-box {{ $borderAccentClass }}" style="display:table; text-align:center;">
                            <span style="display:table-cell; vertical-align:middle; font-size:8px;">FOTO 3x4</span>
                        </div>
                    @endif
                </td>
                @endif
                
                <td style="vertical-align: top;">
                    <div class="student-name {{ $textAccentClass }}">{{ $student->full_name }}</div>
                    
                    <table class="info-table">
                        <tr>
                            <td class="label-cell">NIS/NISN</td>
                            <td class="colon-cell">:</td>
                            <td>{{ $student->nis }} {{ $student->nisn ? '/ '.$student->nisn : '' }}</td>
                        </tr>
                        <tr>
                            <td class="label-cell">Kelas</td>
                            <td class="colon-cell">:</td>
                            <td>{{ $student->classRoom ? $student->classRoom->name : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label-cell">TTL</td>
                            <td class="colon-cell">:</td>
                            <td>{{ $student->birth_place ?? '-' }}, {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label-cell">Kelamin</td>
                            <td class="colon-cell">:</td>
                            <td>{{ $student->gender == 'male' ? 'L' : 'P' }}</td>
                        </tr>
                        <tr>
                            <td class="label-cell">Alamat</td>
                            <td class="colon-cell">:</td>
                            <td>{{ Str::limit($student->address ?? '-', 35) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    @if($template == 2 || $template == 3)
    <!-- Mini QR on Right Bottom for T2 & T3 -->
    <div style="position: absolute; bottom: 15px; right: 15px; width: 35px; height: 35px; background: white; padding: 2px; border-radius: 4px; text-align: center; font-size: 5px; color: black; line-height: 1;">
        <br>QR<br>{{ $student->nis }}
    </div>
    @endif
    
    <div class="footer-bar {{ $accentClass }}"></div>
</div>

<div class="page-break"></div>

<!-- BACK SIDE -->
<div class="back-container">
    <div class="back-title">KARTU IDENTITAS PELAJAR</div>
    
    <div style="font-size: 8px; color: #64748b; margin-bottom: 10px;">
        {{ $schoolProfile->address ?? '' }} {{ $schoolProfile->village ?? '' }} {{ $schoolProfile->district ?? '' }} {{ $schoolProfile->city ?? '' }}
    </div>
    
    <div class="back-rules">
        <strong>TATA TERTIB PENGGUNAAN KARTU:</strong>
        <ol>
            <li>Kartu ini adalah kartu identitas resmi siswa/i {{ $schoolProfile->name ?? 'Sekolah' }}.</li>
            <li>Kartu ini wajib dibawa dan dipakai selama berada di lingkungan sekolah.</li>
            <li>Kartu ini berlaku selama yang bersangkutan masih berstatus sebagai siswa/i aktif.</li>
            <li>Apabila kartu ini hilang/rusak, wajib segera melapor kepada pihak sekolah.</li>
            <li>Bagi yang menemukan kartu ini mohon dikembalikan ke alamat sekolah.</li>
        </ol>
    </div>

    <div class="signature-box">
        <div style="font-size: 7px; color: #475569; margin-bottom: 2px;">
            {{ $schoolProfile->city ?? 'Kota' }}, {{ now()->format('d M Y') }}<br>
            Kepala Sekolah
        </div>
        
        @if($template == 3)
            <!-- Template 3: Digital Signature / QR Only -->
            <div style="width: 50px; height: 50px; background: #f8fafc; border: 1px solid #cbd5e1; margin: 5px auto; padding: 2px; text-align: center; line-height: 10px; font-size: 6px; color: #94a3b8;">
                <br>DIGITAL<br>SIGN
            </div>
        @else
            <!-- Template 1 & 2: Manual Signature / Image -->
            <div style="height: 50px; position: relative; margin: 5px 0;">
                @if($signatureUrl && file_exists($signatureUrl))
                    <img src="{{ $signatureUrl }}" style="height: 40px; position: absolute; top: 5px; left: 10px; z-index: 10;">
                @endif
                @if($stampUrl && file_exists($stampUrl))
                    <img src="{{ $stampUrl }}" style="height: 45px; opacity: 0.7; position: absolute; top: 2px; left: -10px; z-index: 5;">
                @endif
            </div>
        @endif
        
        <div style="font-size: 8px; font-weight: bold; text-decoration: underline;">
            {{ $schoolProfile->principal_name ?? 'NAMA KEPALA SEKOLAH' }}
        </div>
        @if($schoolProfile->principal_nip)
        <div style="font-size: 7px; color: #475569;">
            NIP. {{ $schoolProfile->principal_nip }}
        </div>
        @endif
    </div>

    @if($template == 1 || $template == 2)
        <!-- Larger QR on back for T1 & T2 -->
        <div style="position: absolute; bottom: 15px; left: 15px; width: 60px; height: 60px; background: white; border: 1px solid #cbd5e1; padding: 2px; text-align: center; line-height: 10px; font-size: 6px; color: #94a3b8;">
            <br><br>QR CODE<br>ABSENSI
        </div>
    @endif
</div>

</body>
</html>
