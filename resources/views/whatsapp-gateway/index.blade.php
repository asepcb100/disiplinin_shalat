<x-app-layout>
<div class="px-4 md:px-6 py-6" x-data="waGateway({
    enabled: {{ isset($settings['wa_gateway_enabled']) && $settings['wa_gateway_enabled'] === '1' ? 'true' : 'false' }},
    token: '{{ $settings['wa_fonnte_token'] ?? '' }}',
    defaultIn: @js($defaultTemplateIn),
    defaultLate: @js($defaultTemplateLate),
    defaultOut: @js($defaultTemplateOut)
})">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3.5">
            <a href="{{ route('dashboard') }}"
                class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center shadow-sm border border-gray-200/80 text-gray-500 hover:text-[#0F4C5C] hover:border-[#0F4C5C]/30 transition-all shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.888-.788-1.489-1.761-1.662-2.06-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a5.8 5.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-xl md:text-2xl font-black text-gray-900 tracking-tight">WhatsApp Gateway</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Fonnte API
                        </span>
                    </div>
                    <p class="text-xs font-bold text-gray-500 mt-0.5">Konfigurasi notifikasi otomatis presensi siswa via WhatsApp</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border bg-white shadow-sm text-xs font-bold"
                :class="enabled ? 'border-emerald-200 text-emerald-700' : 'border-gray-200 text-gray-500'">
                <span class="w-2 h-2 rounded-full" :class="enabled ? 'bg-emerald-500 animate-pulse' : 'bg-gray-400'"></span>
                <span x-text="enabled ? 'Gateway Aktif' : 'Gateway Nonaktif'"></span>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-500 rounded-xl flex items-center justify-center shrink-0 shadow-sm shadow-emerald-500/30 text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 p-1 rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    <!-- Form & 2-Column Grid Layout -->
    <form action="{{ route('whatsapp-gateway.update') }}" method="POST" id="gateway-form">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- ========================================================= --}}
            {{-- KOLOM KIRI (7 Kolom): Status, Token & Template Notifikasi --}}
            {{-- ========================================================= --}}
            <div class="lg:col-span-7 space-y-6">

                {{-- CARD 1: STATUS & TOKEN GATEWAY --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200/80 overflow-hidden">
                    <div class="p-5 md:p-6 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-gray-50/50 to-white">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0 transition-colors shadow-sm"
                                :class="enabled ? 'bg-emerald-500 text-white shadow-emerald-500/20' : 'bg-gray-100 text-gray-400'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-black text-gray-900">Aktivasi & API Token</h2>
                                <p class="text-xs font-bold text-gray-500 mt-0.5">Pengaturan koneksi server WhatsApp Fonnte</p>
                            </div>
                        </div>

                        <!-- Main Switch Toggle -->
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" name="wa_gateway_enabled" class="sr-only peer" x-model="enabled" value="1">
                            <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-6 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600 transition-colors"></div>
                        </label>
                    </div>

                    <div class="p-5 md:p-6 space-y-5">
                        <!-- Status explanation box -->
                        <div class="p-4 rounded-2xl border transition-colors flex items-start gap-3.5"
                            :class="enabled ? 'bg-emerald-50/60 border-emerald-200/80 text-emerald-900' : 'bg-gray-50 border-gray-200 text-gray-600'">
                            <div class="w-5 h-5 mt-0.5 shrink-0" :class="enabled ? 'text-emerald-600' : 'text-gray-400'">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="text-xs leading-relaxed">
                                <span class="font-black block text-sm mb-0.5" x-text="enabled ? 'Layanan WhatsApp Gateway Aktif' : 'Layanan WhatsApp Gateway Nonaktif'"></span>
                                <span x-text="enabled ? 'Notifikasi otomatis akan dikirim ke nomor WhatsApp orang tua/wali saat siswa melakukan presensi masuk, terlambat, ataupun pulang.' : 'Sistem tidak akan mengirim pesan WhatsApp secara otomatis selama tombol switch dinonaktifkan.'"></span>
                            </div>
                        </div>

                        <!-- Fonnte Token Input -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-black text-gray-700 uppercase tracking-wider flex items-center gap-1.5">
                                    Fonnte API Token
                                    <span class="text-red-500">*</span>
                                </label>
                                <a href="https://md.fonnte.com/api.php" target="_blank"
                                    class="text-xs font-black text-[#0F4C5C] hover:text-[#136F7A] hover:underline flex items-center gap-1">
                                    Dashboard Fonnte
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <div class="relative flex-1">
                                    <input :type="showToken ? 'text' : 'password'"
                                        name="wa_fonnte_token"
                                        x-model="token"
                                        value="{{ old('wa_fonnte_token', $settings['wa_fonnte_token'] ?? '') }}"
                                        placeholder="Masukkan token API Fonnte Anda..."
                                        class="w-full pr-12 pl-4 py-3 text-xs md:text-sm rounded-2xl border border-gray-200 bg-gray-50/70 text-gray-900 font-mono focus:border-[#0F4C5C] focus:ring-2 focus:ring-[#0F4C5C]/20 focus:bg-white transition-all shadow-inner">
                                    <button type="button" @click="showToken = !showToken"
                                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-700 transition-colors p-1"
                                        title="Tampilkan / Sembunyikan Token">
                                        <svg x-show="!showToken" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <svg x-show="showToken" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                    </button>
                                </div>

                                <button type="button" @click="showModal = true; checkDevice();"
                                    class="bg-[#0F4C5C] hover:bg-[#136F7A] active:scale-[0.98] text-white px-5 py-3 rounded-2xl text-xs font-black flex items-center justify-center gap-2 transition-all shrink-0 shadow-md shadow-[#0F4C5C]/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>Scan Device / QR</span>
                                </button>
                            </div>
                            <p class="text-[11px] text-gray-500 font-bold mt-2">
                                Token didapatkan dari menu <strong>Device</strong> pada portal Fonnte setelah menghubungkan nomor WhatsApp sekolah.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CARD 2: TEMPLATE PESAN NOTIFIKASI --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200/80 overflow-hidden" x-data="{ activeTab: 'in' }">
                    <div class="p-5 md:p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-amber-50 border border-amber-100 rounded-2xl flex items-center justify-center text-amber-600 shadow-sm shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-black text-gray-900">Format Template Notifikasi</h2>
                                    <p class="text-xs font-bold text-gray-500 mt-0.5">Kustomisasi isi pesan yang dikirimkan ke orang tua</p>
                                </div>
                            </div>
                        </div>

                        {{-- Nav Tabs --}}
                        <div class="flex flex-wrap gap-2 p-1.5 bg-gray-100/80 rounded-2xl">
                            <button type="button" @click="activeTab = 'in'"
                                :class="activeTab === 'in' ? 'bg-white text-emerald-700 shadow-sm font-black' : 'text-gray-600 hover:text-gray-900 font-bold'"
                                class="flex-1 min-w-[90px] py-2.5 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-2">
                                <span class="w-2 h-2 rounded-full" :class="activeTab === 'in' ? 'bg-emerald-500' : 'bg-gray-400'"></span>
                                <span>Hadir (Masuk)</span>
                            </button>
                            <button type="button" @click="activeTab = 'late'"
                                :class="activeTab === 'late' ? 'bg-white text-amber-700 shadow-sm font-black' : 'text-gray-600 hover:text-gray-900 font-bold'"
                                class="flex-1 min-w-[90px] py-2.5 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-2">
                                <span class="w-2 h-2 rounded-full" :class="activeTab === 'late' ? 'bg-amber-500' : 'bg-gray-400'"></span>
                                <span>Terlambat</span>
                            </button>
                            <button type="button" @click="activeTab = 'out'"
                                :class="activeTab === 'out' ? 'bg-white text-indigo-700 shadow-sm font-black' : 'text-gray-600 hover:text-gray-900 font-bold'"
                                class="flex-1 min-w-[90px] py-2.5 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-2">
                                <span class="w-2 h-2 rounded-full" :class="activeTab === 'out' ? 'bg-indigo-500' : 'bg-gray-400'"></span>
                                <span>Pulang</span>
                            </button>
                        </div>
                    </div>

                    <div class="p-5 md:p-6">
                        {{-- Variable Inserter Toolbar (Accessible for all tabs) --}}
                        <div class="mb-4 bg-gray-50 rounded-2xl p-3 border border-gray-200/70">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    Sisipkan Variabel Cepat:
                                </span>
                                <span class="text-[10px] text-gray-400 font-bold">Klik untuk menambahkan ke template</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['[NAMA]', '[KELAS]', '[WAKTU]', '[STATUS]'] as $placeholder)
                                <button type="button"
                                    @click="insertVariable('{{ $placeholder }}', activeTab === 'in' ? 'wa_template_in' : (activeTab === 'late' ? 'wa_template_late' : 'wa_template_out'))"
                                    class="px-2.5 py-1 bg-white hover:bg-[#0F4C5C] hover:text-white text-gray-700 border border-gray-200 text-xs font-mono font-black rounded-lg transition-all shadow-2xs">
                                    {{ $placeholder }}
                                </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- TAB 1: HADIR --}}
                        <div x-show="activeTab === 'in'" x-transition.opacity>
                            <div class="flex items-center justify-between bg-emerald-50/70 border border-emerald-100 rounded-2xl px-4 py-3 mb-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                    <div>
                                        <h4 class="text-xs font-black text-emerald-900">Notifikasi Siswa Hadir</h4>
                                        <p class="text-[10px] text-emerald-700 font-bold mt-0.5">Dikirim saat siswa tap masuk tepat waktu</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="wa_in_enabled" class="sr-only peer" value="1" {{ ($settings['wa_in_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-emerald-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600 transition-colors"></div>
                                </label>
                            </div>

                            <textarea name="wa_template_in" rows="7"
                                class="w-full text-xs md:text-sm rounded-2xl border border-gray-200 bg-gray-50 focus:border-[#0F4C5C] focus:ring-2 focus:ring-[#0F4C5C]/20 focus:bg-white p-4 font-mono transition-all resize-y shadow-inner leading-relaxed">{{ old('wa_template_in', $settings['wa_template_in'] ?? $defaultTemplateIn) }}</textarea>

                            <div class="flex items-center justify-between mt-2">
                                <p class="text-[10px] text-gray-400 font-bold">Gunakan tanda bintang (*) untuk teks tebal.</p>
                                <button type="button" @click="resetTemplate('in')" class="text-[11px] font-black text-emerald-700 hover:text-emerald-900 hover:underline">
                                    Reset Template Hadir
                                </button>
                            </div>
                        </div>

                        {{-- TAB 2: TERLAMBAT --}}
                        <div x-show="activeTab === 'late'" style="display: none;" x-transition.opacity>
                            <div class="flex items-center justify-between bg-amber-50/70 border border-amber-100 rounded-2xl px-4 py-3 mb-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                    <div>
                                        <h4 class="text-xs font-black text-amber-900">Notifikasi Siswa Terlambat</h4>
                                        <p class="text-[10px] text-amber-700 font-bold mt-0.5">Dikirim saat siswa tap masuk melewati jam batas toleransi</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="wa_late_enabled" class="sr-only peer" value="1" {{ ($settings['wa_late_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-amber-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600 transition-colors"></div>
                                </label>
                            </div>

                            <textarea name="wa_template_late" rows="7"
                                class="w-full text-xs md:text-sm rounded-2xl border border-gray-200 bg-gray-50 focus:border-[#0F4C5C] focus:ring-2 focus:ring-[#0F4C5C]/20 focus:bg-white p-4 font-mono transition-all resize-y shadow-inner leading-relaxed">{{ old('wa_template_late', $settings['wa_template_late'] ?? $defaultTemplateLate) }}</textarea>

                            <div class="flex items-center justify-between mt-2">
                                <p class="text-[10px] text-gray-400 font-bold">Gunakan tanda bintang (*) untuk teks tebal.</p>
                                <button type="button" @click="resetTemplate('late')" class="text-[11px] font-black text-amber-700 hover:text-amber-900 hover:underline">
                                    Reset Template Terlambat
                                </button>
                            </div>
                        </div>

                        {{-- TAB 3: PULANG --}}
                        <div x-show="activeTab === 'out'" style="display: none;" x-transition.opacity>
                            <div class="flex items-center justify-between bg-indigo-50/70 border border-indigo-100 rounded-2xl px-4 py-3 mb-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                    <div>
                                        <h4 class="text-xs font-black text-indigo-900">Notifikasi Siswa Pulang</h4>
                                        <p class="text-[10px] text-indigo-700 font-bold mt-0.5">Dikirim saat siswa melakukan tap kartu kepulangan</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="wa_out_enabled" class="sr-only peer" value="1" {{ ($settings['wa_out_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-indigo-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-5 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 transition-colors"></div>
                                </label>
                            </div>

                            <textarea name="wa_template_out" rows="7"
                                class="w-full text-xs md:text-sm rounded-2xl border border-gray-200 bg-gray-50 focus:border-[#0F4C5C] focus:ring-2 focus:ring-[#0F4C5C]/20 focus:bg-white p-4 font-mono transition-all resize-y shadow-inner leading-relaxed">{{ old('wa_template_out', $settings['wa_template_out'] ?? $defaultTemplateOut) }}</textarea>

                            <div class="flex items-center justify-between mt-2">
                                <p class="text-[10px] text-gray-400 font-bold">Gunakan tanda bintang (*) untuk teks tebal.</p>
                                <button type="button" @click="resetTemplate('out')" class="text-[11px] font-black text-indigo-700 hover:text-indigo-900 hover:underline">
                                    Reset Template Pulang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SIMPAN PENGATURAN --}}
                <div class="pt-2">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2.5 bg-[#0F4C5C] hover:bg-[#136F7A] active:scale-[0.99] text-white font-black py-4 px-6 rounded-3xl shadow-lg shadow-[#0F4C5C]/25 transition-all text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Semua Pengaturan
                    </button>
                    <p class="text-center text-[11px] text-gray-400 font-bold mt-2.5">
                        Pastikan token dan template sudah benar sebelum menyimpan.
                    </p>
                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- KOLOM KANAN (5 Kolom): Status Perangkat, Uji Coba & Panduan --}}
            {{-- ========================================================= --}}
            <div class="lg:col-span-5 space-y-6">

                {{-- CARD 1: STATUS PERANGKAT & SERVER FONNTE --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200/80 p-5 md:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-teal-50 border border-teal-100 rounded-2xl flex items-center justify-center text-teal-700 shadow-sm shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Status Perangkat</h3>
                                <p class="text-[10px] font-bold text-gray-400">Monitoring koneksi WhatsApp</p>
                            </div>
                        </div>

                        <button type="button" @click="checkDevice()" :disabled="isChecking"
                            class="p-2 rounded-xl text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors"
                            title="Segarkan Status">
                            <svg class="w-4 h-4" :class="isChecking ? 'animate-spin text-[#0F4C5C]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Device Live Badge Box -->
                    <div class="rounded-2xl p-4 mb-4 border transition-all"
                        :class="deviceStatus === 'connected' ? 'bg-emerald-50/80 border-emerald-200' : 'bg-gray-50 border-gray-200'">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="relative flex h-3 w-3">
                                    <span x-show="deviceStatus === 'connected'" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3"
                                        :class="deviceStatus === 'connected' ? 'bg-emerald-500' : (deviceStatus === 'loading' ? 'bg-amber-400 animate-pulse' : 'bg-red-400')"></span>
                                </span>
                                <div>
                                    <div class="text-xs font-black"
                                        :class="deviceStatus === 'connected' ? 'text-emerald-900' : (deviceStatus === 'loading' ? 'text-amber-800' : 'text-gray-700')">
                                        <span x-show="deviceStatus === 'connected'">WhatsApp Terhubung</span>
                                        <span x-show="deviceStatus === 'disconnected'">Perangkat Terputus</span>
                                        <span x-show="deviceStatus === 'loading'">Memeriksa Status...</span>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-500 mt-0.5"
                                        x-text="deviceStatus === 'connected' ? (deviceInfo?.device || 'Perangkat Aktif') : 'Scan QR untuk menghubungkan nomor'"></p>
                                </div>
                            </div>

                            <button type="button" @click="showModal = true; checkDevice();"
                                class="px-3 py-1.5 rounded-xl text-xs font-black transition-colors shrink-0"
                                :class="deviceStatus === 'connected' ? 'bg-white text-emerald-800 border border-emerald-200 hover:bg-emerald-100' : 'bg-[#0F4C5C] text-white hover:bg-[#136F7A] shadow-sm'">
                                <span x-text="deviceStatus === 'connected' ? 'Kelola' : 'Scan QR'"></span>
                            </button>
                        </div>

                        <template x-if="deviceStatus === 'connected' && deviceInfo?.quota">
                            <div class="mt-3 pt-3 border-t border-emerald-200/60 flex items-center justify-between text-xs font-bold text-emerald-800">
                                <span class="text-[11px]">Sisa Kuota Fonnte:</span>
                                <span class="font-black px-2 py-0.5 rounded-md bg-white border border-emerald-200" x-text="deviceInfo?.quota"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Summary Info Rows -->
                    <div class="space-y-2 text-xs divide-y divide-gray-50">
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-bold text-gray-500">Provider</span>
                            <span class="font-black text-gray-800">Fonnte (API Gateway)</span>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-bold text-gray-500">Token Fonnte</span>
                            <span class="text-[11px] font-black px-2.5 py-0.5 rounded-lg"
                                :class="token ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700'">
                                <span x-text="token ? 'Tersimpan' : 'Belum Diisi'"></span>
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="font-bold text-gray-500">Kondisi Gateway</span>
                            <span class="text-[11px] font-black px-2.5 py-0.5 rounded-lg"
                                :class="enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600'">
                                <span x-text="enabled ? 'Siap Kirim' : 'Dinonaktifkan'"></span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- CARD 2: KIRIM PESAN UJI COBA --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200/80 overflow-hidden">
                    <div class="p-5 md:p-6 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center justify-center text-emerald-700 shadow-sm shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-gray-900">Kirim Pesan Uji Coba</h3>
                            <p class="text-[10px] font-bold text-gray-400">Verifikasi pengiriman langsung ke nomor WhatsApp</p>
                        </div>
                    </div>

                    <div class="p-5 md:p-6 space-y-4">
                        <div>
                            <label class="text-[11px] font-black text-gray-700 uppercase tracking-wider block mb-1.5">
                                Nomor WhatsApp Tujuan
                            </label>
                            <div class="relative">
                                <input type="text"
                                    x-model="testNumber"
                                    @keydown.enter.prevent="sendTestMessage()"
                                    placeholder="Contoh: 081234567890"
                                    class="w-full px-4 py-3 text-xs md:text-sm rounded-2xl border border-gray-200 bg-gray-50/70 text-gray-900 font-bold focus:border-[#0F4C5C] focus:ring-2 focus:ring-[#0F4C5C]/20 focus:bg-white transition-all shadow-inner">
                            </div>
                            <p class="text-[10px] text-gray-400 font-bold mt-1">
                                Format 08xx otomatis diubah ke format internasional (628xx).
                            </p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-[11px] font-black text-gray-700 uppercase tracking-wider block">
                                    Isi Pesan
                                </label>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="useTemplate('in')"
                                        class="text-[10px] font-black text-[#0F4C5C] hover:underline">
                                        Isi Hadir
                                    </button>
                                    <span class="text-gray-300">•</span>
                                    <button type="button" @click="useTemplate('out')"
                                        class="text-[10px] font-black text-[#0F4C5C] hover:underline">
                                        Isi Pulang
                                    </button>
                                </div>
                            </div>
                            <textarea x-model="testMessage" rows="4" placeholder="Tulis pesan uji coba atau pilih template di atas..."
                                class="w-full px-4 py-3 text-xs md:text-sm rounded-2xl border border-gray-200 bg-gray-50/70 text-gray-900 font-medium resize-none focus:border-[#0F4C5C] focus:ring-2 focus:ring-[#0F4C5C]/20 focus:bg-white transition-all shadow-inner leading-relaxed"></textarea>
                        </div>

                        <button type="button" @click="sendTestMessage()"
                            :disabled="testSending || !testNumber || !testMessage"
                            :class="testSending || !testNumber || !testMessage ? 'opacity-60 cursor-not-allowed bg-gray-300 text-gray-600' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/20 active:scale-[0.99]'"
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-2xl text-xs md:text-sm font-black transition-all">
                            <svg class="w-4 h-4" :class="testSending ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <span x-text="testSending ? 'Sedang Mengirim...' : 'Kirim Pesan Uji Coba'"></span>
                        </button>

                        <!-- Feedback Hasil Pengiriman Uji Coba -->
                        <div x-show="false" style="display: none;" class="pt-1" x-transition>
                            <div :class="testResultOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800'"
                                class="rounded-2xl border p-4 flex items-start gap-3 shadow-xs">
                                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path x-show="testResultOk" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    <path x-show="!testResultOk" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-xs font-black" x-text="testResultOk ? 'Pesan Berhasil Terkirim!' : 'Gagal Mengirim Pesan'"></p>
                                    <p class="text-[11px] font-bold mt-0.5 opacity-90 leading-relaxed" x-text="testResult"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 3: PANDUAN VARIABEL & TIPS FORMAT --}}
                <div class="bg-gradient-to-br from-[#0F4C5C] to-[#0A333E] rounded-3xl p-5 md:p-6 text-white shadow-md">
                    <div class="flex items-center gap-3 mb-3.5">
                        <div class="w-9 h-9 bg-white/10 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-white">Panduan Variabel Otomatis</h3>
                            <p class="text-[10px] font-bold text-teal-300 uppercase tracking-wider">Variabel Dinamis Template</p>
                        </div>
                    </div>

                    <p class="text-xs text-teal-100/70 mb-4 leading-relaxed">
                        Variabel berikut akan otomatis diganti dengan data siswa ketika notifikasi dikirimkan:
                    </p>

                    <div class="space-y-2 mb-4">
                        @foreach([
                            ['var' => '[NAMA]', 'desc' => 'Nama lengkap siswa'],
                            ['var' => '[KELAS]', 'desc' => 'Kelas / Rombel siswa (misal: X RPL 1)'],
                            ['var' => '[WAKTU]', 'desc' => 'Jam tap kartu (format: HH:mm WIB)'],
                            ['var' => '[STATUS]', 'desc' => 'Status absensi (HADIR, TERLAMBAT, dll)'],
                        ] as $v)
                        <div class="bg-white/5 hover:bg-white/10 rounded-xl p-2.5 border border-white/10 flex items-center justify-between transition-colors">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black text-teal-300 font-mono">{{ $v['var'] }}</span>
                                <span class="text-[11px] text-white/70 font-medium">{{ $v['desc'] }}</span>
                            </div>
                            <button type="button" @click="copyToClipboard('{{ $v['var'] }}')"
                                class="text-[10px] font-bold px-2 py-0.5 bg-white/10 hover:bg-white/20 rounded-md text-white/80 transition-colors"
                                title="Salin Variabel">
                                Salin
                            </button>
                        </div>
                        @endforeach
                    </div>

                    <div class="pt-3 border-t border-white/10 flex items-center justify-between text-[11px] text-white/60">
                        <span>Format Teks WA:</span>
                        <div class="flex gap-2.5 font-mono text-teal-300 text-xs">
                            <span title="Tebal">*tebal*</span>
                            <span title="Miring">_miring_</span>
                            <span title="Coret">~coret~</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </form>

    {{-- MODAL SCAN DEVICE --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-gray-950/60 backdrop-blur-xs p-4">
        <div x-show="showModal"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @click.away="showModal = false"
            class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            
            {{-- Modal Header --}}
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-gray-50/70 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-base font-black text-gray-900">Sambungkan WhatsApp</h3>
                </div>
                <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-600 bg-white hover:bg-gray-100 rounded-xl p-2 transition-colors border border-gray-200 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6">
                <!-- Loading State -->
                <div x-show="deviceStatus === 'loading'" class="py-10 flex flex-col items-center justify-center text-gray-400">
                    <svg class="w-9 h-9 animate-spin mb-3 text-[#0F4C5C]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span class="text-xs font-bold text-gray-600">Memeriksa status perangkat ke Fonnte...</span>
                </div>

                {{-- Status: Connected --}}
                <div x-show="deviceStatus === 'connected'" style="display: none;" class="space-y-4">
                    <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-5 text-center">
                        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-inner">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h4 class="text-base font-black text-emerald-900">Perangkat WhatsApp Terhubung</h4>
                        <p class="text-xs font-bold text-emerald-700 mt-1" x-text="deviceInfo?.device || '-'"></p>
                    </div>

                    <div class="flex justify-between items-center bg-gray-50 rounded-2xl px-4 py-3 border border-gray-100">
                        <span class="text-xs font-bold text-gray-500">Sisa Kuota Pesan Fonnte</span>
                        <span class="text-sm font-black text-gray-900" x-text="deviceInfo?.quota || 0"></span>
                    </div>

                    <div class="pt-2 flex gap-3">
                        <button type="button" @click="showModal = false" class="flex-1 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black rounded-xl transition-colors">Tutup</button>
                        <button type="button" @click="disconnectDevice()" class="flex-1 py-3 bg-white border border-red-200 text-red-600 hover:bg-red-50 text-xs font-black rounded-xl transition-colors shadow-xs">Putuskan Koneksi</button>
                    </div>
                </div>

                {{-- Status: Disconnected (Tampilkan QR) --}}
                <div x-show="deviceStatus === 'disconnected'" style="display: none;" class="text-center">
                    <div class="bg-amber-50 border border-amber-100 rounded-2xl p-3.5 mb-4 flex items-center gap-3 text-left">
                        <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center shrink-0 text-amber-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-amber-900">Perangkat Belum Terhubung</h4>
                            <p class="text-[11px] text-amber-700 font-bold mt-0.5">Buka WhatsApp di HP Anda > Perangkat Tertaut > Tautkan Perangkat.</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 border border-gray-200 p-4 rounded-3xl mb-4 relative min-h-[250px] flex items-center justify-center shadow-inner overflow-hidden">
                        {{-- Loading QR --}}
                        <div x-show="!qrCode && !qrError" class="text-gray-400 py-6">
                            <svg class="w-8 h-8 animate-spin mx-auto mb-3 text-[#0F4C5C]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span class="text-xs font-bold text-gray-500">Mengambil QR Code dari Fonnte...</span>
                        </div>

                        {{-- Error QR --}}
                        <div x-show="qrError" style="display: none;" class="text-center px-3 py-4">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2.5 text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="text-xs font-black text-red-700 block mb-1" x-text="qrError === 'rate limit' ? 'Permintaan Terlalu Cepat' : 'Gagal Memuat QR Code'"></span>
                            <p class="text-[11px] text-gray-500 font-bold" x-show="qrError === 'rate limit'">
                                Fonnte membatasi frekuensi request. Mohon tunggu 1 menit sebelum mencoba lagi.
                            </p>
                            <p class="text-[11px] text-gray-500 font-bold" x-show="qrError !== 'rate limit'" x-text="qrError"></p>
                        </div>

                        {{-- Image QR --}}
                        <img x-show="qrCode && !qrError" :src="qrCode" class="w-full max-w-[240px] h-auto rounded-2xl shadow-sm bg-white p-2 border border-gray-200" alt="QR Code WhatsApp" style="display: none;">
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="showModal = false" class="flex-1 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-black rounded-xl transition-colors shadow-xs">Tutup</button>
                        <button type="button" @click="checkDevice()" class="flex-1 py-3 bg-[#0F4C5C] hover:bg-[#136F7A] text-white text-xs font-black rounded-xl transition-colors shadow-sm shadow-[#0F4C5C]/20 flex items-center justify-center gap-2">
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
    document.addEventListener('alpine:init', () => {
        Alpine.data('waGateway', (config) => ({
            enabled: config.enabled,
            showToken: false,
            token: config.token || '',
            showModal: false,
            deviceStatus: 'loading',
            qrCode: null,
            qrError: null,
            deviceInfo: null,
            isChecking: false,
            testNumber: '',
            testMessage: '',
            testSending: false,
            testResult: '',
            testResultOk: false,
            defaultIn: config.defaultIn,
            defaultLate: config.defaultLate,
            defaultOut: config.defaultOut,

            init() {
                if (this.token && this.enabled) {
                    this.checkDevice();
                } else {
                    this.deviceStatus = 'disconnected';
                    if (!this.token) {
                        this.qrError = 'Token Fonnte belum diisi. Masukkan token API Fonnte terlebih dahulu.';
                    }
                }
            },

            checkDevice() {
                if (!this.token) {
                    this.qrError = 'Token API belum diisi.';
                    this.deviceStatus = 'disconnected';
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
                    this.qrError = 'Gagal menghubungi server untuk pengecekan perangkat.';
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
                        const r = (data.reason || data.detail || '').toLowerCase();
                        if (r.includes('expired')) {
                            this.qrError = 'Masa aktif perangkat Fonnte telah habis (device expired). Silakan perpanjang masa aktif perangkat atau hapus lalu daftarkan ulang device di dashboard Fonnte (https://md.fonnte.com).';
                        } else if (r.includes('rate limit')) {
                            this.qrError = 'rate limit';
                        } else {
                            this.qrError = data.reason || data.detail || 'Gagal memuat QR Code dari Fonnte.';
                        }
                    } else if (data.url) {
                        this.qrCode = data.url.startsWith('data:')
                            ? data.url
                            : (data.url.startsWith('http') ? data.url : 'data:image/png;base64,' + data.url);
                    } else if (data.qr) {
                        this.qrCode = data.qr.startsWith('data:') ? data.qr : 'data:image/png;base64,' + data.qr;
                    } else {
                        this.qrError = 'Respon QR code tidak valid.';
                    }
                })
                .catch(err => {
                    this.isChecking = false;
                    this.qrError = 'Gagal menghubungi server saat mengambil QR code.';
                    console.error(err);
                });
            },
            
            disconnectDevice() {
                const proceed = () => {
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
                        if (window.Swal) {
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Perangkat berhasil diputus.', showConfirmButton: false, timer: 3000 });
                        }
                    })
                    .catch(err => {
                        this.isChecking = false;
                        if (window.Swal) {
                            Swal.fire('Error', 'Gagal memutuskan perangkat.', 'error');
                        }
                    });
                };

                if (window.Swal) {
                    Swal.fire({
                        title: 'Putuskan Koneksi WhatsApp?',
                        text: 'Anda harus men-scan ulang QR code untuk menghubungkan kembali nomor ini.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Putuskan',
                        cancelButtonText: '<span class="text-gray-700">Batal</span>',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            proceed();
                        }
                    });
                } else if (confirm('Putuskan koneksi perangkat WhatsApp?')) {
                    proceed();
                }
            },

            useTemplate(type) {
                if (type === 'in') {
                    const el = document.querySelector('[name="wa_template_in"]');
                    this.testMessage = el ? el.value : this.defaultIn;
                } else if (type === 'late') {
                    const el = document.querySelector('[name="wa_template_late"]');
                    this.testMessage = el ? el.value : this.defaultLate;
                } else if (type === 'out') {
                    const el = document.querySelector('[name="wa_template_out"]');
                    this.testMessage = el ? el.value : this.defaultOut;
                }
            },

            resetTemplate(type) {
                if (type === 'in') {
                    const el = document.querySelector('[name="wa_template_in"]');
                    if (el) el.value = this.defaultIn;
                } else if (type === 'late') {
                    const el = document.querySelector('[name="wa_template_late"]');
                    if (el) el.value = this.defaultLate;
                } else if (type === 'out') {
                    const el = document.querySelector('[name="wa_template_out"]');
                    if (el) el.value = this.defaultOut;
                }

                if (window.Swal) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: 'Template berhasil direset ke default',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            },

            insertVariable(variable, textareaName) {
                const el = document.querySelector(`[name="${textareaName}"]`);
                if (!el) return;

                const start = el.selectionStart ?? el.value.length;
                const end = el.selectionEnd ?? el.value.length;
                const text = el.value;

                el.value = text.substring(0, start) + variable + text.substring(end);
                el.focus();
                const newPos = start + variable.length;
                el.setSelectionRange(newPos, newPos);
                el.dispatchEvent(new Event('input'));
            },

            copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    if (window.Swal) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Tersalin: ' + text,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                }).catch(() => {
                    // Fallback
                    const el = document.createElement('textarea');
                    el.value = text;
                    document.body.appendChild(el);
                    el.select();
                    document.execCommand('copy');
                    document.body.removeChild(el);
                });
            },

            sendTestMessage() {
                const theme = {
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl',
                        title: 'text-lg font-black text-gray-900',
                        htmlContainer: 'text-sm font-bold text-gray-500',
                        confirmButton: 'rounded-xl px-6 py-2.5 font-black text-sm shadow-sm bg-[#0F4C5C] hover:bg-[#136F7A] m-0'
                    },
                    buttonsStyling: false
                };

                if (!this.testNumber || !this.testMessage) {
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'warning',
                            iconColor: '#d97706',
                            title: 'Lengkapi Data',
                            text: 'Nomor WhatsApp dan pesan wajib diisi.',
                            ...theme
                        });
                    }
                    return;
                }
                if (this.testSending) {
                    return;
                }
                this.testSending = true;

                fetch('{{ route('whatsapp-gateway.test') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ number: this.testNumber, message: this.testMessage })
                })
                .then(res => res.json().catch(() => null).then(data => ({ ok: res.ok, status: res.status, data })))
                .then(({ ok, status, data }) => {
                    this.testSending = false;
                    if (!window.Swal) return;

                    if (ok && data && data.status === true) {
                        Swal.fire({
                            icon: 'success',
                            iconColor: '#059669',
                            title: 'Pesan Terkirim!',
                            text: data.message || 'Pesan WhatsApp berhasil dikirim ke nomor tujuan.',
                            ...theme
                        });
                        return;
                    }

                    let detail = 'Terjadi kesalahan saat pengiriman.';
                    if (data && (data.message || data.reason)) {
                        detail = data.message || data.reason;
                    } else if (data && data.errors) {
                        detail = Object.values(data.errors).flat().join(' • ');
                    } else if (status >= 500) {
                        detail = 'Server mengalami kendala (HTTP ' + status + '). Hubungi administrator.';
                    } else if (!data) {
                        detail = 'Respons server tidak valid / bukan JSON (HTTP ' + status + ').';
                    } else {
                        detail = 'Terjadi kesalahan (HTTP ' + status + ').';
                    }

                    Swal.fire({
                        icon: 'error',
                        iconColor: '#dc2626',
                        title: ok ? 'Gagal Mengirim' : ('Gagal (HTTP ' + status + ')'),
                        html: '<div class="leading-relaxed">' + detail + '</div>',
                        ...theme
                    });
                })
                .catch(err => {
                    this.testSending = false;
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            iconColor: '#dc2626',
                            title: 'Gagal Terhubung ke Server',
                            html: 'Tidak dapat menghubungi server aplikasi.<br><span class="opacity-70 text-xs">(' + (err.message || 'network error') + ')</span>',
                            ...theme
                        });
                    }
                    console.error(err);
                });
            }
        }));
    });
</script>
@endpush
</x-app-layout>
