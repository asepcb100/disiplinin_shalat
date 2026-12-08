<x-app-layout>
    <div class="p-5 pt-4">

        <div class="flex items-center gap-4 mb-6">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Rekapitulasi Suara</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Hasil Pemilihan OSIS</p>
            </div>
        </div>

        <!-- Pilih Periode -->
        <form method="GET" class="mb-6 bg-white rounded-3xl shadow-sm border border-gray-100 p-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <label class="text-sm font-black text-gray-700 sm:w-40 sm:shrink-0 sm:pt-2">Periode</label>
            <select name="period" onchange="this.form.submit()" class="flex-1 rounded-2xl border-0 ring-1 ring-gray-200 focus:ring-2 focus:ring-violet-500 text-sm font-bold text-gray-700 px-4 py-3 bg-gray-50">
                @foreach ($periods as $p)
                    <option value="{{ $p->id }}" @selected(old('period', $period?->id) === $p->id)>
                        {{ $p->title }} ({{ $p->status }})
                    </option>
                @endforeach
            </select>
        </form>

        @if (!$period)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <h3 class="text-base font-black text-gray-900">Belum ada periode pemilihan</h3>
                <p class="text-sm text-gray-500 font-bold mt-1">Buat periode pemilihan terlebih dahulu untuk melihat hasil suara.</p>
            </div>
        @else
            <!-- Statistik Utama -->
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total Suara</p>
                    <p class="text-3xl font-black text-gray-900 mt-2">{{ $totalVotes }}</p>
                    <p class="text-[11px] font-bold text-gray-400 mt-1">suara masuk</p>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Kandidat</p>
                    <p class="text-3xl font-black text-gray-900 mt-2">{{ $candidates->count() }}</p>
                    <p class="text-[11px] font-bold text-gray-400 mt-1">pasangan calon</p>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Periode Aktif</p>
                    <p class="text-3xl font-black {{ $period->is_active ? 'text-emerald-600' : 'text-gray-900' }} mt-2">{{ $period->is_active ? 'Ya' : 'Tidak' }}</p>
                    <p class="text-[11px] font-bold text-gray-400 mt-1">{{ $period->status }}</p>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Status</p>
                    <p class="text-3xl font-black text-gray-900 mt-2 capitalize">{{ str_replace('_', ' ', $period->status) }}</p>
                    <p class="text-[11px] font-bold text-gray-400 mt-1">{{ $period->start_datetime?->format('d M Y') }} — {{ $period->end_datetime?->format('d M Y') }}</p>
                </div>
            </div>

            <!-- Pemenang -->
            @if ($winner)
                <div class="mb-6 relative overflow-hidden bg-gradient-to-br from-[#0F4C5C] to-[#0d3f4d] rounded-3xl p-6 text-white shadow-lg">
                    <div class="absolute -right-8 -top-8 w-48 h-48 rounded-full bg-white/5"></div>
                    <div class="relative flex items-center gap-4 flex-wrap">
                        @if ($winner->pair_photo_url)
                            <img src="{{ $winner->pair_photo_url }}" alt="Pemenang" class="w-20 h-24 object-cover rounded-2xl border-2 border-white/20 shadow-lg shrink-0">
                        @elseif ($winner->chairman_photo_url)
                            <img src="{{ $winner->chairman_photo_url }}" alt="Pemenang" class="w-20 h-24 object-cover rounded-2xl border-2 border-white/20 shadow-lg shrink-0">
                        @else
                            <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center border border-white/10 shrink-0">
                                <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            </div>
                        @endif
                        <div class="flex-1">
                            <p class="text-[10px] font-black text-teal-300 uppercase tracking-wider">Pemenang Sementara</p>
                            <h3 class="text-xl font-black mt-1">{{ $winner->chairman_name }} <span class="text-teal-200">&amp;</span> {{ $winner->vice_chairman_name }}</h3>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black text-teal-300 uppercase tracking-wider">Perolehan Suara</p>
                            <p class="text-3xl font-black mt-1">{{ $winner->total_votes }} <span class="text-sm text-teal-200 font-bold">({{ $winner->percentage }}%)</span></p>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-6 bg-white rounded-3xl shadow-sm border border-gray-100 p-6 text-center text-sm font-bold text-gray-500">
                    Belum ada suara yang masuk untuk periode ini.
                </div>
            @endif

            <!-- Kartu Perolehan Suara per Paslon -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 mb-6">
                <h3 class="text-sm font-black text-gray-900 tracking-tight mb-5">Perolehan Suara per Paslon</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($candidates as $candidate)
                        @php $isTop = $winner && $candidate->id === $winner->id; @endphp
                        <div class="bg-gray-50/50 rounded-3xl border p-5 {{ $isTop ? 'border-emerald-300 bg-emerald-50/40' : 'border-gray-100' }}">
                            <div class="flex items-center gap-4 mb-4">
                                @if ($candidate->pair_photo_url)
                                    <img src="{{ $candidate->pair_photo_url }}" alt="Paslon {{ $candidate->candidate_number }}" class="w-16 h-20 object-cover rounded-2xl border-2 border-white shadow-md shrink-0">
                                @elseif ($candidate->chairman_photo_url)
                                    <img src="{{ $candidate->chairman_photo_url }}" alt="Paslon {{ $candidate->candidate_number }}" class="w-16 h-20 object-cover rounded-2xl border-2 border-white shadow-md shrink-0">
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 text-white font-black text-xs {{ $isTop ? 'bg-emerald-500' : 'bg-violet-600' }}">{{ $candidate->candidate_number }}</span>
                                        @if ($isTop)
                                            <span class="text-[10px] font-black text-emerald-600 uppercase tracking-wider">Pemenang</span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-black text-gray-900 mt-1.5 truncate">{{ $candidate->chairman_name }} <span class="text-gray-400">&amp;</span> {{ $candidate->vice_chairman_name }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-lg font-black {{ $isTop ? 'text-emerald-600' : 'text-violet-600' }}">{{ $candidate->total_votes }}</span>
                                    <span class="block text-[11px] font-bold text-gray-400">{{ $candidate->percentage }}%</span>
                                </div>
                            </div>
                            <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $isTop ? 'bg-gradient-to-r from-emerald-400 to-emerald-600' : 'bg-gradient-to-r from-violet-400 to-violet-600' }}"
                                    style="width: {{ max($candidate->percentage, 2) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Breakdown per Peran -->
            @if ($votesByRole->isNotEmpty())
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-black text-gray-900 tracking-tight mb-5">Partisipasi Berdasarkan Peran</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                    <th class="pb-3">Peran</th>
                                    <th class="pb-3 text-right">Jumlah Suara</th>
                                    <th class="pb-3 text-right">Persentase</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($votesByRole as $rb)
                                    <tr>
                                        <td class="py-3 font-black text-gray-800 capitalize">{{ $rb->voter_role }}</td>
                                        <td class="py-3 text-right font-black text-gray-900">{{ $rb->total }}</td>
                                        <td class="py-3 text-right font-bold text-gray-500">{{ $totalVotes > 0 ? round(($rb->total / $totalVotes) * 100, 1) : 0 }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endif

    </div>
</x-app-layout>
