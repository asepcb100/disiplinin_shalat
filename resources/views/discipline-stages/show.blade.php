<x-app-layout>
    <div class="p-5 pt-4">

        {{-- Header Section --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('discipline-stages.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">{{ $disciplineStage->name }}</h2>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-bold">
                        {{ $disciplineStage->stage_code }}
                    </span>
                </div>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                    Daftar Siswa Berada Pada Tahapan Pembinaan Ini &bull; TA {{ $activeYear->year_label ?? 'Aktif' }}
                </p>
            </div>

            <a href="{{ route('discipline-stages.edit', $disciplineStage) }}"
                class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 rounded-2xl text-xs font-black transition-colors shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Edit Konfigurasi</span>
            </a>
        </div>

        {{-- Stage Info Card --}}
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pb-5 mb-5 border-b border-gray-100">
                <div class="bg-slate-50 rounded-2xl p-3.5">
                    <span class="text-[10px] font-black uppercase text-gray-400 block tracking-wider">Rentang Akumulasi Potongan</span>
                    <span class="text-base sm:text-lg font-black font-mono text-gray-900">
                        {{ $disciplineStage->min_points }} &ndash; {{ $disciplineStage->max_points ? $disciplineStage->max_points.' Pts' : 'dst (Kritis)' }}
                    </span>
                </div>

                <div class="bg-slate-50 rounded-2xl p-3.5">
                    <span class="text-[10px] font-black uppercase text-gray-400 block tracking-wider">Sisa Poin dari Modal 100</span>
                    <span class="text-base sm:text-lg font-black font-mono text-gray-900">
                        @if($disciplineStage->max_points)
                            {{ 100 - $disciplineStage->max_points }} &ndash; {{ 100 - $disciplineStage->min_points }} Pts
                        @else
                            &le; 0 Pts (Bisa Minus)
                        @endif
                    </span>
                </div>

                <div class="bg-slate-50 rounded-2xl p-3.5">
                    <span class="text-[10px] font-black uppercase text-gray-400 block tracking-wider">Pihak Pembina</span>
                    <span class="text-xs font-bold text-gray-800">{{ $disciplineStage->handler_role }}</span>
                </div>

                <div class="bg-slate-50 rounded-2xl p-3.5">
                    <span class="text-[10px] font-black uppercase text-gray-400 block tracking-wider">Rekomendasi Sanksi</span>
                    <span class="text-xs font-black text-gray-800">{{ $disciplineStage->sanction_recommendation ?? '-' }}</span>
                </div>
            </div>

            <div>
                <span class="text-[10px] font-black uppercase text-gray-400 block tracking-wider mb-1">SOP & Prosedur Tindakan Pembinaan</span>
                <p class="text-xs text-gray-700 leading-relaxed font-medium">
                    {{ $disciplineStage->counseling_action }}
                </p>
            </div>
        </div>

        {{-- Student List in this stage --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">
                        Daftar Siswa dalam {{ $disciplineStage->name }}
                    </h3>
                    <p class="text-[11px] font-bold text-gray-400">Total: {{ $students->total() }} siswa</p>
                </div>
            </div>

            <div class="overflow-x-auto p-4 pt-0">
                <table class="w-full text-left text-xs min-w-[640px]">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                            <th class="py-3 px-3 w-12 text-center">No</th>
                            <th class="py-3 px-3">Nama Siswa & NIS</th>
                            <th class="py-3 px-3 text-center">Kelas</th>
                            <th class="py-3 px-3 text-center">Modal Poin</th>
                            <th class="py-3 px-3 text-center">Poin Terpotong</th>
                            <th class="py-3 px-3 text-center">Sisa Poin</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($students as $index => $sp)
                            @php
                                $s = $sp->student;
                                $isCrit = $sp->isCritical();
                                $rem = $sp->remaining_point;
                                $badgeStyle = $rem >= 70 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($rem >= 40 ? 'bg-amber-50 text-amber-800 border-amber-200' : ($rem > 0 ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-red-600 text-white border-red-600 animate-pulse'));
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-3 text-center font-bold text-gray-400">
                                    {{ $students->firstItem() + $index }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <a href="{{ route('students.show', $s) }}" class="font-black text-gray-900 hover:text-purple-600 transition-colors block text-xs">
                                        {{ $s->full_name }}
                                    </a>
                                    <span class="text-[10px] font-mono text-gray-400">NIS: {{ $s->nis }}</span>
                                </td>
                                <td class="py-3.5 px-3 text-center font-bold text-gray-700">
                                    {{ $s->classRoom->name ?? '-' }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono font-bold text-gray-600">
                                    {{ $sp->starting_point }} pts
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono font-black text-rose-600">
                                    -{{ $sp->points_deducted }} pts
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-xs font-black border {{ $badgeStyle }}">
                                        {{ $sp->remaining_point }} Pts
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-right">
                                    <a href="{{ route('students.show', $s) }}"
                                        class="px-3 py-1.5 rounded-xl bg-purple-50 text-purple-700 hover:bg-purple-100 font-bold text-xs transition-colors">
                                        Profil Siswa &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-xs font-bold text-gray-400">
                                    Tidak ada siswa yang berada dalam tahapan pembinaan ini pada tahun pelajaran aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $students->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
