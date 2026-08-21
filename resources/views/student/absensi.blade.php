<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-4 bg-emerald-500 rounded-full"></div>
            <h3 class="text-base font-black text-gray-900 tracking-tight">Absensi Saya</h3>
        </div>

        @if($attendances->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Belum ada data absensi.</p>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-4">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Tanggal</th>
                            <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Kelas</th>
                            <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($attendances as $att)
                            <tr class="hover:bg-purple-50/30 transition-colors">
                                <td class="py-3 px-5">
                                    <span class="text-[11px] font-black text-gray-900">{{ $att->date->format('d M Y') }}</span>
                                </td>
                                <td class="py-3 px-5">
                                    <span class="text-[11px] font-bold text-gray-500">{{ $att->classRoom?->name ?? '-' }}</span>
                                </td>
                                <td class="py-3 px-5">
                                    @php
                                        $sc = match(strtolower($att->status)) {
                                            'hadir' => 'bg-emerald-100 text-emerald-700',
                                            'sakit' => 'bg-amber-100 text-amber-700',
                                            'izin' => 'bg-blue-100 text-blue-700',
                                            'alpa' => 'bg-red-100 text-red-700',
                                            'terlambat' => 'bg-orange-100 text-orange-700',
                                            default => 'bg-gray-100 text-gray-700'
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide {{ $sc }}">{{ $att->status }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
