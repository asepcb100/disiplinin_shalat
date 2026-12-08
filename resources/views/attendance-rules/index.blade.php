<x-app-layout>
<div class="px-4 md:px-6 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-black text-gray-800 tracking-tight">Pengaturan Absensi</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Kelola batas waktu absensi dan toleransi keterlambatan per hari.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3">
            <i class="fas fa-check-circle text-emerald-500"></i>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('attendance-rules.store') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 24px; align-items: flex-start;">

            {{-- KOLOM KIRI: FORM --}}
            <div style="flex: 1; min-width: 0;" x-data="{ activeTab: 'full' }">

                <!-- TABS -->
                <div class="flex gap-2 mb-4">
                    <button type="button" @click="activeTab = 'full'" :class="{'bg-[#136F7A] text-white': activeTab === 'full', 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50': activeTab !== 'full'}" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm">
                        Full Day
                    </button>
                    <button type="button" @click="activeTab = 'pagi'" :class="{'bg-[#136F7A] text-white': activeTab === 'pagi', 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50': activeTab !== 'pagi'}" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm">
                        Shift Pagi
                    </button>
                    <button type="button" @click="activeTab = 'sore'" :class="{'bg-[#136F7A] text-white': activeTab === 'sore', 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50': activeTab !== 'sore'}" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm">
                        Shift Sore
                    </button>
                </div>

                @foreach($shifts as $shiftName)
                <div x-show="activeTab === '{{ $shiftName }}'" style="display: none;" x-transition.opacity>
                    {{-- Header kolom --}}
                    <div class="bg-[#136F7A] text-white rounded-t-2xl px-5 py-3 grid gap-2" style="grid-template-columns: 80px 1fr 1fr 70px 1fr 1fr;">
                        <div class="text-xs font-bold uppercase tracking-wider">Hari &amp; Efektif</div>
                        <div class="text-xs font-bold uppercase tracking-wider">Mulai Masuk</div>
                        <div class="text-xs font-bold uppercase tracking-wider text-red-200">Batas Telat</div>
                        <div class="text-xs font-bold uppercase tracking-wider text-orange-200">Toleransi</div>
                        <div class="text-xs font-bold uppercase tracking-wider">Mulai Pulang</div>
                        <div class="text-xs font-bold uppercase tracking-wider">Batas Pulang</div>
                    </div>

                    {{-- Baris setiap hari --}}
                    <div class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-gray-100 divide-y divide-gray-50">
                        @foreach($days as $day)
                            @php $rule = $rulesByShift[$shiftName][$day]; @endphp
                            <div x-data="{ active: {{ $rule->is_active ? 'true' : 'false' }} }" :class="active ? '' : '[&_input:not(.toggle)]:pointer-events-none [&_input:not(.toggle)]:opacity-40'" class="px-5 py-3 grid gap-2 items-center hover:bg-gray-50/50 transition-colors" style="grid-template-columns: 80px 1fr 1fr 70px 1fr 1fr;">

                                {{-- Nama Hari + Toggle Hari Efektif --}}
                                <div>
                                    <div class="font-black text-gray-800 text-sm">{{ $day }}</div>
                                    <div class="flex items-center gap-1.5 mt-1.5 select-none">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="rules[{{ $shiftName }}][{{ $day }}][is_active]" value="1" x-model="active" class="sr-only toggle peer">
                                            <div class="w-9 h-5 bg-gray-300 peer-checked:bg-[#136F7A] rounded-full transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border after:border-gray-300 after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-4"></div>
                                        </label>
                                        <span x-text="active ? 'Aktif' : 'Nonaktif'" :class="active ? 'text-emerald-600' : 'text-red-500'" class="text-[9px] font-black uppercase tracking-wider"></span>
                                    </div>
                                </div>

                                {{-- Mulai Masuk --}}
                                <div>
                                    <input type="time" lang="en-GB"
                                        name="rules[{{ $shiftName }}][{{ $day }}][checkin_start_time]"
                                        value="{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }}"
                                        class="w-full text-xs rounded-lg border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 font-mono font-bold text-gray-700 py-2 px-2">
                                </div>

                                {{-- Batas Telat --}}
                                <div>
                                    <input type="time" lang="en-GB"
                                        name="rules[{{ $shiftName }}][{{ $day }}][late_threshold_time]"
                                        value="{{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}"
                                        class="w-full text-xs rounded-lg border-red-200 bg-red-50 focus:border-red-400 focus:ring-1 focus:ring-red-300/30 font-mono font-bold text-gray-700 py-2 px-2">
                                </div>

                                {{-- Toleransi --}}
                                <div>
                                    <input type="number" min="0"
                                        name="rules[{{ $shiftName }}][{{ $day }}][late_tolerance_minutes]"
                                        value="{{ $rule->late_tolerance_minutes }}"
                                        class="w-full text-xs rounded-lg border-orange-200 bg-orange-50 focus:border-orange-400 focus:ring-1 focus:ring-orange-300/30 font-mono font-bold text-gray-700 py-2 px-2 text-center">
                                </div>

                                {{-- Mulai Pulang --}}
                                <div>
                                    <input type="time" lang="en-GB"
                                        name="rules[{{ $shiftName }}][{{ $day }}][checkout_start_time]"
                                        value="{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }}"
                                        class="w-full text-xs rounded-lg border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 font-mono font-bold text-gray-700 py-2 px-2">
                                </div>

                                {{-- Batas Pulang --}}
                                <div>
                                    <input type="time" lang="en-GB"
                                        name="rules[{{ $shiftName }}][{{ $day }}][checkout_end_time]"
                                        value="{{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}"
                                        class="w-full text-xs rounded-lg border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 font-mono font-bold text-gray-700 py-2 px-2">
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <div class="mt-5">
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#136F7A] hover:bg-teal-800 active:scale-95 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-[#136F7A]/25 transition-all text-sm">
                        <i class="fas fa-save"></i>
                        Simpan Semua Pengaturan
                    </button>
                </div>
            </div>

            {{-- KOLOM KANAN: INFO --}}
            <div style="width: 280px; flex-shrink: 0;">
                <div class="bg-slate-800 rounded-2xl p-5 text-white sticky" style="top: 16px;">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-teal-500/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-info-circle text-teal-400 text-sm"></i>
                        </div>
                        <span class="font-bold text-white text-sm">Panduan Pengisian</span>
                    </div>

                    <div class="space-y-4">
                        <div class="border-l-2 border-emerald-400 pl-3 bg-emerald-900/20 rounded-r-lg py-2 pr-2">
                            <div class="text-xs font-bold text-emerald-300 mb-0.5">Hari Efektif (Toggle)</div>
                            <p class="text-xs text-slate-400 leading-relaxed">Aktifkan hari sebagai hari belajar. Hari <b class="text-red-400">Nonaktif</b> (mis. Sabtu &amp; Minggu) tidak menerima absensi tap &amp; dianggap <b class="text-white">libur</b>.</p>
                        </div>
                        <div class="border-l-2 border-teal-400 pl-3">
                            <div class="text-xs font-bold text-teal-300 mb-0.5">Mulai Masuk</div>
                            <p class="text-xs text-slate-400 leading-relaxed">Jam paling awal sistem mulai menerima tap kartu siswa untuk absen masuk.</p>
                        </div>
                        <div class="border-l-2 border-red-400 pl-3">
                            <div class="text-xs font-bold text-red-300 mb-0.5">Batas Telat</div>
                            <p class="text-xs text-slate-400 leading-relaxed">Jam bel masuk sekolah. Tap setelah jam ini berisiko tercatat <b class="text-white">Terlambat</b>.</p>
                        </div>
                        <div class="border-l-2 border-orange-400 pl-3 bg-orange-900/20 rounded-r-lg py-2 pr-2">
                            <div class="text-xs font-bold text-orange-300 mb-0.5">Toleransi (Menit)</div>
                            <p class="text-xs text-slate-400 leading-relaxed">Keringanan waktu. Contoh: batas telat <b class="text-white">07:15</b>, toleransi <b class="text-white">5</b> menit → siswa tap jam <b class="text-white">07:19</b> tetap dianggap <b class="text-emerald-400">hadir</b>.</p>
                        </div>
                        <div class="border-l-2 border-teal-400 pl-3">
                            <div class="text-xs font-bold text-teal-300 mb-0.5">Mulai Pulang</div>
                            <p class="text-xs text-slate-400 leading-relaxed">Jam paling awal siswa diizinkan tap absen pulang. Mencegah bolos siang.</p>
                        </div>
                        <div class="border-l-2 border-slate-500 pl-3">
                            <div class="text-xs font-bold text-slate-400 mb-0.5">Batas Pulang</div>
                            <p class="text-xs text-slate-400 leading-relaxed">Jam terakhir sistem menerima tap absen pulang siswa.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
</x-app-layout>
