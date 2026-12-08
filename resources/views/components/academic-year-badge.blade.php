@props([
    'activePeriod' => null,
    'accent' => 'orange',
])

@php
    $hasActivePeriod = $activePeriod !== null;
    $palette = $accent === 'teal'
        ? ['chip' => 'bg-teal-50 text-teal-700 ring-teal-100', 'dot' => 'bg-teal-500', 'icon' => 'text-teal-500']
        : ['chip' => 'bg-orange-50 text-orange-700 ring-orange-100', 'dot' => 'bg-orange-500', 'icon' => 'text-orange-500'];
@endphp

<div
    {{ $attributes->merge(['class' => 'mb-5 flex items-center gap-3 rounded-2xl px-4 py-3 ring-1 ring-inset ' . ($hasActivePeriod ? $palette['chip'] : 'bg-amber-50 text-amber-800 ring-amber-100')]) }}
    @if (! $hasActivePeriod) role="status" @endif
>
    <span class="shrink-0 {{ $hasActivePeriod ? $palette['icon'] : 'text-amber-500' }}">
        @if ($hasActivePeriod)
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        @else
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-3L13.74 4a2 2 0 00-3.48 0l-7 12a2 2 0 001.74 3z" />
            </svg>
        @endif
    </span>

    <div class="min-w-0 flex-1">
        <p class="text-[10px] font-black uppercase tracking-wider opacity-70">
            Semester Aktif
        </p>

        @if ($hasActivePeriod)
            <p class="text-[13px] font-black leading-tight truncate">
                {{ $activePeriod->name }}
            </p>
            <p class="text-[11px] font-semibold opacity-70 truncate">
                {{ $activePeriod->start_date->format('d M Y') }} &ndash; {{ $activePeriod->end_date->format('d M Y') }}
            </p>
        @else
            <p class="text-[13px] font-black leading-tight">
                Belum Diaktifkan
            </p>
            <p class="text-[11px] font-semibold opacity-70 leading-snug">
                Hubungi admin untuk membuka semester sebelum masuk.
            </p>
        @endif
    </div>

    @if ($hasActivePeriod)
        <span class="shrink-0 flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full {{ $palette['dot'] }}"></span>
            Aktif
        </span>
    @endif
</div>
