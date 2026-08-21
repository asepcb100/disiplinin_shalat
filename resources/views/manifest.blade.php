@php
    $schoolProfile = \App\Models\SchoolProfile::first();
    $appLogo = $schoolProfile && $schoolProfile->logo_path ? asset($schoolProfile->logo_path) : asset('images/logosmkn1-gunjat.png');
    $appName = $schoolProfile && $schoolProfile->name ? config('app.name', 'Disiplin.in') . ' - ' . $schoolProfile->name : config('app.name', 'Disiplin.in');
@endphp
{
    "name": "{{ $appName }}",
    "short_name": "Disiplin.in",
    "description": "Sistem Informasi Terpadu Pemantauan Disiplin, Absensi, dan Jadwal Siswa",
    "start_url": "/dashboard",
    "display": "standalone",
    "background_color": "#ffffff",
    "theme_color": "#2563eb",
    "orientation": "any",
    "scope": "/",
    "lang": "id",
    "icons": [
        {
            "src": "{!! $appLogo !!}",
            "sizes": "192x192",
            "type": "image/png",
            "purpose": "any maskable"
        },
        {
            "src": "{!! $appLogo !!}",
            "sizes": "512x512",
            "type": "image/png",
            "purpose": "any maskable"
        }
    ]
}
