{{-- Kop surat identitas sekolah dari Profil Sekolah --}}
@php
    $kopLogo = null;
    if ($schoolProfile && $schoolProfile->logo_path) {
        $logoPath = public_path($schoolProfile->logo_path);
        if (file_exists($logoPath)) {
            $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
            $raw = file_get_contents($logoPath);
            if ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
                $img = @imagecreatefromwebp($logoPath);
                if ($img) {
                    ob_start();
                    imagepng($img);
                    $raw = ob_get_clean();
                    imagedestroy($img);
                    $ext = 'png';
                }
            }
            $kopLogo = 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode($raw);
        }
    }
@endphp
<table class="kop-table">
    <tr>
        <td class="kop-logo-cell">
            @if($kopLogo)
                <img class="kop-logo" src="{{ $kopLogo }}" alt="Logo">
            @endif
        </td>
        <td class="kop-center">
            <div class="kop-school">{{ strtoupper($schoolProfile->name ?? 'Nama Sekolah') }}</div>
            <div class="kop-address">{{ collect([$schoolProfile->address, $schoolProfile->village, $schoolProfile->district, $schoolProfile->city])->filter()->implode(', ') }}</div>
            <div class="kop-address">{{ collect([$schoolProfile->province, $schoolProfile->postal_code])->filter()->implode(' ') }}</div>
            <div class="kop-contact">
                @if($schoolProfile->npsn)<span>NPSN : {{ $schoolProfile->npsn }}</span>@endif
                @if($schoolProfile->phone)<span>Telp : {{ $schoolProfile->phone }}</span>@endif
                @if($schoolProfile->email)<span>Email : {{ $schoolProfile->email }}</span>@endif
            </div>
        </td>
    </tr>
</table>
<div class="kop-line"></div>
<div class="kop-line-thin"></div>