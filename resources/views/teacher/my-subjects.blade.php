<x-app-layout :title="'Mata Pelajaran Saya'">
    <div class="p-5 pt-4">
        <div class="mb-6">
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Mata Pelajaran Saya</h2>
            <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">{{ $teacher->name }}</p>
        </div>

        @if($subjects->isNotEmpty())
            <div class="space-y-3">
                @foreach($subjects as $item)
                    @php
                        $colors = ['bg-blue-100 text-blue-600', 'bg-emerald-100 text-emerald-600', 'bg-violet-100 text-violet-600', 'bg-amber-100 text-amber-600', 'bg-rose-100 text-rose-600', 'bg-pink-100 text-pink-600'];
                    @endphp
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-4 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl {{ $colors[$loop->index % count($colors)] }} flex items-center justify-center shrink-0">
                                <span class="font-black text-sm">{{ strtoupper(substr($item['subject']?->name ?? '?', 0, 2)) }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-black text-gray-900 truncate">{{ $item['subject']?->name ?? '-' }}</p>
                                <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $item['hours'] }} jam pelajaran</p>
                            </div>
                        </div>
                        @if($item['classes']->isNotEmpty())
                            <div class="border-t border-gray-100 px-4 py-3 bg-gray-50/50">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2">Kelas</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($item['classes'] as $class)
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white text-gray-600 border border-gray-200">{{ $class->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Belum ada mata pelajaran yang ditugaskan.</p>
            </div>
        @endif

        <div class="pb-20"></div>
    </div>
</x-app-layout>
