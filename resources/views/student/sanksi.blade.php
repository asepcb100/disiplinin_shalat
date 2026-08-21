<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-4 bg-amber-500 rounded-full"></div>
            <h3 class="text-base font-black text-gray-900 tracking-tight">Pembinaan Saya</h3>
        </div>

        @if($sanctions->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Tidak ada pembinaan aktif.</p>
            </div>
        @else
            <div class="space-y-3 mb-4">
                @foreach($sanctions as $s)
                    @php
                        $st = match($s->status) {
                            'diproses' => 'bg-amber-100 text-amber-700',
                            'selesai' => 'bg-emerald-100 text-emerald-700',
                            'dibatalkan' => 'bg-gray-100 text-gray-500',
                            default => 'bg-gray-100 text-gray-700'
                        };
                        $tp = match($s->sanction_type) {
                            'teguran_lisan' => 'bg-blue-100 text-blue-700',
                            'teguran_tertulis' => 'bg-indigo-100 text-indigo-700',
                            'skorsing' => 'bg-orange-100 text-orange-700',
                            'dikeluarkan' => 'bg-red-100 text-red-700',
                            default => 'bg-gray-100 text-gray-700'
                        };
                        $tpLabel = match($s->sanction_type) {
                            'teguran_lisan' => 'Teguran Lisan',
                            'teguran_tertulis' => 'Teguran Tertulis',
                            'skorsing' => 'Skorsing',
                            'dikeluarkan' => 'Dikeluarkan',
                            default => $s->sanction_type
                        };
                    @endphp
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wide {{ $tp }}">{{ $tpLabel }}</span>
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wide {{ $st }} ml-1">{{ $s->status }}</span>
                            </div>
                            <span class="text-[11px] font-bold text-gray-400">{{ $s->sanction_date->format('d M Y') }}</span>
                        </div>
                        @if($s->violation)
                            <p class="text-xs font-bold text-gray-500 mb-1">
                                Pelanggaran: {{ $s->violation->category?->name ?? '-' }} &bull; -{{ $s->violation->point_deducted ?? 0 }} poin
                            </p>
                        @endif
                        @if($s->notes)
                            <p class="text-[11px] text-gray-400 mt-1">{{ $s->notes }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="flex justify-center">
                {{ $sanctions->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
