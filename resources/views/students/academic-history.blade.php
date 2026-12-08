<x-app-layout>
    @php
        $periodBadges = [
            'active' => 'text-emerald-800 bg-emerald-100',
            'retained' => 'text-amber-800 bg-amber-100',
            'transferred' => 'text-blue-800 bg-blue-100',
            'graduated' => 'text-purple-800 bg-purple-100',
            'dropped' => 'text-red-800 bg-red-100',
        ];
        $periodLabels = [
            'active' => 'Aktif',
            'retained' => 'Dipertahankan',
            'transferred' => 'Pindah',
            'graduated' => 'Lulus',
            'dropped' => 'Dropout',
        ];
        $pointClasses = [
            'red' => 'text-red-700',
            'yellow' => 'text-yellow-700',
            'green' => 'text-green-700',
        ];
    @endphp

    <div class="p-5 pt-4">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('students.show', $student) }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Riwayat Akademik</h2>
                <p class="text-xs text-gray-500 font-medium">{{ $student->full_name }} ({{ $student->nis }})</p>
            </div>
        </div>

        @if ($history->isEmpty())
            <div class="text-center py-16">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="mt-2 text-sm text-gray-500">Belum ada riwayat enrollment untuk siswa ini.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($history as $item)
                    @php
                        $ay = $item['academic_year'];
                        $semesterLabel = $ay ? ($ay->semesterCode === 1 ? 'Ganjil' : 'Genap') : '—';
                        $periodLabel = $ay ? $ay->year_label . ' · ' . $semesterLabel : '—';
                        $enrollment = $item['enrollment'];
                        $className = $item['class_room']?->name ?? 'Belum di-enroll';
                        $totalPoints = $item['points']->total_points ?? 0;
                        $pointTone = $totalPoints >= 75 ? 'red' : ($totalPoints >= 50 ? 'yellow' : 'green');
                    @endphp

                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h3 class="text-base font-black text-gray-900">{{ $periodLabel }}</h3>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="text-xs font-semibold text-gray-600">{{ $className }}</span>
                                    <span @class([
                                        'inline-flex px-2 py-0.5 text-[11px] font-bold rounded-full',
                                        'bg-emerald-100 text-emerald-800' => $enrollment->promoted,
                                        'bg-amber-100 text-amber-800' => ! $enrollment->promoted,
                                    ])>{{ $enrollment->promoted ? 'Naik' : 'Tidak Naik' }}</span>
                                    <span
                                        class="inline-flex px-2 py-0.5 text-[11px] font-bold rounded-full {{ $periodBadges[$enrollment->status] ?? 'text-gray-800 bg-gray-100' }}">
                                        {{ $periodLabels[$enrollment->status] ?? ucfirst($enrollment->status) }}
                                    </span>
                                </div>
                                @if ($enrollment->notes)
                                    <p class="text-xs text-gray-500 mt-1">Catatan: {{ $enrollment->notes }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-4 text-xs font-semibold text-gray-600">
                                <span>Poin: <span class="{{ $pointClasses[$pointTone] }}">{{ $totalPoints }}</span></span>
                                <span>Level: <span class="capitalize">{{ $item['points']->level ?? 'aman' }}</span></span>
                            </div>
                        </div>

                        <div class="px-5 py-4 grid grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach ([
                                ['label' => 'Pelanggaran', 'count' => $item['violations']->count(), 'class' => 'bg-red-50 border-red-200', 'text' => 'text-red-700'],
                                ['label' => 'Sanksi', 'count' => $item['sanctions']->count(), 'class' => 'bg-orange-50 border-orange-200', 'text' => 'text-orange-700'],
                                ['label' => 'Kunjungan Rumah', 'count' => $item['home_visits']->count(), 'class' => 'bg-blue-50 border-blue-200', 'text' => 'text-blue-700'],
                                ['label' => 'Pembinaan', 'count' => $item['counselings']->count(), 'class' => 'bg-purple-50 border-purple-200', 'text' => 'text-purple-700'],
                            ] as $card)
                                <div class="{{ $card['class'] }} border rounded-xl p-3">
                                    <span class="text-[11px] font-bold {{ $card['text'] }}">{{ $card['label'] }}</span>
                                    <div class="mt-1 text-2xl font-black {{ $card['text'] }}">{{ $card['count'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="px-5 pb-5 grid grid-cols-1 lg:grid-cols-2 gap-5">
                            <div>
                                <h4 class="text-xs font-bold text-gray-900 mb-2 uppercase">Pelanggaran</h4>
                                @forelse ($item['violations'] as $violation)
                                    <div class="flex items-center gap-2 text-xs text-gray-700 py-1">
                                        <span class="px-1.5 py-0.5 bg-red-100 text-red-700 rounded font-semibold">
                                            {{ $violation->category->name ?? '—' }}
                                        </span>
                                        <span class="font-mono">{{ $violation->date->format('d/m/Y') }}</span>
                                        <span class="truncate">{{ $violation->description ?? '—' }}</span>
                                        @if ($violation->points_deducted > 0)
                                            <span class="text-red-600 font-bold">(-{{ $violation->points_deducted }})</span>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500">Tidak ada pelanggaran</p>
                                @endforelse
                            </div>

                            <div>
                                <h4 class="text-xs font-bold text-gray-900 mb-2 uppercase">Sanksi</h4>
                                @forelse ($item['sanctions'] as $sanction)
                                    <div class="flex items-center gap-2 text-xs text-gray-700 py-1">
                                        <span class="px-1.5 py-0.5 bg-orange-100 text-orange-700 rounded font-semibold">
                                            {{ $sanction->sanction_type }}
                                        </span>
                                        <span class="font-semibold">{{ $sanction->status }}</span>
                                        <span class="truncate">{{ $sanction->description ?? '—' }}</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500">Tidak ada sanksi</p>
                                @endforelse
                            </div>

                            <div>
                                <h4 class="text-xs font-bold text-gray-900 mb-2 uppercase">Kunjungan Rumah</h4>
                                @forelse ($item['home_visits'] as $visit)
                                    <div class="flex items-center gap-2 text-xs text-gray-700 py-1">
                                        <span class="px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded font-semibold">
                                            {{ $visit->visit_date->format('d/m/Y') }}
                                        </span>
                                        <span class="truncate">{{ $visit->trigger_reason ?? '—' }}</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500">Tidak ada kunjungan</p>
                                @endforelse
                            </div>

                            <div>
                                <h4 class="text-xs font-bold text-gray-900 mb-2 uppercase">Pembinaan / Konseling</h4>
                                @forelse ($item['counselings'] as $counseling)
                                    <div class="flex items-center gap-2 text-xs text-gray-700 py-1">
                                        <span class="px-1.5 py-0.5 bg-purple-100 text-purple-700 rounded font-semibold">
                                            {{ $counseling->type }}
                                        </span>
                                        <span class="truncate">{{ $counseling->subject }}</span>
                                        @if ($counseling->follow_up_date)
                                            <span class="text-gray-500">Follow-up: {{ $counseling->follow_up_date->format('d/m/Y') }}</span>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500">Tidak ada catatan pembinaan</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
