@php
    $statusBadge = [
        'draft' => ['Draft', 'bg-gray-100 text-gray-600'],
        'scheduled' => ['Terjadwal', 'bg-sky-100 text-sky-700'],
        'ongoing' => ['Berlangsung', 'bg-green-100 text-green-700'],
        'closed' => ['Selesai', 'bg-red-100 text-red-600'],
    ];
@endphp

<div class="space-y-3">
    @forelse($periods as $period)
        @php
            $badge = $statusBadge[$period->status] ?? ['-', 'bg-gray-100 text-gray-600'];
        @endphp
        <a href="{{ route('election-periods.show', $period) }}"
            class="block bg-white rounded-3xl shadow-sm border border-gray-100 p-5 hover:border-violet-200 hover:shadow-md transition-all group">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-4 min-w-0">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 bg-violet-100 text-violet-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h4 class="text-sm font-black text-gray-900 truncate group-hover:text-violet-700 transition-colors">{{ $period->title }}</h4>
                            @if ($period->is_active)
                                <span class="text-[9px] font-black px-2 py-0.5 rounded-lg bg-violet-600 text-white shrink-0">AKTIF</span>
                            @endif
                        </div>
                        <p class="text-[11px] font-bold text-gray-500 mt-1">
                            {{ $period->start_datetime?->format('d M Y H:i') }} — {{ $period->end_datetime?->format('d M Y H:i') }}
                        </p>
                        @if ($period->academicYear)
                            <p class="text-[10px] font-bold text-gray-400 mt-0.5">TA {{ $period->academicYear->name }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2 shrink-0">
                    <span class="text-[10px] font-black px-2.5 py-1 rounded-lg {{ $badge[1] }}">{{ $badge[0] }}</span>
                    <span class="text-[11px] font-black text-gray-400">{{ $period->candidates_count ?? 0 }} Paslon</span>
                </div>
            </div>
        </a>
    @empty
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-10 text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h.01M8 20H4M6 16v4m-2-9V8"></path>
                </svg>
            </div>
            <h4 class="text-sm font-black text-gray-900">Belum ada periode pemilihan</h4>
            <p class="text-xs text-gray-500 font-bold mt-1">Mulai dengan membuat periode pemilihan pertama Anda.</p>
        </div>
    @endforelse

    <div class="pt-2">
        {{ $periods->links() }}
    </div>
</div>
