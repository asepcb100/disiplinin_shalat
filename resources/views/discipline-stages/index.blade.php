<x-app-layout>
    <div class="p-5 pt-4">

        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">Tahapan Kategori Pembinaan</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Konfigurasi Rentang Poin (Modal 100 Pts), Pihak Pembina & Rekomendasi SOP Sanksi
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('discipline-stages.create') }}"
                    class="px-4 py-2.5 bg-[#057a55] hover:bg-[#046c4e] text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm shadow-[#057a55]/20">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Tahapan</span>
                </a>
            </div>
        </div>

        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm animate__animated animate__fadeIn">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm animate__animated animate__fadeIn">
                <div class="w-7 h-7 bg-red-100 rounded-xl flex items-center justify-center shrink-0 text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Info Banner: 100-Point Rule Explanation --}}
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-3xl p-5 mb-6 shadow-sm relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-white/10 text-emerald-400 flex items-center justify-center font-black shrink-0 border border-white/10 mt-0.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-base sm:text-lg font-black tracking-tight">Aturan Dasar Sistem 100 Poin Kedisiplinan</h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                TA {{ $activeYear->year_label ?? 'Aktif' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-300 mt-1 max-w-2xl leading-relaxed">
                            Setiap siswa mendapat modal awal <strong>100 Poin</strong> tiap tahun pelajaran. Setiap pelanggaran yang dicatat otomatis memotong sisa poin: <code class="bg-white/10 px-1.5 py-0.5 rounded text-emerald-300 font-mono">sisa_poin = 100 - akumulasi_potongan</code>. Kategori pembinaan ditentukan secara berjenjang berdasarkan akumulasi potongan tersebut hingga mencapai batas kritis/minus.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="bg-white/10 rounded-2xl px-4 py-2.5 border border-white/10 text-center">
                        <span class="text-[10px] font-bold text-slate-300 uppercase block">Total Siswa Terdata</span>
                        <span class="text-xl font-black font-mono text-emerald-300">{{ number_format($totalStudentsWithPoints) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4 Stages Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach($stages as $stage)
                @php
                    $count = $studentCounts[$stage->stage_code] ?? 0;
                    $badgeTheme = match($stage->badge_color) {
                        'emerald' => [
                            'bg' => 'bg-emerald-50/90', 'border' => 'border-emerald-200', 'badge' => 'bg-emerald-100 text-emerald-800', 
                            'icon_bg' => 'bg-emerald-500/10 text-emerald-700', 'btn' => 'text-emerald-700 hover:text-emerald-900',
                            'header' => 'text-emerald-950', 'accent' => 'bg-emerald-500'
                        ],
                        'amber' => [
                            'bg' => 'bg-amber-50/90', 'border' => 'border-amber-200', 'badge' => 'bg-amber-100 text-amber-800', 
                            'icon_bg' => 'bg-amber-500/10 text-amber-700', 'btn' => 'text-amber-700 hover:text-amber-900',
                            'header' => 'text-amber-950', 'accent' => 'bg-amber-500'
                        ],
                        'rose' => [
                            'bg' => 'bg-rose-50/90', 'border' => 'border-rose-200', 'badge' => 'bg-rose-100 text-rose-800', 
                            'icon_bg' => 'bg-rose-500/10 text-rose-700', 'btn' => 'text-rose-700 hover:text-rose-900',
                            'header' => 'text-rose-950', 'accent' => 'bg-rose-500'
                        ],
                        'purple' => [
                            'bg' => 'bg-purple-50/90', 'border' => 'border-purple-200', 'badge' => 'bg-purple-100 text-purple-800', 
                            'icon_bg' => 'bg-purple-500/10 text-purple-700', 'btn' => 'text-purple-700 hover:text-purple-900',
                            'header' => 'text-purple-950', 'accent' => 'bg-purple-500'
                        ],
                        default => [
                            'bg' => 'bg-slate-50', 'border' => 'border-slate-200', 'badge' => 'bg-slate-100 text-slate-800', 
                            'icon_bg' => 'bg-slate-500/10 text-slate-700', 'btn' => 'text-slate-700 hover:text-slate-900',
                            'header' => 'text-slate-950', 'accent' => 'bg-slate-500'
                        ],
                    };
                @endphp
                <div class="{{ $badgeTheme['bg'] }} border {{ $badgeTheme['border'] }} rounded-3xl p-5 flex flex-col justify-between shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                    <div>
                        {{-- Top Header --}}
                        <div class="flex items-center justify-between mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badgeTheme['badge'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $badgeTheme['accent'] }}"></span>
                                <span>Urutan {{ $stage->order }}</span>
                            </span>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('discipline-stages.edit', $stage) }}" class="p-1.5 rounded-xl text-gray-500 hover:text-purple-600 hover:bg-white transition-colors" title="Edit Tahapan">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                            </div>
                        </div>

                        {{-- Title & Points --}}
                        <h4 class="text-base font-black {{ $badgeTheme['header'] }} tracking-tight leading-snug mb-1">
                            {{ $stage->name }}
                        </h4>
                        <div class="flex items-baseline gap-1.5 mb-3 font-mono">
                            <span class="text-xl font-black {{ $badgeTheme['header'] }}">
                                {{ $stage->min_points }} - {{ $stage->max_points ? $stage->max_points.' Pts' : 'dst (Kritis)' }}
                            </span>
                            <span class="text-[10px] font-bold text-gray-500">potongan</span>
                        </div>

                        {{-- Calculation Note --}}
                        <div class="bg-white/80 rounded-2xl p-3 border border-white space-y-2 mb-3">
                            <div>
                                <span class="text-[9.5px] font-black uppercase text-gray-400 block tracking-wider">Sisa Poin Siswa</span>
                                <span class="text-xs font-black text-gray-800">
                                    @if($stage->max_points)
                                        {{ 100 - $stage->max_points }} s.d. {{ 100 - $stage->min_points }} Pts
                                    @else
                                        &le; 0 Pts (Bisa minus / Kritis)
                                    @endif
                                </span>
                            </div>

                            <div>
                                <span class="text-[9.5px] font-black uppercase text-gray-400 block tracking-wider">Pihak Pembina</span>
                                <span class="text-xs font-bold text-gray-700 leading-tight block">{{ $stage->handler_role }}</span>
                            </div>

                            <div>
                                <span class="text-[9.5px] font-black uppercase text-gray-400 block tracking-wider">Rekomendasi Sanksi</span>
                                <span class="text-xs font-extrabold text-gray-800 leading-tight block">{{ $stage->sanction_recommendation ?? '-' }}</span>
                            </div>
                        </div>

                        {{-- Counseling Action Snippet --}}
                        <p class="text-[11px] font-medium text-gray-600 line-clamp-3 leading-relaxed mb-4">
                            {{ $stage->counseling_action }}
                        </p>
                    </div>

                    {{-- Bottom Link to Students --}}
                    <div class="pt-3 border-t border-black/5 flex items-center justify-between">
                        <span class="text-xs font-black {{ $badgeTheme['header'] }}">
                            {{ $count }} <span class="text-[10px] font-normal opacity-80">siswa saat ini</span>
                        </span>
                        <a href="{{ route('discipline-stages.show', $stage) }}" class="text-xs font-black {{ $badgeTheme['btn'] }} flex items-center gap-1 transition-colors">
                            <span>Detail Siswa</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Complete Stages Table --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">Tabel Konfigurasi & SOP Pembinaan</h3>
                        <p class="text-[11px] font-bold text-gray-400">Parameter acuan sistem saat siswa menerima akumulasi poin pelanggaran</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto p-4 pt-0">
                <table class="w-full text-left text-xs min-w-[760px]">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                            <th class="py-3 px-3 w-12 text-center">Urutan</th>
                            <th class="py-3 px-3">Kode & Nama Tahapan</th>
                            <th class="py-3 px-3 text-center">Rentang Poin Potongan</th>
                            <th class="py-3 px-3 text-center">Rentang Sisa Poin</th>
                            <th class="py-3 px-3">Pihak Pembina</th>
                            <th class="py-3 px-3">Tindakan Pembinaan & Sanksi</th>
                            <th class="py-3 px-3 text-center">Siswa Aktif</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($stages as $stage)
                            @php
                                $count = $studentCounts[$stage->stage_code] ?? 0;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-3 text-center font-bold text-gray-400">
                                    {{ $stage->order }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full"
                                              style="background-color: {{ $stage->badge_color === 'emerald' ? '#10b981' : ($stage->badge_color === 'amber' ? '#f59e0b' : ($stage->badge_color === 'rose' ? '#f43f5e' : '#9333ea')) }};"></span>
                                        <span class="font-extrabold text-gray-900 text-xs">{{ $stage->name }}</span>
                                    </div>
                                    <span class="text-[10px] font-mono text-gray-400 pl-4">{{ $stage->stage_code }}</span>
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono font-black text-gray-900">
                                    {{ $stage->min_points }} &ndash; {{ $stage->max_points ? $stage->max_points.' pts' : 'dst' }}
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono font-bold text-gray-600">
                                    @if($stage->max_points)
                                        {{ 100 - $stage->max_points }} &ndash; {{ 100 - $stage->min_points }} pts
                                    @else
                                        &le; 0 pts (Minus)
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 font-semibold text-gray-700">
                                    {{ $stage->handler_role }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <p class="font-bold text-gray-900 text-[11px] mb-0.5">{{ $stage->sanction_recommendation ?? '-' }}</p>
                                    <p class="text-[10.5px] text-gray-500 line-clamp-2">{{ $stage->counseling_action }}</p>
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <a href="{{ route('discipline-stages.show', $stage) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-xs font-black bg-slate-100 hover:bg-slate-200 text-slate-800 transition-colors">
                                        <span>{{ $count }}</span>
                                        <span class="text-[10px] text-gray-400 font-normal">Siswa</span>
                                    </a>
                                </td>
                                <td class="py-3.5 px-3 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('discipline-stages.edit', $stage) }}" class="px-2.5 py-1.5 rounded-xl bg-purple-50 text-purple-700 hover:bg-purple-100 font-bold text-xs transition-colors">
                                            Edit
                                        </a>
                                        <a href="{{ route('discipline-stages.show', $stage) }}" class="px-2.5 py-1.5 rounded-xl bg-gray-50 text-gray-700 hover:bg-gray-100 font-bold text-xs transition-colors">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
