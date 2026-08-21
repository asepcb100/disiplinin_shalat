<x-app-layout>
<div class="p-5 pt-4" x-data="waGateway({ enabled: {{ isset($settings['wa_gateway_enabled']) && $settings['wa_gateway_enabled'] === '1' ? 'true' : 'false' }}, token: '{{ $settings['wa_fonnte_token'] ?? '' }}' })" x-init="init()">

    <!-- Header -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('dashboard') }}"
            class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-teal-600 hover:border-teal-200 transition-colors shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div class="flex-1">
            <h2 class="text-xl font-black text-gray-900 tracking-tight">WhatsApp Gateway</h2>
            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Konfigurasi Notifikasi Otomatis via Fonnte</p>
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

    <form action="{{ route('whatsapp-gateway.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- KOLOM KIRI: Form Utama --}}
            <div class="xl:col-span-2 space-y-5">

                {{-- Card: Status Toggle --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0"
                                :class="enabled ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400'">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.888-.788-1.489-1.761-1.662-2.06-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Status WhatsApp Gateway</h3>
                                <p class="text-[11px] font-bold mt-0.5" :class="enabled ? 'text-green-600' : 'text-gray-400'">
                                    <span x-text="enabled ? 'Aktif — Notifikasi otomatis diaktifkan' : 'Nonaktif — Notifikasi tidak akan dikirim'"></span>
                                </p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" name="wa_gateway_enabled" class="sr-only peer" x-model="enabled" value="1">
                            <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-500 transition-colors"></div>
                        </label>
                    </div>
                </div>

                {{-- Card: Token API --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden" x-show="enabled" x-transition.opacity>
                    <div class="px-5 pt-5 pb-2 border-b border-gray-50">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-teal-100 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Fonnte API Token</h3>
                                <p class="text-[11px] text-gray-500 font-bold">Diperlukan untuk mengirim pesan via Fonnte</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex gap-3 items-stretch">
                            <div class="relative flex-1">
                                <input :type="showToken ? 'text' : 'password'"
                                    name="wa_fonnte_token"
                                    value="{{ old('wa_fonnte_token', $settings['wa_fonnte_token'] ?? '') }}"
                                    placeholder="Masukkan token API Fonnte Anda..."
                                    class="w-full h-full pr-12 pl-4 py-3 text-sm rounded-2xl border border-gray-200 bg-gray-50 text-gray-900 font-mono focus:border-teal-500 focus:ring-2 focus:ring-teal-200 focus:bg-white transition-all">
                                <button type="button" @click="showToken = !showToken"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-700 transition-colors">
                                    <svg x-show="!showToken" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-show="showToken" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                            </div>
                            <button type="button" @click="showModal = true; checkDevice();" class="bg-[#0F4C5C] hover:bg-[#136F7A] text-white px-5 py-3 rounded-2xl text-sm font-black flex items-center gap-2 transition-colors shrink-0 shadow-sm shadow-[#0F4C5C]/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Scan Device
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-500 font-bold mt-2">
                            Dapatkan token di
                            <a href="https://md.fonnte.com/api.php" target="_blank" class="text-teal-600 hover:underline font-black">dashboard Fonnte</a>.
                        </p>
                    </div>
                </div>

                {{-- Card: Template Pesan (Tabs) --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden" x-show="enabled" x-transition.opacity x-data="{ activeTab: 'in' }">
                    <div class="px-5 pt-5 pb-0 border-b border-gray-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Template Pesan</h3>
                                <p class="text-[11px] text-gray-500 font-bold">Atur format pesan yang dikirim ke orang tua</p>
                            </div>
                        </div>

                        {{-- Tabs --}}
                        <div class="flex gap-1.5">
                            <button type="button" @click="activeTab = 'in'"
                                :class="activeTab === 'in'
                                    ? 'bg-green-500 text-white shadow-md shadow-green-500/30'
                                    : 'bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-700'"
                                class="px-4 py-2 text-xs font-black rounded-xl transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full inline-block"
                                    :class="activeTab === 'in' ? 'bg-white' : 'bg-green-500'"></span>
                                Hadir
                            </button>
                            <button type="button" @click="activeTab = 'late'"
                                :class="activeTab === 'late'
                                    ? 'bg-amber-500 text-white shadow-md shadow-amber-500/30'
                                    : 'bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-700'"
                                class="px-4 py-2 text-xs font-black rounded-xl transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full inline-block"
                                    :class="activeTab === 'late' ? 'bg-white' : 'bg-amber-500'"></span>
                                Terlambat
                            </button>
                            <button type="button" @click="activeTab = 'out'"
                                :class="activeTab === 'out'
                                    ? 'bg-indigo-500 text-white shadow-md shadow-indigo-500/30'
                                    : 'bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-700'"
                                class="px-4 py-2 text-xs font-black rounded-xl transition-all flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full inline-block"
                                    :class="activeTab === 'out' ? 'bg-white' : 'bg-indigo-500'"></span>
                                Pulang
                            </button>
                        </div>
                    </div>

                    {{-- Tab Content --}}
                    <div class="p-5">
                        {{-- Tab Hadir --}}
                        <div x-show="activeTab === 'in'" x-transition.opacity>
                            <div class="flex items-center justify-between bg-green-50 border border-green-100 rounded-xl px-4 py-3 mb-4">
                                <div>
                                    <h4 class="text-[12px] font-black text-green-800">Notifikasi Absen Masuk</h4>
                                    <p class="text-[10px] text-green-700 font-bold mt-0.5">Kirim notifikasi saat siswa tap masuk & berstatus HADIR</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="wa_in_enabled" class="sr-only peer" value="1" {{ ($settings['wa_in_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-green-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600 transition-colors"></div>
                                </label>
                            </div>
                            <textarea name="wa_template_in" rows="6"
                                class="w-full text-sm rounded-2xl border border-gray-200 bg-gray-50 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 focus:bg-white py-3 px-4 font-mono transition-all resize-none">{{ old('wa_template_in', $settings['wa_template_in'] ?? $defaultTemplateIn) }}</textarea>
                        </div>

                        {{-- Tab Terlambat --}}
                        <div x-show="activeTab === 'late'" x-transition.opacity>
                            <div class="flex items-center justify-between bg-amber-50 border border-amber-100 rounded-xl px-4 py-3 mb-4">
                                <div>
                                    <h4 class="text-[12px] font-black text-amber-800">Notifikasi Terlambat</h4>
                                    <p class="text-[10px] text-amber-700 font-bold mt-0.5">Kirim notifikasi saat siswa tap masuk & berstatus TERLAMBAT</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="wa_late_enabled" class="sr-only peer" value="1" {{ ($settings['wa_late_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-amber-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600 transition-colors"></div>
                                </label>
                            </div>
                            <textarea name="wa_template_late" rows="6"
                                class="w-full text-sm rounded-2xl border border-gray-200 bg-gray-50 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 focus:bg-white py-3 px-4 font-mono transition-all resize-none">{{ old('wa_template_late', $settings['wa_template_late'] ?? $defaultTemplateLate) }}</textarea>
                        </div>

                        {{-- Tab Pulang --}}
                        <div x-show="activeTab === 'out'" x-transition.opacity>
                            <div class="flex items-center justify-between bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 mb-4">
                                <div>
                                    <h4 class="text-[12px] font-black text-indigo-800">Notifikasi Pulang</h4>
                                    <p class="text-[10px] text-indigo-700 font-bold mt-0.5">Kirim notifikasi saat siswa melakukan tap pulang</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="wa_out_enabled" class="sr-only peer" value="1" {{ ($settings['wa_out_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-indigo-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 transition-colors"></div>
                                </label>
                            </div>
                            <textarea name="wa_template_out" rows="6"
                                class="w-full text-sm rounded-2xl border border-gray-200 bg-gray-50 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 focus:bg-white py-3 px-4 font-mono transition-all resize-none">{{ old('wa_template_out', $settings['wa_template_out'] ?? $defaultTemplateOut) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div>
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2.5 bg-[#0F4C5C] hover:bg-[#136F7A] active:scale-[0.98] text-white font-black py-4 px-8 rounded-3xl shadow-lg shadow-[#0F4C5C]/30 transition-all text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>

            </div>

            {{-- KOLOM KANAN: Panduan & Info --}}
            <div class="xl:col-span-1 space-y-5">

                {{-- Panduan Variabel --}}
                <div class="bg-[#0F4C5C] rounded-3xl p-5 text-white sticky top-4">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-white/10 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-white">Panduan Template</h4>
                            <p class="text-[10px] font-bold text-teal-300 uppercase tracking-wider">Variabel Otomatis</p>
                        </div>
                    </div>

                    <p class="text-xs text-white/60 mb-4 leading-relaxed">Gunakan variabel berikut dalam template. Sistem akan menggantinya dengan data aktual secara otomatis.</p>

                    <div class="space-y-2.5">
                        @foreach([
                            ['var' => '[NAMA]', 'desc' => 'Nama lengkap siswa'],
                            ['var' => '[KELAS]', 'desc' => 'Nama kelas siswa (mis. X IPA 1)'],
                            ['var' => '[WAKTU]', 'desc' => 'Waktu tap kartu (jam & menit)'],
                            ['var' => '[STATUS]', 'desc' => 'Status absensi (HADIR, TERLAMBAT, dst)'],
                        ] as $v)
                        <div class="bg-white/5 hover:bg-white/10 rounded-2xl p-3 border border-white/10 transition-colors">
                            <div class="text-xs font-black text-teal-300 mb-0.5 font-mono">{{ $v['var'] }}</div>
                            <p class="text-[11px] text-white/50 font-bold">{{ $v['desc'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Info Status Koneksi --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
                    <h4 class="text-sm font-black text-gray-900 mb-3 flex items-center gap-2">
                        <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        Status Konfigurasi
                    </h4>
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500">Provider</span>
                            <span class="text-xs font-black text-gray-800">Fonnte</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500">Koneksi</span>
                            <span class="text-[10px] font-black px-2 py-0.5 rounded-lg
                                {{ !empty($settings['wa_fonnte_token']) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                {{ !empty($settings['wa_fonnte_token']) ? 'Token tersimpan' : 'Belum dikonfigurasi' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500">Status</span>
                            <span class="text-[10px] font-black px-2 py-0.5 rounded-lg"
                                :class="enabled ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'">
                                <span x-text="enabled ? 'Aktif' : 'Nonaktif'"></span>
                            </span>
                        </div>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-50" x-show="deviceStatus === 'connected'" style="display: none;">
                            <span class="text-xs font-bold text-gray-500">Perangkat</span>
                            <span class="text-[10px] font-black px-2 py-0.5 rounded-lg bg-green-100 text-green-700" x-text="'Terhubung (' + (deviceInfo?.device || '-') + ')'"></span>
                        </div>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-50" x-show="deviceStatus === 'disconnected'" style="display: none;">
                            <span class="text-xs font-bold text-gray-500">Perangkat</span>
                            <span class="text-[10px] font-black px-2 py-0.5 rounded-lg bg-red-100 text-red-600">Terputus</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </form>

    {{-- Modal Scan Device --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-gray-900/50 backdrop-blur-sm p-4 md:p-0">
        <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" @click.away="showModal = false" class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">
            
            {{-- Modal Header --}}
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h3 class="text-base font-black text-gray-900 flex items-center gap-2">
                    <div class="w-7 h-7 bg-teal-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    Scan Device
                </h3>
                <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-600 bg-white hover:bg-gray-100 rounded-xl p-2 transition-colors border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6">
                <div x-show="deviceStatus === 'loading'" class="py-8 flex flex-col items-center justify-center text-gray-400">
                    <svg class="w-8 h-8 animate-spin mb-3 text-teal-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span class="text-sm font-bold text-gray-600">Memeriksa status perangkat...</span>
                </div>

                {{-- Jika Terhubung --}}
                <div x-show="deviceStatus === 'connected'" style="display: none;" class="space-y-4">
                    <div class="bg-green-50 border border-green-100 rounded-2xl p-5 text-center">
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
                            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h5 class="text-base font-black text-green-800">Perangkat Terhubung</h5>
                        <p class="text-xs font-bold text-green-700 mt-1" x-text="deviceInfo?.device || '-'"></p>
                    </div>
                    <div class="flex justify-between items-center bg-gray-50 rounded-xl px-4 py-3 border border-gray-100">
                        <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Sisa Quota</span>
                        <span class="text-sm font-black text-gray-900" x-text="deviceInfo?.quota || 0"></span>
                    </div>
                    <div class="pt-2 flex gap-3">
                        <button type="button" @click="showModal = false" class="flex-1 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-black rounded-xl transition-colors">Tutup</button>
                        <button type="button" @click="disconnectDevice()" class="flex-1 py-3 bg-white border border-red-200 text-red-600 hover:bg-red-50 text-sm font-black rounded-xl transition-colors shadow-sm">Putuskan Koneksi</button>
                    </div>
                </div>

                {{-- Jika Terputus (Tampilkan QR) --}}
                <div x-show="deviceStatus === 'disconnected'" style="display: none;" class="text-center">
                    <div class="bg-red-50 border border-red-100 rounded-2xl p-3 mb-5 flex items-center gap-3 text-left">
                        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-red-800">Perangkat Terputus</h4>
                            <p class="text-[10px] text-red-600 font-bold mt-0.5">Harap scan QR code untuk menghubungkan ulang.</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 border border-gray-200 p-3 rounded-3xl mb-5 relative min-h-[250px] flex items-center justify-center shadow-inner overflow-hidden">
                        
                        {{-- Loading State --}}
                        <div x-show="!qrCode && !qrError" class="text-gray-400">
                            <svg class="w-8 h-8 animate-spin mx-auto mb-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span class="text-xs font-bold">Memuat QR Code...</span>
                        </div>

                        {{-- Error State --}}
                        <div x-show="qrError" style="display: none;" class="text-center px-4">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="text-sm font-black text-red-600 block mb-1" x-text="qrError === 'rate limit' ? 'Permintaan Terlalu Cepat' : 'Terjadi Kesalahan'"></span>
                            
                            <p class="text-[10px] text-gray-500 font-bold" x-show="qrError === 'rate limit'">
                                Fonnte membatasi aksi ini. Silakan tunggu 1-2 menit tanpa menekan apa pun, lalu klik Cek Ulang.
                            </p>
                            <p class="text-[10px] text-gray-500 font-bold" x-show="qrError !== 'rate limit'" x-text="qrError"></p>
                        </div>

                        {{-- Image QR --}}
                        <img x-show="qrCode && !qrError" :src="qrCode" class="w-full h-auto rounded-2xl shadow-sm bg-white" alt="QR Code WhatsApp" style="display: none;">
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="showModal = false" class="flex-1 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-black rounded-xl transition-colors shadow-sm">Batal</button>
                        <button type="button" @click="checkDevice()" class="flex-1 py-3 bg-[#0F4C5C] hover:bg-[#136F7A] text-white text-sm font-black rounded-xl transition-colors shadow-sm shadow-[#0F4C5C]/30 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" :class="isChecking ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Cek Ulang
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function waGateway(config) {
        return {
            enabled: config.enabled,
            showToken: false,
            token: config.token,
            showModal: false,
            deviceStatus: 'loading',
            qrCode: null,
            qrError: null,
            deviceInfo: null,
            isChecking: false,

            init() {
                if (this.token && this.enabled) {
                    this.checkDevice();
                } else {
                    this.deviceStatus = 'disconnected';
                    if (!this.token) {
                        this.qrError = 'Token Fonnte belum dikonfigurasi. Silakan isi token API di form.';
                    }
                }
            },

            checkDevice() {
                if (!this.token) {
                    this.qrError = 'Token API kosong.';
                    return;
                }
                this.isChecking = true;
                this.qrError = null;
                
                fetch('{{ route('whatsapp-gateway.device') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ token: this.token })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === false) {
                        this.deviceStatus = 'disconnected';
                        this.qrError = data.reason || data.detail || 'Gagal mengecek perangkat.';
                        this.isChecking = false;
                    } else if (data.device_status === 'connect') {
                        this.deviceStatus = 'connected';
                        this.deviceInfo = data;
                        this.isChecking = false;
                    } else {
                        this.deviceStatus = 'disconnected';
                        this.fetchQr();
                    }
                })
                .catch(err => {
                    this.isChecking = false;
                    this.deviceStatus = 'disconnected';
                    this.qrError = 'Koneksi ke server gagal.';
                    console.error(err);
                });
            },

            fetchQr() {
                fetch('{{ route('whatsapp-gateway.qr') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ token: this.token })
                })
                .then(res => res.json())
                .then(data => {
                    this.isChecking = false;
                    if (data.status === false) {
                        this.qrError = data.reason || data.detail || 'Gagal memuat QR Code.';
                    } else if (data.url) {
                        this.qrCode = data.url;
                    } else if (data.qr) {
                        this.qrCode = data.qr.startsWith('data:') ? data.qr : 'data:image/png;base64,' + data.qr;
                    } else {
                        this.qrError = 'Respon QR tidak valid dari Fonnte.';
                    }
                })
                .catch(err => {
                    this.isChecking = false;
                    this.qrError = 'Koneksi ke server gagal saat memuat QR.';
                    console.error(err);
                });
            },
            
            disconnectDevice() {
                Swal.fire({
                    title: 'Putuskan Koneksi?',
                    text: 'Anda harus men-scan ulang QR code untuk menghubungkan kembali perangkat.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#f3f4f6',
                    confirmButtonText: 'Ya, Putuskan',
                    cancelButtonText: '<span class="text-gray-700">Batal</span>',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.isChecking = true;
                        fetch('{{ route('whatsapp-gateway.disconnect') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ token: this.token })
                        })
                        .then(res => res.json())
                        .then(data => {
                            this.qrCode = null;
                            this.checkDevice();
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Perangkat berhasil diputus.', showConfirmButton: false, timer: 3000 });
                        });
                    }
                });
            }
        }
    }
</script>
@endpush
</x-app-layout>
