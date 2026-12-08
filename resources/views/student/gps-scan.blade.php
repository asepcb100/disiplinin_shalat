<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#00B14F">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absen GPS</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --green: #00b14f;
            --green-dark: #00a048;
            --green-glow: rgba(0, 177, 79, 0.35);
            --amber: #f6a200;
            --amber-dark: #f68a00;
            --amber-glow: rgba(246, 138, 0, 0.30);
            --red: #e5484d;
            --ink: #0c0f0e;
            --ink-soft: #5a6066;
            --ink-mute: #8a9099;
            --bg-soft: #f4f5f3;
            --border: #eceeec;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body {
            height: 100%;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-soft);
            -webkit-font-smoothing: antialiased;
        }

        body { overflow: hidden; height: 100dvh; }

        /* â”€â”€ Full-screen Map â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #map {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        /* â”€â”€ Top Bar â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: calc(env(safe-area-inset-top, 12px) + 8px) 12px 0;
            pointer-events: none;
        }

        .top-inner {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink);
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.10);
            pointer-events: auto;
            flex-shrink: 0;
        }

        .location-card {
            flex: 1;
            min-width: 0;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 9px 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.10);
            pointer-events: auto;
        }

        .location-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ink-mute);
        }

        .location-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
        }

        .location-name.in-range  { color: var(--green-dark); }
        .location-name.out-range { color: var(--red); }
        .location-name.searching { color: var(--amber); }

        .location-sub {
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-soft);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .time-pill {
            background: var(--ink);
            color: #fff;
            border-radius: 16px;
            padding: 8px 12px;
            text-align: center;
            min-width: 76px;
            pointer-events: auto;
            flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
        }

        .time-line {
            font-size: 19px;
            font-weight: 900;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
            line-height: 1.1;
        }

        .date-line {
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
            margin-top: 2px;
        }

        /* â”€â”€ Locate Me Button â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #locate-btn {
            position: fixed;
            right: 16px;
            bottom: 258px;
            z-index: 100;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-dark);
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.16);
            transition: transform 0.15s, background 0.15s;
        }
        #locate-btn:active { transform: scale(0.92); }
        #locate-btn.locating { color: var(--amber); }

        /* â”€â”€ Bottom Sheet â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #bottom-sheet {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 0 12px calc(env(safe-area-inset-bottom, 14px) + 6px);
        }

        .sheet-inner {
            background: #fff;
            border-radius: 26px;
            box-shadow: 0 -8px 40px rgba(0, 0, 0, 0.14);
            padding: 6px 18px 18px;
        }

        .sheet-handle {
            width: 36px;
            height: 5px;
            border-radius: 99px;
            background: #e3e5e1;
            margin: 8px auto 12px;
        }

        .student-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .student-info { flex: 1; min-width: 0; }

        .student-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .student-nis {
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-mute);
            margin-top: 2px;
        }

        .student-class {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.06em;
            color: var(--green-dark);
            background: rgba(0, 177, 79, 0.10);
            border: 1px solid rgba(0, 177, 79, 0.22);
            border-radius: 8px;
            padding: 4px 8px;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        /* Status grid */
        .status-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
        }

        .status-box {
            background: var(--bg-soft);
            border-radius: 16px;
            padding: 12px 14px;
        }

        .status-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-mute);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }

        .status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .status-dot.in  { background: var(--green); }
        .status-dot.out { background: var(--amber); }

        .status-value {
            font-size: 22px;
            font-weight: 900;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .status-value.muted {
            font-size: 15px;
            color: #b3b8bc;
            font-weight: 700;
        }

        .status-sub {
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-mute);
            margin-top: 3px;
        }

        /* Rule info box */
        .rule-box {
            background: var(--bg-soft);
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 12px;
        }

        .rule-header {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-mute);
            margin-bottom: 8px;
        }

        .rule-shift {
            margin-left: auto;
            background: rgba(0, 177, 79, 0.10);
            border: 1px solid rgba(0, 177, 79, 0.22);
            color: var(--green-dark);
            border-radius: 6px;
            padding: 2px 7px;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .rule-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 14px;
        }

        .rule-item {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 6px;
        }

        .rule-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-soft);
        }

        .rule-value {
            font-size: 12px;
            font-weight: 800;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
        }

        .rule-value.late { color: var(--red); }
        .rule-value.tolerance { color: var(--amber-dark); }

        .rule-empty {
            background: var(--bg-soft);
            border: 1px dashed var(--border);
            border-radius: 14px;
            padding: 11px 14px;
            margin-bottom: 12px;
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-mute);
            text-align: center;
        }

        /* Radius / GPS info */
        #radius-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-soft);
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 12px;
            min-height: 46px;
        }

        #radius-info svg { flex-shrink: 0; }

        #radius-text {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink-soft);
            flex: 1;
            line-height: 1.35;
        }

        #radius-text.in-range  { color: var(--green-dark); }
        #radius-text.out-range { color: var(--red); }
        #radius-text.searching { color: var(--amber); }

        /* Absen button */
        #absen-btn {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            transition: transform 0.15s, opacity 0.2s;
        }

        #absen-btn.checkin {
            background: linear-gradient(135deg, #00c25a, var(--green-dark));
            box-shadow: 0 10px 24px var(--green-glow);
        }

        #absen-btn.checkout {
            background: linear-gradient(135deg, #ffb020, var(--amber-dark));
            box-shadow: 0 10px 24px var(--amber-glow);
        }

        #absen-btn.done {
            background: #e9ebe8;
            color: #9aa09b;
            box-shadow: none;
            cursor: not-allowed;
        }

        #absen-btn:active:not(.done) { transform: scale(0.98); }
        #absen-btn:disabled { cursor: not-allowed; }

        #absen-btn .btn-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        #absen-btn.done .btn-spinner { border-color: rgba(0,0,0,0.15); border-top-color: #9aa09b; }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* â”€â”€ Toast â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #toast {
            position: fixed;
            top: calc(env(safe-area-inset-top, 12px) + 92px);
            left: 50%;
            transform: translateX(-50%) translateY(-16px);
            z-index: 300;
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            pointer-events: none;
            min-width: 260px;
            max-width: calc(100vw - 32px);
        }

        #toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .toast-inner {
            border-radius: 18px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.20);
        }

        .toast-inner.success { background: var(--green-dark); }
        .toast-inner.error   { background: var(--red); }
        .toast-inner.warning { background: var(--amber-dark); }

        .toast-msg {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex: 1;
            line-height: 1.35;
        }

        /* â”€â”€ Fake GPS Warning â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
        #fake-gps-warning {
            position: fixed;
            inset: 0;
            z-index: 400;
            background: rgba(12, 15, 14, 0.96);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px;
            text-align: center;
        }

        #fake-gps-warning .warn-icon { font-size: 64px; margin-bottom: 16px; }

        #fake-gps-warning h2 {
            font-size: 22px;
            font-weight: 900;
            color: #fff;
            margin-bottom: 10px;
        }

        #fake-gps-warning p {
            font-size: 14px;
            color: #9aa09b;
            line-height: 1.6;
        }

        /* Leaflet overrides */
        .leaflet-control-zoom { display: none; }
        .leaflet-control-attribution { opacity: 0.6; font-size: 9px; background: rgba(255,255,255,0.7) !important; }

        /* My location pulse */
        .my-location-pulse {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--green);
            border: 3px solid #fff;
            box-shadow: 0 0 0 0 rgba(0, 177, 79, 0.6);
            animation: location-pulse 2s infinite;
        }

        @keyframes location-pulse {
            0%   { box-shadow: 0 0 0 0 rgba(0, 177, 79, 0.5); }
            70%  { box-shadow: 0 0 0 16px rgba(0, 177, 79, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 177, 79, 0); }
        }
    </style>
