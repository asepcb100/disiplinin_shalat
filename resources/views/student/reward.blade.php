<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center justify-between gap-4 mb-5">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-emerald-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Reward & Prestasi Saya</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Apresiasi Karakter Positif &bull; Positive Reinforcement
                    </p>
                </div>
            </div>

            <a href="{{ route('student-rewards.leaderboard') }}" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-md shadow-amber-500/20 shrink-0">
                <span>🏆</span>
                <span>Leaderboard Siswa</span>
            </a>
        </div>

        <!-- 3 Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <!-- Total Poin Reward -->
            <div class="bg-white rounded-3xl p-5 border border-emerald-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black text-xl shrink-0">
                    <span>🌟</span>
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase text-emerald-700 tracking-wider block">Poin Reward Saya</span>
                    <span class="text-2xl font-black font-mono text-emerald-600 mt-0.5 block">+{{ number_format($totalRewardPoints) }} Pts</span>
                    <span class="text-[10px] font-semibold text-gray-400">Total akumulasi reward</span>
                </div>
            </div>

            <!-- Total Poin Berjalan -->
            <div class="bg-white rounded-3xl p-5 border border-purple-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-black text-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase text-purple-700 tracking-wider block">Total Poin Berjalan</span>
                    <span class="text-2xl font-black font-mono text-purple-900 mt-0.5 block">{{ $studentPoint?->remaining_point ?? 100 }} Pts</span>
                    <span class="text-[10px] font-semibold text-gray-400">Modal 100 + Reward - Sanksi</span>
                </div>
            </div>

            <!-- Posisi Peringkat -->
            <div class="bg-white rounded-3xl p-5 border border-amber-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-black text-xl shrink-0">
                    <span>🥇</span>
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase text-amber-700 tracking-wider block">Peringkat Sekolah</span>
                    <span class="text-2xl font-black font-mono text-amber-900 mt-0.5 block">#{{ $myRank }}</span>
                    <span class="text-[10px] font-semibold text-gray-400">Dari seluruh siswa</span>
                </div>
            </div>
        </div>

        <!-- Table Riwayat Reward -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm mb-6">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-4 bg-emerald-500 rounded-full"></div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Riwayat Apresiasi & Prestasi</h3>
                </div>
                <span class="text-xs font-bold text-gray-400">{{ $rewards->total() }} Catatan</span>
            </div>

            @if($rewards->isEmpty())
                <div class="py-12 text-center">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-3 text-emerald-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </div>
                    <h4 class="text-sm font-black text-gray-900 mb-1">Belum Ada Reward Tercatat</h4>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto">
                        Tingkatkan kedisiplinan, hadir tepat waktu via RFID/GPS, dan ikuti kegiatan lomba untuk mengumpulkan poin reward!
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider bg-gray-50/50">
                                <th class="py-3 px-4">TANGGAL</th>
                                <th class="py-3 px-4">KATEGORI REWARD</th>
                                <th class="py-3 px-4">KETERANGAN & PRESTASI</th>
                                <th class="py-3 px-4">PEMBERI REWARD</th>
                                <th class="py-3 px-4 text-right">POIN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($rewards as $r)
                                <tr class="hover:bg-emerald-50/40 transition-colors">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="font-black text-gray-900 block">{{ $r->date ? $r->date->format('d M Y') : '-' }}</span>
                                        <span class="text-[10px] font-semibold text-gray-400">{{ $r->created_at->format('H:i') }} WIB</span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-black bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <span>🌟</span>
                                            <span>{{ $r->category?->name ?? 'Reward Karakter' }}</span>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 max-w-md">
                                        <p class="font-bold text-gray-800 text-xs">{{ $r->notes ?: 'Apresiasi perilaku positif & keteladanan siswa.' }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-gray-600">{{ $r->awardedBy?->name ?? 'Sistem Otomatis' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black bg-emerald-100 text-emerald-900 border border-emerald-300 font-mono">
                                            +{{ $r->point_awarded }} Pts
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100">
                    {{ $rewards->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

