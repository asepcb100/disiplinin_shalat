<x-app-layout>
    <div class="p-5 pt-4">

        <div class="flex items-center gap-4 mb-6">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Riwayat Pemilihan</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Arsip Periode &amp; Hasil E-Vote OSIS</p>
            </div>
        </div>

        @forelse ($history as $period)
            @php
                $statusBadge = [
                    'draft' => ['Draft', 'bg-gray-100 text-gray-600'],
                    'scheduled' => ['Terjadwal', 'bg-sky-100 text-sky-700'],
                    'ongoing' => ['Berlangsung', 'bg-green-100 text-green-700'],
                    'closed' => ['Selesai', 'bg-red-100 text-red-600'],
                ];
                $badge = $statusBadge[$period->status] ?? ['-', 'bg-gray-100 text-gray-600'];
            @endphp

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-5">
                <!-- Header Periode -->
                <div class="p-5 pb-4 border-b border-gray-50 flex items-center justify-between gap-3 flex-wrap">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-black px-2.5 py-1 rounded-xl {{ $badge[1] }}">{{ $badge[0] }}</span>
                            @if ($period->is_active)
                                <span class="text-[10px] font-black px-2 py-1 rounded-lg bg-violet-600 text-white">AKTIF</span>
                            @endif
                        </div>
                        <h3 class="text-base font-black text-gray-900 mt-2 tracking-tight">{{ $period->title }}</h3>
                        <p class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $period->start_datetime?->format('d M Y H:i') }} — {{ $period->end_datetime?->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total Suara</p>
                        <p class="text-2xl font-black text-gray-900">{{ $period->result_total_votes }}</p>
                        <p class="text-[11px] font-bold text-gray-400">{{ $period->candidates->count() }} paslon</p>
                    </div>
                </div>

                <div class="p-5">
                    @if ($period->result_candidates->isEmpty())
                        <p class="text-sm font-bold text-gray-400 text-center py-4">Belum ada pasangan calon pada periode ini.</p>
                    @elseif ($period->result_total_votes === 0)
                        <p class="text-sm font-bold text-gray-400 text-center py-4">Belum ada suara yang masuk pada periode ini.</p>
                    @else
                        <!-- Pemenang -->
                        @if ($period->result_winner)
                            <div class="mb-4 flex items-center gap-3 bg-amber-50 border border-amber-100 rounded-2xl px-4 py-3">
                                <div class="w-9 h-9 rounded-xl bg-yellow-500 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[10px] font-black text-amber-600 uppercase tracking-wider">Pemenang</p>
                                    <p class="text-sm font-black text-gray-900 truncate">{{ $period->result_winner->chairman_name }} <span class="text-gray-400">&amp;</span> {{ $period->result_winner->vice_chairman_name }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-lg font-black text-amber-600">{{ $period->result_winner->total_votes }} <span class="text-xs text-gray-400 font-bold">({{ $period->result_winner->percentage }}%)</span></p>
                                </div>
                            </div>
                        @endif

                        <!-- Daftar Paslon -->
                        <div class="space-y-3">
                            @foreach ($period->result_candidates as $candidate)
                                @php $isWinner = $period->result_winner && $candidate->id === $period->result_winner->id; @endphp
                                <div class="flex items-center gap-3 bg-gray-50/50 border border-gray-100 rounded-2xl p-3 {{ $isWinner ? 'border-amber-200 bg-amber-50/40' : '' }}">
                                    @if ($candidate->pair_photo_url || $candidate->chairman_photo_url)
                                        <img src="{{ $candidate->pair_photo_url ?? $candidate->chairman_photo_url }}" alt="Paslon {{ $candidate->candidate_number }}" class="w-10 h-12 object-cover rounded-lg border border-white shadow-sm shrink-0">
                                    @endif
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 text-white font-black text-xs {{ $isWinner ? 'bg-amber-500' : 'bg-violet-600' }}">
                                        {{ $candidate->candidate_number }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-black text-gray-800 truncate">{{ $candidate->chairman_name }} <span class="text-gray-400">&amp;</span> {{ $candidate->vice_chairman_name }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-sm font-black {{ $isWinner ? 'text-amber-600' : 'text-violet-600' }}">{{ $candidate->total_votes }}</p>
                                        <p class="text-[10px] font-bold text-gray-400">{{ $candidate->percentage }}%</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-violet-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-base font-black text-gray-900">Belum ada riwayat pemilihan</h3>
                <p class="text-sm text-gray-500 font-bold mt-1">Belum ada periode pemilihan yang tercatat.</p>
            </div>
        @endforelse

    </div>
</x-app-layout>
