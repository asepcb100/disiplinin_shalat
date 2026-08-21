<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-4 bg-red-500 rounded-full"></div>
            <h3 class="text-base font-black text-gray-900 tracking-tight">Pelanggaran Saya</h3>
        </div>

        <!-- Total Poin -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center text-red-600 border border-red-200/50 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <p class="text-2xl font-black text-red-600 tracking-tight">-{{ $totalPoints }}</p>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total Poin Terkumpul</p>
                </div>
            </div>
        </div>

        @if($violations->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Tidak ada pelanggaran tercatat. Pertahankan!</p>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-4">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Tanggal</th>
                            <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Kategori</th>
                            <th class="py-3 px-5 text-right text-[10px] font-black text-gray-500 uppercase tracking-widest">Poin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($violations as $v)
                            <tr class="hover:bg-purple-50/30 transition-colors">
                                <td class="py-3 px-5">
                                    <span class="text-[11px] font-black text-gray-900">{{ $v->date->format('d M Y') }}</span>
                                </td>
                                <td class="py-3 px-5">
                                    <span class="text-[11px] font-bold text-gray-500">{{ $v->category?->name ?? '-' }}</span>
                                    @if($v->description)
                                        <p class="text-[10px] text-gray-400 mt-0.5 max-w-[200px] truncate">{{ $v->description }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-5 text-right">
                                    <span class="text-xs font-black text-red-600">-{{ $v->point_deducted ?? 0 }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center">
                {{ $violations->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