</head>
<body>

<!-- â”€â”€ Full Screen Map â”€â”€ -->
<div id="map"></div>

<!-- â”€â”€ Top Bar â”€â”€ -->
<div id="top-bar">
    <div class="top-inner">
        <a href="{{ route('dashboard') }}" class="back-btn" aria-label="Kembali">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 12H5m0 0l7 7m-7-7l7-7"/>
            </svg>
        </a>
        <div class="location-card">
            <div class="location-label">Lokasi Absen</div>
            <div class="location-name searching" id="active-location-name">Mencari lokasiâ€¦</div>
            <div class="location-sub" id="active-location-sub">Menunggu sinyal GPS</div>
        </div>
        <div class="time-pill">
            <div class="time-line" id="time-display">--:--</div>
            <div class="date-line" id="date-display"></div>
        </div>
    </div>
</div>

<!-- â”€â”€ Locate Me â”€â”€ -->
<button id="locate-btn" aria-label="Lokasi saya">
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v2m0 16v2M2 12h2m16 0h2m-4.22-7.78-1.42 1.42M7.64 16.36l-1.42 1.42m0-11.56 1.42 1.42m8.72 8.72 1.42 1.42M12 7a5 5 0 100 10A5 5 0 0012 7z"/>
    </svg>
</button>

