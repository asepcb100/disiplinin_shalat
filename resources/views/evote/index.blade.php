<x-app-layout>
    <div class="p-5 pt-4" x-data="evote()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">E-Vote OSIS</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Pemilihan Ketua &amp; Wakil Ketua OSIS</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-2xl flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-2xl flex items-center gap-3">
                <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="font-bold text-sm">{{ session('error') }}</span>
            </div>
        @endif

        @if (!$period)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-violet-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-base font-black text-gray-900">Belum ada pemilihan aktif</h3>
                <p class="text-sm text-gray-500 font-bold mt-1">Admin belum mengaktifkan periode pemilihan OSIS.</p>
            </div>
        @elseif ($alreadyVoted)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-base font-black text-gray-900">Terima kasih! Suara Anda sudah tercatat</h3>
                <p class="text-sm text-gray-500 font-bold mt-1">Anda telah memberikan suara pada pemilihan ini.</p>
                @php
                    $myVote = $period->votes()->where('voter_id', auth()->id())->first();
                    $myCandidate = $myVote ? $period->candidates->firstWhere('id', $myVote->candidate_id) : null;
                @endphp
                @if ($myCandidate)
                    <div class="mt-6 inline-flex items-center gap-3 bg-violet-50 border border-violet-100 rounded-2xl px-6 py-4">
                        <div class="w-10 h-10 rounded-xl bg-violet-600 text-white font-black flex items-center justify-center">{{ $myCandidate->candidate_number }}</div>
                        <div class="text-left">
                            <p class="text-sm font-black text-gray-900">{{ $myCandidate->chairman_name }} <span class="text-gray-400">&amp;</span> {{ $myCandidate->vice_chairman_name }}</p>
                        </div>
                    </div>
                @endif
            </div>
        @elseif ($period->status !== 'ongoing')
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-base font-black text-gray-900">Pemilihan belum dimulai / sudah selesai</h3>
                <p class="text-sm text-gray-500 font-bold mt-1">{{ $period->status === 'draft' || $period->status === 'scheduled' ? 'Pemilihan akan berlangsung pada ' . $period->start_datetime->format('d M Y, H:i') : 'Pemilihan telah ditutup.' }}</p>
            </div>
        @else
            <!-- Info Pelaksanaan -->
            <div class="bg-[#0F4C5C] rounded-3xl p-5 text-white mb-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-white/10 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black">{{ $period->title }}</h3>
                            <p class="text-[11px] font-bold text-teal-300 mt-0.5">{{ $period->start_datetime->format('d M Y H:i') }} — {{ $period->end_datetime->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-teal-300 uppercase tracking-wider">Berakhir dalam</p>
                        <p class="text-lg font-black" x-text="countdown"></p>
                    </div>
                </div>
            </div>

            <!-- Pilih Paslon -->
            <div class="flex items-center justify-between mb-4 px-1">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-violet-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Pilih Pasangan Calon</h3>
                </div>
            </div>

            <form id="vote-form" action="{{ route('evote.store') }}" method="POST">
                @csrf
                <input type="hidden" name="period_id" value="{{ $period->id }}">
                <input type="hidden" name="candidate_id" x-model="selectedCandidate">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    @foreach ($period->candidates as $candidate)
                        <button type="button" @click="selectedCandidate = '{{ $candidate->id }}'"
                            class="text-left group relative bg-white rounded-3xl shadow-sm border-2 p-5 transition-all {{ old('candidate_id') === $candidate->id ? 'border-violet-500 bg-violet-50/50' : 'border-gray-100 hover:border-violet-300' }}">
                            <div x-show="selectedCandidate === '{{ $candidate->id }}'" class="absolute top-4 right-4 w-8 h-8 bg-violet-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-violet-500/40">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>

                            @if ($candidate->pair_photo_url || $candidate->chairman_photo_url || $candidate->vice_chairman_photo_url)
                                <div class="mb-4 relative overflow-hidden rounded-2xl bg-gradient-to-br from-violet-500/10 to-emerald-500/10 border border-gray-100 flex items-center justify-center">
                                    @if ($candidate->pair_photo_url)
                                        <img src="{{ $candidate->pair_photo_url }}" alt="Paslon {{ $candidate->candidate_number }}" class="w-full h-40 object-contain">
                                    @else
                                        <div class="flex items-center justify-center gap-3 p-4">
                                            @if ($candidate->chairman_photo_url)
                                                <div class="text-center">
                                                    <img src="{{ $candidate->chairman_photo_url }}" alt="Calon Ketua" class="w-24 h-32 object-cover rounded-2xl shadow-md border-2 border-white">
                                                    <p class="text-[9px] font-black text-gray-400 mt-1">KETUA</p>
                                                </div>
                                            @endif
                                            <span class="text-violet-400 font-black text-lg">&amp;</span>
                                            @if ($candidate->vice_chairman_photo_url)
                                                <div class="text-center">
                                                    <img src="{{ $candidate->vice_chairman_photo_url }}" alt="Calon Wakil Ketua" class="w-24 h-32 object-cover rounded-2xl shadow-md border-2 border-white">
                                                    <p class="text-[9px] font-black text-gray-400 mt-1">WAKIL</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 bg-violet-600 text-white font-black text-lg shadow-lg shadow-violet-500/30">
                                    {{ $candidate->candidate_number }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-black text-gray-900 truncate">{{ $candidate->chairman_name }}</h4>
                                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mt-0.5">Calon Ketua</p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h4 class="text-sm font-black text-gray-900">{{ $candidate->vice_chairman_name }}</h4>
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mt-0.5">Calon Wakil Ketua</p>
                            </div>

                            <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Visi</p>
                                <p class="text-xs font-bold text-gray-700 leading-relaxed line-clamp-3">{{ $candidate->vision }}</p>
                            </div>

                            @if ($candidate->programs->isNotEmpty())
                                <div class="mt-4">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Program Unggulan</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($candidate->programs as $program)
                                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-violet-50 text-violet-700">{{ $program->title }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>

                <button type="button" @click="openModal = true" :disabled="!selectedCandidate"
                    :class="selectedCandidate ? 'bg-violet-600 hover:bg-violet-700 shadow-lg shadow-violet-500/40' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                    class="w-full flex items-center justify-center gap-2.5 text-white font-black py-4 px-8 rounded-3xl transition-all text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Kirim Suara
                </button>
            </form>

            <!-- Modal Konfirmasi -->
            <div x-show="openModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" @click="openModal = false"></div>
                <div class="relative bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <div class="p-6">
                        <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-black text-gray-900 text-center">Konfirmasi Pilihan</h3>
                        <p class="text-sm text-gray-500 font-bold text-center mt-1">Apakah Anda yakin dengan pilihan berikut? Suara tidak dapat diubah setelah dikirim.</p>
                        <template x-if="selectedCandidate">
                            <div class="mt-5 bg-gray-50 rounded-2xl p-4 border border-gray-100 text-center">
                                <div class="text-3xl font-black text-violet-600" x-text="selectedNumber"></div>
                                <p class="text-sm font-black text-gray-900 mt-1" x-text="selectedName"></p>
                            </div>
                        </template>
                        <div class="mt-6 flex gap-3">
                            <button type="button" @click="openModal = false" class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">Batal</button>
                            <button type="button" @click="submitVote()" class="flex-1 py-3.5 bg-violet-600 text-white rounded-xl text-sm font-black hover:bg-violet-700 transition-colors shadow-lg shadow-violet-500/30">Ya, Kirim Suara</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <script>
        function evote() {
            return {
                selectedCandidate: '{{ old('candidate_id') }}',
                openModal: false,
                countdown: '--:--:--',
                endDatetime: @json($period?->end_datetime?->toIso8601String() ?? null),
                candidates: @json($period ? $period->candidates->map(fn ($c) => ['id' => $c->id, 'number' => $c->candidate_number, 'name' => $c->chairman_name . ' & ' . $c->vice_chairman_name])->all() : []),
                get selectedNumber() {
                    const c = this.candidates.find(c => c.id === this.selectedCandidate);
                    return c ? c.number : '';
                },
                get selectedName() {
                    const c = this.candidates.find(c => c.id === this.selectedCandidate);
                    return c ? c.name : '';
                },
                init() {
                    if (this.endDatetime) {
                        this.updateCountdown();
                        setInterval(() => this.updateCountdown(), 1000);
                    }
                },
                updateCountdown() {
                    const diff = new Date(this.endDatetime).getTime() - Date.now();
                    if (diff <= 0) { this.countdown = '00:00:00'; return; }
                    const h = Math.floor(diff / 3600000);
                    const m = Math.floor((diff % 3600000) / 60000);
                    const s = Math.floor((diff % 60000) / 1000);
                    this.countdown = [h, m, s].map(v => String(v).padStart(2, '0')).join(':');
                },
                submitVote() {
                    document.getElementById('vote-form').submit();
                }
            }
        }
    </script>
</x-app-layout>
