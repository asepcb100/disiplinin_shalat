@php($status = $status ?? null)
@if($status && $status['closed'])
<div class="flex-1 flex items-center justify-center min-h-[70vh] p-6">
    <div class="w-full max-w-md text-center">
        <div class="relative inline-flex items-center justify-center">
            <span class="absolute inset-0 rounded-full bg-[#136F7A]/15 animate-ping"></span>
            <div class="relative w-24 h-24 rounded-full bg-gradient-to-br from-[#136F7A] to-[#0F4C5C] flex items-center justify-center text-white shadow-xl">
                @if($status['holiday'])
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                @else
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                @endif
            </div>
        </div>

        <h1 class="mt-8 text-3xl font-black text-[#0F4C5C] leading-tight">{{ $status['title'] }}</h1>

        <p class="mt-3 text-lg font-bold text-gray-700">{{ $status['subtitle'] }}</p>

        @if($status['detail'])
            <p class="mt-1 text-sm text-gray-500">{{ $status['detail'] }}</p>
        @endif

        <div class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#136F7A]/10 text-[#136F7A] px-5 py-2.5 text-sm font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
            {{ $status['dateLabel'] }}
        </div>

        <p class="mt-6 text-xs font-semibold uppercase tracking-wider text-gray-400">Absensi siswa ditutup hari ini</p>
    </div>
</div>
@endif