<!-- â”€â”€ Bottom Sheet â”€â”€ -->
<div id="bottom-sheet">
    <div class="sheet-inner">
        <div class="sheet-handle"></div>

        <div class="student-row">
            <div class="student-info">
                <div class="student-name">{{ $student->full_name }}</div>
                <div class="student-nis">NIS: {{ $student->nis ?? 'Belum diatur' }}</div>
            </div>
            <span class="student-class">{{ $student->classRoom?->name ?? 'Kelas' }}</span>
        </div>

        <div class="status-grid">
            <div class="status-box">
                <div class="status-label"><span class="status-dot in"></span>Jam Masuk</div>
                <div class="status-value @if(!$todayRecord?->check_in_time) muted @endif" id="checkin-time">
                    {{ $todayRecord?->check_in_time ? \Carbon\Carbon::parse($todayRecord->check_in_time)->format('H:i') : 'Belum' }}
                </div>
                <div class="status-sub" id="checkin-status">
                    @if($todayRecord?->check_in_time) âœ“ Tercatat @else Belum absen masuk @endif
                </div>
            </div>
            <div class="status-box">
                <div class="status-label"><span class="status-dot out"></span>Jam Pulang</div>
                <div class="status-value @if(!$todayRecord?->check_out_time) muted @endif" id="checkout-time">
                    {{ $todayRecord?->check_out_time ? \Carbon\Carbon::parse($todayRecord->check_out_time)->format('H:i') : 'Belum' }}
                </div>
                <div class="status-sub" id="checkout-status">
                    @if($todayRecord?->check_out_time) âœ“ Tercatat @else Belum absen pulang @endif
                </div>
            </div>
        </div>

        @if($rule)
        <div class="rule-box">
            <div class="rule-header">
                <span class="status-dot in"></span>
                Aturan Absensi Hari Ini
                @if($shift !== 'full')
                    <span class="rule-shift">Shift {{ $shift }}</span>
                @endif
            </div>
            <div class="rule-grid">
                <div class="rule-item">
                    <span class="rule-label">Mulai Masuk</span>
                    <span class="rule-value">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }}</span>
                </div>
                <div class="rule-item">
                    <span class="rule-label">Batas Telat</span>
                    <span class="rule-value late">{{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</span>
                </div>
                <div class="rule-item">
                    <span class="rule-label">Toleransi</span>
                    <span class="rule-value tolerance">{{ $rule->late_tolerance_minutes }} mnt</span>
                </div>
                <div class="rule-item">
                    <span class="rule-label">Pulang</span>
                    <span class="rule-value">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }}â€“{{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</span>
                </div>
            </div>
        </div>
        @else
        <div class="rule-empty">
            Pengaturan jam absensi hari ini belum tersedia. Hubungi administrator.
        </div>
        @endif

        <div id="radius-info">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                <path stroke="#f6a200" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 119.5 9 2.5 2.5 0 0112 11.5z"/>
            </svg>
            <span id="radius-text" class="searching">Mencari posisi GPS Andaâ€¦</span>
        </div>

        <button id="absen-btn"
            class="{{ $todayRecord?->check_in_time && $todayRecord?->check_out_time ? 'done' : ($todayRecord?->check_in_time ? 'checkout' : 'checkin') }}"
            @if($todayRecord?->check_in_time && $todayRecord?->check_out_time) disabled @endif>
            <span class="btn-label" id="btn-label">
                @if($todayRecord?->check_in_time && $todayRecord?->check_out_time)
                    âœ… Absen Selesai Hari Ini
                @elseif($todayRecord?->check_in_time)
                    Absen Pulang
                @else
                    Absen Masuk
                @endif
            </span>
            <div class="btn-spinner" id="btn-spinner"></div>
        </button>
    </div>
</div>

<!-- â”€â”€ Toast â”€â”€ -->
<div id="toast">
    <div class="toast-inner success" id="toast-inner">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" id="toast-icon">
            <path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="toast-msg" id="toast-msg"></span>
    </div>
</div>

<!-- â”€â”€ Fake GPS Warning â”€â”€ -->
<div id="fake-gps-warning">
    <div class="warn-icon">⚠️</div>
    <h2 id="fake-gps-warning-title">GPS Palsu Terdeteksi!</h2>
    <p id="fake-gps-warning-msg">Sistem mendeteksi indikasi lokasi palsu/mock GPS.<br><br>Matikan aplikasi fake GPS/mock location dan coba lagi untuk melanjutkan absen.</p>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// â”€â”€ Constants â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const LOCATIONS = @json($locations);
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let alreadyCheckedIn  = @json((bool) ($todayRecord?->check_in_time));
let alreadyCheckedOut = @json((bool) ($todayRecord?->check_out_time));
const PROCESS_URL = '{{ route("student.gps.process") }}';

const $ = (id) => document.getElementById(id);

// â”€â”€ State â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
let map, myMarker, myCircle, watchId;
let currentLat = null, currentLon = null, currentAccuracy = null;
let validatedLocationId = null;
let isInRange = false;
let isBusy = false;
let followMode = true;
let lastAccuracyValues = [];
const MAX_ACCURACY_HISTORY = 5;

// â”€â”€ Live Clock â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const DAYS = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const MONTHS = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    const timeEl = $('time-display');
    const dateEl = $('date-display');
    if (timeEl) { timeEl.textContent = `${h}:${m}`; timeEl.title = `${h}:${m}:${s}`; }
    if (dateEl) {
        dateEl.textContent = `${DAYS[now.getDay()]}, ${now.getDate()} ${MONTHS[now.getMonth()]}`;
    }
}
updateClock();
setInterval(updateClock, 1000);

// â”€â”€ Map Init (centers on active GPS location) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const initialCenter = LOCATIONS.length
    ? [parseFloat(LOCATIONS[0].latitude), parseFloat(LOCATIONS[0].longitude)]
    : [-6.9175, 107.6191];

map = L.map('map', {
    zoomControl: false,
}).setView(initialCenter, 15);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Draw location circles + markers
LOCATIONS.forEach(loc => {
    const center = [parseFloat(loc.latitude), parseFloat(loc.longitude)];

    L.circle(center, {
        radius: loc.radius_meters,
        color: '#00b14f',
        fillColor: '#00b14f',
        fillOpacity: 0.08,
        weight: 2,
        dashArray: '6 4',
    }).addTo(map);

    const icon = L.divIcon({
        html: `<div style="
            width:34px;height:34px;border-radius:50%;
            background:linear-gradient(135deg,#00c25a,#00a048);
            border:3px solid #fff;
            display:flex;align-items:center;justify-content:center;
            box-shadow:0 4px 14px rgba(0,177,79,0.5);
        ">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                <path fill="#fff" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 119.5 9 2.5 2.5 0 0112 11.5z"/>
            </svg>
        </div>`,
        className: '',
        iconSize: [34, 34],
        iconAnchor: [17, 17],
    });

    L.marker(center, { icon })
        .addTo(map)
        .bindPopup(`<b>${loc.name}</b><br>Radius: ${loc.radius_meters}m`);
});

// Stop auto-follow when the user drags the map
map.on('dragstart', () => { followMode = false; });
map.on('zoomstart', () => { followMode = false; });

// â”€â”€ My Location Marker â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const myIcon = L.divIcon({
    html: `<div class="my-location-pulse"></div>`,
    className: '',
    iconSize: [20, 20],
    iconAnchor: [10, 10],
});

