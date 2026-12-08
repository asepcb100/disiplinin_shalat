<x-app-layout>
    <div class="p-5 pt-4 pb-20" x-data="{ tab: 'profil' }">
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('master') }}"
                class="w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h1 class="text-xl font-black text-gray-900 leading-none">Profil Sekolah</h1>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-xl border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tab Navigation --}}
        <div class="flex bg-gray-100 rounded-xl p-1 mb-6 gap-1">
            <button @click="tab = 'profil'"
                :class="tab === 'profil' ? 'bg-white text-purple-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                class="flex-1 py-2.5 px-4 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200">
                Profil Sekolah
            </button>
            <button @click="tab = 'template'"
                :class="tab === 'template' ? 'bg-white text-indigo-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                class="flex-1 py-2.5 px-4 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200">
                Template Kartu
            </button>
        </div>

        <form action="{{ route('school-profiles.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ════ TAB: PROFIL SEKOLAH ════ --}}
            <div x-show="tab === 'profil'" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-6">

                    <!-- Identitas Utama -->
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-black text-gray-900 mb-4">Identitas Utama</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Sekolah <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $profile->name) }}" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                @error('name')
                                    <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">NPSN</label>
                                <input type="text" name="npsn" value="{{ old('npsn', $profile->npsn) }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                @error('npsn')
                                    <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="mt-4" x-data="{ preview: '{{ $profile->logo_path ? asset($profile->logo_path) : '' }}' }">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Logo Sekolah</label>
                                    <div class="flex items-center gap-4">
                                        <template x-if="preview">
                                            <img :src="preview"
                                                class="w-20 h-20 object-contain bg-gray-50 border border-gray-200 rounded-xl p-2">
                                        </template>
                                        <template x-if="!preview">
                                            <div
                                                class="w-20 h-20 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </template>
                                        <div>
                                            <input type="file" name="logo" accept="image/*"
                                                @change="preview = URL.createObjectURL($event.target.files[0])"
                                                class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maks 2MB.</p>
                                        </div>
                                    </div>
                                    @error('logo')
                                        <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <div class="mt-4" x-data="{ preview: '{{ $profile->image_background ? asset($profile->image_background) : '' }}' }">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Background Sekolah</label>
                                    <div class="flex items-center gap-4">
                                        <template x-if="preview">
                                            <img :src="preview"
                                                class="w-20 h-20 object-contain bg-gray-50 border border-gray-200 rounded-xl p-2">
                                        </template>
                                        <template x-if="!preview">
                                            <div
                                                class="w-20 h-20 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </template>
                                        <div>
                                            <input type="file" name="image_background" accept="image/*"
                                                @change="preview = URL.createObjectURL($event.target.files[0])"
                                                class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maks 2MB.</p>
                                        </div>
                                    </div>
                                    @error('image_background')
                                        <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Alamat & Kontak -->
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-black text-gray-900 mb-4">Alamat & Kontak</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Jalan</label>
                                <textarea name="address" rows="2"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">{{ old('address', $profile->address) }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Desa/Kelurahan</label>
                                    <input type="text" name="village"
                                        value="{{ old('village', $profile->village) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Kecamatan</label>
                                    <input type="text" name="district"
                                        value="{{ old('district', $profile->district) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Kabupaten/Kota</label>
                                    <input type="text" name="city" value="{{ old('city', $profile->city) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Provinsi</label>
                                    <input type="text" name="province"
                                        value="{{ old('province', $profile->province) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Kode Pos</label>
                                    <input type="text" name="postal_code"
                                        value="{{ old('postal_code', $profile->postal_code) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Telepon</label>
                                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $profile->email) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Website</label>
                                    <input type="text" name="website"
                                        value="{{ old('website', $profile->website) }}"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Akreditasi -->
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-black text-gray-900 mb-4">Data Akreditasi</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Tingkat Akreditasi</label>
                                <select name="accreditation_level"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                                    <option value="">Pilih</option>
                                    <option value="A"
                                        {{ old('accreditation_level', $profile->accreditation_level) === 'A' ? 'selected' : '' }}>
                                        A</option>
                                    <option value="B"
                                        {{ old('accreditation_level', $profile->accreditation_level) === 'B' ? 'selected' : '' }}>
                                        B</option>
                                    <option value="C"
                                        {{ old('accreditation_level', $profile->accreditation_level) === 'C' ? 'selected' : '' }}>
                                        C</option>
                                    <option value="Belum Terakreditasi"
                                        {{ old('accreditation_level', $profile->accreditation_level) === 'Belum Terakreditasi' ? 'selected' : '' }}>
                                        Belum Terakreditasi</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">No SK Akreditasi</label>
                                <input type="text" name="accreditation_number"
                                    value="{{ old('accreditation_number', $profile->accreditation_number) }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Berlaku Sampai</label>
                                <input type="date" name="accreditation_valid_until"
                                    value="{{ old('accreditation_valid_until', $profile->accreditation_valid_until?->format('Y-m-d')) }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Kepala Sekolah & Pengesahan -->
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-black text-gray-900 mb-4">Kepala Sekolah & Pengesahan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kepala Sekolah</label>
                                <input type="text" name="principal_name"
                                    value="{{ old('principal_name', $profile->principal_name) }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">NIP (Opsional)</label>
                                <input type="text" name="principal_nip"
                                    value="{{ old('principal_nip', $profile->principal_nip) }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus:bg-white focus:ring-2 focus:ring-purple-500 transition-colors">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div x-data="{ preview: '{{ $profile->principal_signature_path ? asset($profile->principal_signature_path) : '' }}' }">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Scan Tanda Tangan
                                    Kepsek</label>
                                <div class="flex items-center gap-4">
                                    <template x-if="preview">
                                        <img :src="preview"
                                            class="w-24 h-16 object-contain bg-gray-50 border border-gray-200 rounded-xl p-1">
                                    </template>
                                    <template x-if="!preview">
                                        <div
                                            class="w-24 h-16 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 text-xs">
                                            Kosong</div>
                                    </template>
                                    <input type="file" name="principal_signature" accept="image/*"
                                        @change="preview = URL.createObjectURL($event.target.files[0])"
                                        class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1">Gunakan format PNG transparan agar menyatu
                                    dengan dokumen.</p>
                                @error('principal_signature')
                                    <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div x-data="{ preview: '{{ $profile->school_stamp_path ? asset($profile->school_stamp_path) : '' }}' }">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Stempel Sekolah</label>
                                <div class="flex items-center gap-4">
                                    <template x-if="preview">
                                        <img :src="preview"
                                            class="w-16 h-16 object-contain bg-gray-50 border border-gray-200 rounded-xl p-1">
                                    </template>
                                    <template x-if="!preview">
                                        <div
                                            class="w-16 h-16 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 text-xs">
                                            Kosong</div>
                                    </template>
                                    <input type="file" name="school_stamp" accept="image/*"
                                        @change="preview = URL.createObjectURL($event.target.files[0])"
                                        class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1">Gunakan format PNG transparan.</p>
                                @error('school_stamp')
                                    <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-xl shadow-sm transition-colors flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div> <!-- End space-y-6 -->
            </div> <!-- End x-show="tab === 'profil'" -->

            {{-- ════ TAB: TEMPLATE KARTU ════ --}}
            <div x-show="tab === 'template'" style="display:none;"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-6">

                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-black text-gray-900 mb-1">Template Kartu Pelajar</h3>
                        <p class="text-xs text-gray-500 mb-6">Pilih desain kartu pelajar yang akan digunakan secara
                            default untuk semua siswa.</p>

                        @php $currentTemplate = $profile->card_template ?? 1; @endphp

                        <div class="grid grid-cols-1 gap-5">

                            {{-- Template 1 --}}
                            <label class="relative cursor-pointer">
                                <input type="radio" name="card_template" value="1"
                                    {{ $currentTemplate == 1 ? 'checked' : '' }} class="peer sr-only">
                                <div
                                    class="border-2 rounded-2xl p-4 transition-all peer-checked:border-amber-500 peer-checked:bg-amber-50 border-gray-200 hover:border-gray-300">
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="mt-1 w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-amber-500 flex items-center justify-center shrink-0 transition-all">
                                            <div
                                                class="w-2.5 h-2.5 rounded-full bg-amber-500 scale-0 peer-checked:scale-100 transition-transform">
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="text-xs font-black text-gray-900">Template 1</span>
                                                <span
                                                    class="text-[9px] bg-amber-100 text-amber-700 font-black px-2 py-0.5 rounded-full uppercase tracking-wider">QR
                                                    Utama</span>
                                            </div>
                                            <p class="text-xs text-gray-500 mb-3">Tanpa foto siswa. QR code tampil
                                                besar di sisi kiri sebagai identifikasi utama, identitas siswa di sisi
                                                kanan.</p>
                                            {{-- Mini preview T1 --}}
                                            <div
                                                style="width:100%;max-width:300px;height:90px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#1e3a5f,#1a4a7a);position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                                                <div
                                                    style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#f59e0b,#fbbf24,#f59e0b);">
                                                </div>
                                                <div
                                                    style="position:relative;z-index:10;padding:10px 12px;display:flex;flex-direction:column;height:100%;box-sizing:border-box;">
                                                    <div
                                                        style="display:flex;gap:6px;align-items:center;padding-bottom:7px;border-bottom:1px solid rgba(255,255,255,0.15);margin-bottom:7px;">
                                                        <div
                                                            style="width:18px;height:18px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#fbbf24);flex-shrink:0;">
                                                        </div>
                                                        <div
                                                            style="color:white;font-size:7px;font-weight:800;letter-spacing:0.05em;">
                                                            NAMA SEKOLAH</div>
                                                    </div>
                                                    <div style="display:flex;gap:10px;flex:1;align-items:center;">
                                                        <div
                                                            style="width:36px;height:36px;border-radius:5px;background:white;padding:2px;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                                            <div
                                                                style="width:100%;height:100%;background:repeating-linear-gradient(0deg,#1e3a5f 0px,#1e3a5f 2px,white 2px,white 3px),repeating-linear-gradient(90deg,#1e3a5f 0px,#1e3a5f 2px,white 2px,white 3px);opacity:0.7;">
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div
                                                                style="color:rgba(255,255,255,0.5);font-size:5px;letter-spacing:0.08em;">
                                                                NAMA LENGKAP</div>
                                                            <div
                                                                style="color:white;font-size:7.5px;font-weight:800;margin-top:1px;">
                                                                NAMA SISWA</div>
                                                            <div style="color:#fbbf24;font-size:6px;margin-top:2px;">
                                                                NIS 12345 · Kelas X</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    style="position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#f59e0b,#fbbf24,#f59e0b);">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            {{-- Template 2 --}}
                            <label class="relative cursor-pointer">
                                <input type="radio" name="card_template" value="2"
                                    {{ $currentTemplate == 2 ? 'checked' : '' }} class="peer sr-only">
                                <div
                                    class="border-2 rounded-2xl p-4 transition-all peer-checked:border-emerald-500 peer-checked:bg-emerald-50 border-gray-200 hover:border-gray-300">
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="mt-1 w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-all">
                                            <div
                                                class="w-2.5 h-2.5 rounded-full bg-emerald-500 scale-0 peer-checked:scale-100 transition-transform">
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="text-xs font-black text-gray-900">Template 2</span>
                                                <span
                                                    class="text-[9px] bg-emerald-100 text-emerald-700 font-black px-2 py-0.5 rounded-full uppercase tracking-wider">Foto
                                                    + QR + Ttd Kepsek</span>
                                            </div>
                                            <p class="text-xs text-gray-500 mb-3">Foto siswa di sisi kiri, QR mini di
                                                pojok kanan bawah. Bagian belakang memuat QR besar dan tanda tangan
                                                kepala sekolah berdampingan.</p>
                                            {{-- Mini preview T2 --}}
                                            <div
                                                style="width:100%;max-width:300px;height:90px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#0f2d52,#1e4d7a);position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                                                <div
                                                    style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#10b981,#34d399,#10b981);">
                                                </div>
                                                <div
                                                    style="position:relative;z-index:10;padding:10px 12px;display:flex;flex-direction:column;height:100%;box-sizing:border-box;">
                                                    <div
                                                        style="display:flex;gap:6px;align-items:center;padding-bottom:7px;border-bottom:1px solid rgba(255,255,255,0.15);margin-bottom:7px;">
                                                        <div
                                                            style="width:18px;height:18px;border-radius:50%;background:linear-gradient(135deg,#10b981,#34d399);flex-shrink:0;">
                                                        </div>
                                                        <div style="color:white;font-size:7px;font-weight:800;">NAMA
                                                            SEKOLAH</div>
                                                    </div>
                                                    <div style="display:flex;gap:8px;flex:1;">
                                                        <div
                                                            style="width:28px;height:36px;border-radius:4px;background:rgba(52,211,153,0.2);border:1.5px solid rgba(52,211,153,0.6);flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                                            <svg width="12" height="12"
                                                                fill="rgba(52,211,153,0.6)" viewBox="0 0 24 24">
                                                                <path
                                                                    d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                                                            </svg>
                                                        </div>
                                                        <div style="flex:1;">
                                                            <div style="color:rgba(255,255,255,0.5);font-size:5px;">
                                                                NAMA</div>
                                                            <div style="color:white;font-size:7px;font-weight:800;">
                                                                NAMA SISWA</div>
                                                            <div style="color:#34d399;font-size:6px;margin-top:2px;">
                                                                NIS 12345 · Kelas X</div>
                                                        </div>
                                                        <div
                                                            style="width:14px;height:14px;border-radius:2px;background:white;padding:1px;align-self:flex-end;flex-shrink:0;">
                                                            <div
                                                                style="width:100%;height:100%;background:repeating-linear-gradient(0deg,#0f2d52 0px,#0f2d52 1px,white 1px,white 2px);opacity:0.8;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    style="position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#10b981,#34d399,#10b981);">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            {{-- Template 3 --}}
                            <label class="relative cursor-pointer">
                                <input type="radio" name="card_template" value="3"
                                    {{ $currentTemplate == 3 ? 'checked' : '' }} class="peer sr-only">
                                <div
                                    class="border-2 rounded-2xl p-4 transition-all peer-checked:border-violet-500 peer-checked:bg-violet-50 border-gray-200 hover:border-gray-300">
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="mt-1 w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center shrink-0 transition-all">
                                            <div
                                                class="w-2.5 h-2.5 rounded-full bg-violet-500 scale-0 peer-checked:scale-100 transition-transform">
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="text-xs font-black text-gray-900">Template 3</span>
                                                <span
                                                    class="text-[9px] bg-violet-100 text-violet-700 font-black px-2 py-0.5 rounded-full uppercase tracking-wider">Foto
                                                    + QR sebagai Ttd</span>
                                            </div>
                                            <p class="text-xs text-gray-500 mb-3">Foto siswa di sisi kiri. Bagian
                                                belakang: QR code mewakili tanda tangan kepala sekolah (tanpa tanda
                                                tangan manual). Cocok untuk sekolah yang menggunakan tanda tangan
                                                digital.</p>
                                            {{-- Mini preview T3 --}}
                                            <div
                                                style="width:100%;max-width:300px;height:90px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#1e1b4b,#312e81);position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                                                <div
                                                    style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#8b5cf6,#a78bfa,#8b5cf6);">
                                                </div>
                                                <div
                                                    style="position:relative;z-index:10;padding:10px 12px;display:flex;flex-direction:column;height:100%;box-sizing:border-box;">
                                                    <div
                                                        style="display:flex;gap:6px;align-items:center;padding-bottom:7px;border-bottom:1px solid rgba(255,255,255,0.12);margin-bottom:7px;">
                                                        <div
                                                            style="width:18px;height:18px;border-radius:50%;background:linear-gradient(135deg,#8b5cf6,#a78bfa);flex-shrink:0;">
                                                        </div>
                                                        <div style="color:white;font-size:7px;font-weight:800;">NAMA
                                                            SEKOLAH</div>
                                                    </div>
                                                    <div style="display:flex;gap:8px;flex:1;">
                                                        <div
                                                            style="width:28px;height:36px;border-radius:4px;background:rgba(167,139,250,0.2);border:1.5px solid rgba(167,139,250,0.6);flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                                            <svg width="12" height="12"
                                                                fill="rgba(167,139,250,0.8)" viewBox="0 0 24 24">
                                                                <path
                                                                    d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                                                            </svg>
                                                        </div>
                                                        <div style="flex:1;">
                                                            <div style="color:rgba(255,255,255,0.5);font-size:5px;">
                                                                NAMA</div>
                                                            <div style="color:white;font-size:7px;font-weight:800;">
                                                                NAMA SISWA</div>
                                                            <div style="color:#a78bfa;font-size:6px;margin-top:2px;">
                                                                NIS 12345 · Kelas X</div>
                                                        </div>
                                                        <div
                                                            style="display:flex;flex-direction:column;align-items:center;justify-content:flex-end;width:22px;flex-shrink:0;">
                                                            <div
                                                                style="color:rgba(255,255,255,0.35);font-size:4px;text-align:center;margin-bottom:2px;">
                                                                DIGITAL SIGN</div>
                                                            <div
                                                                style="width:22px;height:22px;border-radius:3px;background:white;padding:1.5px;">
                                                                <div
                                                                    style="width:100%;height:100%;background:repeating-linear-gradient(0deg,#1e1b4b 0px,#1e1b4b 1px,white 1px,white 2px),repeating-linear-gradient(90deg,#1e1b4b 0px,#1e1b4b 1px,white 1px,white 2px);opacity:0.75;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    style="position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#8b5cf6,#a78bfa,#8b5cf6);">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>

                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-sm transition-colors flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Template
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
