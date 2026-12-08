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
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Program Beasiswa Saya</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Bantuan Pendidikan & Apresiasi Prestasi Siswa
                    </p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-2xl text-xs font-black border border-blue-100">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                <span>{{ $scholarships->total() }} Beasiswa Terdaftar</span>
            </div>
        </div>

        <!-- Metric Card -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-3xl p-5 shadow-sm border border-blue-800/50 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase text-blue-300 tracking-wider block">Total Bantuan Diterima</span>
                    <span class="text-2xl font-black font-mono text-white mt-1 block">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    <span class="text-[10px] font-bold text-blue-200/80 mt-0.5 block">Akumulasi seluruh program beasiswa</span>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/10 text-blue-300 flex items-center justify-center text-2xl font-black shrink-0 border border-white/10">
                    🎓
                </div>
            </div>

            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider block">Program Beasiswa Aktif</span>
                    <span class="text-2xl font-black font-mono text-gray-900 mt-1 block">{{ $scholarships->total() }} Program</span>
                    <span class="text-[10px] font-bold text-emerald-600 mt-0.5 block">&bull; Terverifikasi Kesiswaan</span>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl font-black shrink-0 border border-emerald-100">
                    📜
                </div>
            </div>
        </div>

        <!-- List Beasiswa -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm mb-6">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-4 bg-blue-600 rounded-full"></div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Daftar Bantuan & Beasiswa</h3>
                </div>
            </div>

            @if($scholarships->isEmpty())
                <div class="py-12 text-center">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3 text-blue-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                    </div>
                    <h4 class="text-sm font-black text-gray-900 mb-1">Belum Ada Catatan Beasiswa</h4>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto">
                        Siswa dengan rekam jejak kedisiplinan prima, poin tinggi (&gt; 100 Pts), dan prestasi akademik berkesempatan mendapatkan usulan beasiswa sekolah.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider bg-gray-50/50">
                                <th class="py-3 px-4">PROGRAM BEASISWA</th>
                                <th class="py-3 px-4">JENIS BANTUAN</th>
                                <th class="py-3 px-4">TAHUN PELAJARAN</th>
                                <th class="py-3 px-4">TANGGAL DITERIMA</th>
                                <th class="py-3 px-4">NO. REFERENSI / SK</th>
                                <th class="py-3 px-4 text-right">NOMINAL</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($scholarships as $sc)
                                <tr class="hover:bg-blue-50/40 transition-colors">
                                    <td class="py-3.5 px-4">
                                        <p class="font-black text-gray-900 text-xs">{{ $sc->scholarship?->name ?? 'Beasiswa Siswa' }}</p>
                                        <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $sc->scholarship?->category ?? 'Bantuan Pemerintah / Sekolah' }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black bg-blue-50 text-blue-800 border border-blue-200">
                                            {{ ucfirst($sc->assistance_type ?? 'Tunai') }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-xs font-bold text-gray-700">{{ $sc->academicYear?->year_label ?? '-' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-xs font-bold text-gray-700">{{ $sc->received_date ? $sc->received_date->format('d M Y') : '-' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="font-mono text-xs font-bold text-gray-500">{{ $sc->reference_number ?: '-' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <span class="font-black font-mono text-emerald-700 text-xs">
                                            Rp {{ number_format($sc->amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100">
                    {{ $scholarships->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