// ── Anti Fake GPS Detection ───────────────────────────────────────────────
let lastPositionTime = null;
let lastPositionCoords = null;
let fakeGpsStrikes = 0;
let fakeGpsBlocked = false;
let clientMockSignals = [];
let positionIsMocked = false;

function detectClientIntegrity() {
    const reasons = [];
    try {
        const ua = navigator.userAgent || '';
        const isAndroid = /Android/i.test(ua);
        if (navigator.webdriver) reasons.push('webdriver');
        if (window.__DISIPLIN_USB_DEBUGGING__ === true) reasons.push('usb_debug_bridge');
        if (window.__DISIPLIN_MOCK_PROVIDER__ === true) reasons.push('mock_provider_bridge');
        const wGap = Math.abs((window.outerWidth - window.innerWidth));
        const hGap = Math.abs((window.outerHeight - window.innerHeight));
        if (isAndroid && (wGap > 160 || hGap > 160)) reasons.push('debug_overlay_suspect');
    } catch (e) {}
    if (reasons.includes('usb_debug_bridge')) { showFakeGpsWarning(['usb_debug']); return true; }
    if (reasons.includes('mock_provider_bridge') || reasons.includes('webdriver')) {
        clientMockSignals.push(...reasons); fakeGpsStrikes += 2; showFakeGpsWarning(reasons); return true;
    }
    if (reasons.length) { clientMockSignals.push(...reasons); fakeGpsStrikes++; }
    return false;
}

function detectFakeGps(position) {
    if (fakeGpsBlocked) return true;
    const acc = position.coords.accuracy;
    const speed = position.coords.speed;
    const alt = position.coords.altitude;
    const now = Date.now();
    const reasons = [];
    lastAccuracyValues.push(acc);
    if (lastAccuracyValues.length > MAX_ACCURACY_HISTORY) lastAccuracyValues.shift();
    if (position.mocked === true || position.coords?.mocked === true) { reasons.push('mocked_flag'); positionIsMocked = true; }
    if (acc > 0 && acc < 1) reasons.push('accuracy_too_perfect');
    if (acc > 0 && acc < 5 && alt === 0 && speed === 0) reasons.push('static_perfect_fix');
    if (lastAccuracyValues.length >= 3) {
        const min = Math.min(...lastAccuracyValues);
        const max = Math.max(...lastAccuracyValues);
        if (min > 0 && max / min > 15) reasons.push('accuracy_jump');
    }
    if (lastPositionCoords && lastPositionTime) {
        const dt = (now - lastPositionTime) / 1000;
        if (dt > 0 && dt < 15) {
            const dist = haversine(lastPositionCoords.lat, lastPositionCoords.lon, position.coords.latitude, position.coords.longitude);
            if (dist > 250 && (dist/dt) > 60) reasons.push('teleport');
        }
    }
    lastPositionCoords = { lat: position.coords.latitude, lon: position.coords.longitude };
    lastPositionTime = now;
    if (reasons.length) {
        clientMockSignals = [...new Set([...clientMockSignals, ...reasons])];
        fakeGpsStrikes++;
        if (fakeGpsStrikes >= 2 || reasons.includes('mocked_flag') || reasons.includes('teleport')) { showFakeGpsWarning(reasons); return true; }
    } else if (fakeGpsStrikes > 0) { fakeGpsStrikes = Math.max(0, fakeGpsStrikes - 1); }
    return false;
}

function showFakeGpsWarning(reasons = []) {
    fakeGpsBlocked = true;
    isInRange = false;
    updateButton();
    const el = $('fake-gps-warning');
    if (el) el.style.display = 'flex';
    const title = $('fake-gps-warning-title');
    const msg = $('fake-gps-warning-msg');
    if (reasons.includes('usb_debug')) {
        if (title) title.textContent = 'USB Debugging Terdeteksi!';
        if (msg) msg.innerHTML = 'Sistem mendeteksi perangkat dalam mode <b>USB Debugging/Developer Debug</b>.<br><br>Matikan USB Debugging di Opsi Pengembang, lalu buka ulang halaman presensi.';
        return;
    }
    if (title) title.textContent = 'GPS Palsu Terdeteksi!';
    if (msg) msg.innerHTML = 'Sistem mendeteksi indikasi <b>lokasi palsu/mock GPS</b>.<br><br>Matikan aplikasi fake GPS/mock location dan coba lagi.';
}
// â”€â”€ GPS Watching (map follows the GPS position) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function startWatching() {
    if (!navigator.geolocation) {
        setRadiusText('GPS tidak didukung di browser ini.', 'out-range');
        setLocationName('GPS tidak didukung', 'out-range', 'Aktifkan izin lokasi di browser');
        return;
    }

    setRadiusText('Mencari posisi GPS Andaâ€¦', 'searching');

    watchId = navigator.geolocation.watchPosition(
        onPositionSuccess,
        onPositionError,
        {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0,
        }
    );
}

function onPositionSuccess(position) {
    const lat = position.coords.latitude;
    const lon = position.coords.longitude;
    const acc = position.coords.accuracy;

    if (detectFakeGps(position)) { return; }

    currentLat = lat;
    currentLon = lon;
    currentAccuracy = acc;

    const latlng = [lat, lon];

    if (!myMarker) {
        myMarker = L.marker(latlng, { icon: myIcon, zIndexOffset: 1000 }).addTo(map);
        myCircle = L.circle(latlng, {
            radius: acc,
            color: '#00b14f',
            fillColor: '#00b14f',
            fillOpacity: 0.08,
            weight: 1,
        }).addTo(map);
        map.setView(latlng, 17);
        followMode = true;
    } else {
        myMarker.setLatLng(latlng);
        myCircle.setLatLng(latlng).setRadius(acc);
        if (followMode) {
            map.panTo(latlng, { animate: true });
        }
    }

    validatePosition(lat, lon, acc);
}

function onPositionError(err) {
    const msgs = {
        1: 'Izin lokasi ditolak. Aktifkan izin GPS di pengaturan browser.',
        2: 'Sinyal GPS tidak tersedia. Pastikan GPS aktif.',
        3: 'Timeout mencari GPS. Coba pindah ke area terbuka.',
    };
    setRadiusText(msgs[err.code] ?? 'GPS error.', 'out-range');
    setLocationName('Lokasi tidak ditemukan', 'out-range', 'Periksa izin dan sinyal GPS');
}

// â”€â”€ Validate Position (client-side) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function validatePosition(lat, lon, accuracy) {
    if (accuracy > 300) {
        setRadiusText(`Sinyal GPS lemah (akurasi: ${Math.round(accuracy)}m). Pindah ke area terbuka.`, 'out-range');
        setLocationName('Sinyal GPS lemah', 'out-range', `Akurasi ${Math.round(accuracy)}m`);
        isInRange = false;
        updateButton();
        return;
    }

    let nearest = null;
    let nearestDist = Infinity;

    LOCATIONS.forEach(loc => {
        const dist = haversine(lat, lon, parseFloat(loc.latitude), parseFloat(loc.longitude));
        if (dist < nearestDist) { nearestDist = dist; nearest = loc; }
    });

    if (!nearest) {
        setRadiusText('Tidak ada titik absen aktif.', 'out-range');
        setLocationName('Tidak ada titik absen', 'out-range', 'Hubungi administrator');
        isInRange = false;
        updateButton();
        return;
    }

    const inRadius = nearestDist <= nearest.radius_meters;
    isInRange = inRadius;
    validatedLocationId = inRadius ? nearest.id : null;

    if (inRadius) {
        setRadiusText(`âœ“ Anda berada dalam area ${nearest.name} (${Math.round(nearestDist)}m)`, 'in-range');
        setLocationName(nearest.name, 'in-range', `${Math.round(nearestDist)}m dari titik absen`);
    } else {
        setRadiusText(`âœ— ${Math.round(nearestDist)}m dari ${nearest.name} â€” Radius: ${nearest.radius_meters}m`, 'out-range');
        setLocationName(nearest.name, 'out-range', `Di luar radius ${nearest.radius_meters}m`);
    }

    updateButton();
}

// â”€â”€ Haversine Distance â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function haversine(lat1, lon1, lat2, lon2) {
    const R = 6371000;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

// â”€â”€ UI Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function setRadiusText(msg, className) {
    const el = $('radius-text');
    if (!el) { return; }
    el.textContent = msg;
    el.className = className;
}

function setLocationName(name, className, sub) {
    const nameEl = $('active-location-name');
    const subEl = $('active-location-sub');
    if (nameEl) { nameEl.textContent = name; nameEl.className = className; }
    if (subEl) { subEl.textContent = sub; }
}

function updateButton() {
    const btn = $('absen-btn');
    if (!btn) { return; }
    if (alreadyCheckedIn && alreadyCheckedOut) {
        btn.disabled = true;
        btn.style.opacity = '1';
        return;
    }
    const blocked = fakeGpsBlocked;
    btn.disabled = !isInRange || blocked;
    btn.style.opacity = (isInRange && !blocked) ? '1' : '0.45';
}

function showToast(msg, type = 'success') {
    const toast = $('toast');
    const inner = $('toast-inner');
    const msgEl = $('toast-msg');
    const iconEl = $('toast-icon');
    if (!toast || !inner || !msgEl || !iconEl) { return; }

    msgEl.textContent = msg;
    inner.className = `toast-inner ${type}`;

    const icons = {
        success: '<path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        error: '<path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        warning: '<path stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>',
    };
    iconEl.innerHTML = icons[type] ?? icons.success;

    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3500);
}

// â”€â”€ Locate Me Button â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const locateBtn = $('locate-btn');
if (locateBtn) {
    locateBtn.addEventListener('click', () => {
        followMode = true;
        locateBtn.classList.add('locating');

        const done = () => locateBtn.classList.remove('locating');

        if (myMarker) {
            map.setView(myMarker.getLatLng(), 18, { animate: true });
            done();
        } else {
            navigator.geolocation.getCurrentPosition(pos => {
                map.setView([pos.coords.latitude, pos.coords.longitude], 18, { animate: true });
                done();
            }, done, { enableHighAccuracy: true, timeout: 10000 });
        }
    });
}

// â”€â”€ Absen Button â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const absenBtn = $('absen-btn');
if (absenBtn) {
    absenBtn.addEventListener('click', async () => {
        if (fakeGpsBlocked) { showToast('Presensi diblokir karena terdeteksi fake GPS/USB debugging.', 'error'); return; }
        if (isBusy || !isInRange || !currentLat) { return; }
        if (alreadyCheckedIn && alreadyCheckedOut) { return; }

        const type = alreadyCheckedIn ? 'out' : 'in';
        const btn = $('absen-btn');
        const spinner = $('btn-spinner');
        const label = $('btn-label');

        isBusy = true;
        btn.disabled = true;
        if (spinner) { spinner.style.display = 'block'; }
        if (label) { label.style.visibility = 'hidden'; }

        try {
            const res = await fetch(PROCESS_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    latitude: currentLat,
                    longitude: currentLon,
                    accuracy: currentAccuracy,
                    location_id: validatedLocationId,
                    type,
                    client_signals: clientMockSignals,
                    mocked: positionIsMocked,
                }),
            });

            const data = await res.json();

            if (data.success) {
                showToast(data.message, 'success');

                setTimeout(() => {
                    window.location.href = '{{ route('dashboard') }}';
                }, 1500);
            } else {
                showToast(data.message, 'error');
                console.error('Presensi gagal:', data.message);
                btn.disabled = !isInRange;
            }
        } catch (e) {
            showToast('Terjadi kesalahan koneksi. Coba lagi.', 'error');
            btn.disabled = !isInRange;
        } finally {
            if (spinner) { spinner.style.display = 'none'; }
            if (label) { label.style.visibility = 'visible'; }
            isBusy = false;
        }
    });
}

// â”€â”€ Init â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
updateButton();
detectClientIntegrity();
startWatching();
</script>
</body>
</html>

