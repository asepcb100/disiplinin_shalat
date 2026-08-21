<div x-show="showCreateModal" style="display: none;" class="fixed inset-0 z-[60] overflow-y-auto"
    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    
    <div class="flex items-end sm:items-center justify-center min-h-full p-0 sm:p-4">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showCreateModal = false"></div>

        <div class="relative bg-white w-full sm:w-[500px] sm:rounded-3xl rounded-t-3xl shadow-2xl overflow-hidden mt-12 sm:mt-0"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 sm:scale-100 opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0 sm:scale-100 opacity-100"
        x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95 opacity-0">
        
        <form :action="editMode ? `/extracurriculars/${editId}` : '{{ route('extracurriculars.store') }}'" method="POST">
            @csrf
            <template x-if="editMode">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div class="p-6 border-b border-gray-100 flex items-center justify-between shrink-0">
                <h3 class="text-xl font-black text-gray-900 tracking-tight" x-text="editMode ? 'Edit Ekstrakurikuler' : 'Tambah Ekstrakurikuler'"></h3>
                <button type="button" @click="showCreateModal = false"
                    class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div class="relative">
                    <input type="text" id="floating_name" name="name" x-model="formData.name" required
                        class="block px-4 pb-2.5 pt-5 w-full text-sm font-bold text-gray-900 bg-gray-50 rounded-xl border-transparent appearance-none focus:outline-none focus:ring-0 focus:border-orange-500 peer" placeholder=" " />
                    <label for="floating_name" class="absolute text-[11px] font-black text-gray-500 uppercase tracking-wider duration-300 transform -translate-y-3.5 top-4 z-10 origin-[0] start-4 peer-focus:text-orange-600 peer-placeholder-shown:translate-y-0 peer-focus:-translate-y-3.5">Nama <span class="text-red-500">*</span></label>
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pembina</label>
                    <select name="coach_teacher_id" id="coach-select" x-model="formData.coach_teacher_id"
                        class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-0 transition-all select2-coach">
                        <option value="">Pilih Pembina</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="relative">
                        <select id="floating_day" name="schedule_day" x-model="formData.schedule_day"
                            class="block px-4 pb-2.5 pt-5 w-full text-sm font-bold text-gray-900 bg-gray-50 rounded-xl border-transparent appearance-none focus:outline-none focus:ring-0 focus:border-orange-500 peer">
                            <option value="">Pilih Hari</option>
                            <option value="senin">Senin</option>
                            <option value="selasa">Selasa</option>
                            <option value="rabu">Rabu</option>
                            <option value="kamis">Kamis</option>
                            <option value="jumat">Jumat</option>
                            <option value="sabtu">Sabtu</option>
                            <option value="minggu">Minggu</option>
                        </select>
                        <label for="floating_day" class="absolute text-[11px] font-black text-gray-500 uppercase tracking-wider duration-300 transform -translate-y-3.5 top-4 z-10 origin-[0] start-4 peer-focus:text-orange-600 peer-placeholder-shown:translate-y-0 peer-focus:-translate-y-3.5">Hari Latihan</label>
                    </div>
                    <div class="relative">
                        <input type="time" id="floating_time" name="schedule_time" x-model="formData.schedule_time"
                            class="block px-4 pb-2.5 pt-5 w-full text-sm font-bold text-gray-900 bg-gray-50 rounded-xl border-transparent appearance-none focus:outline-none focus:ring-0 focus:border-orange-500 peer" placeholder=" " />
                        <label for="floating_time" class="absolute text-[11px] font-black text-gray-500 uppercase tracking-wider duration-300 transform -translate-y-3.5 top-4 z-10 origin-[0] start-4 peer-focus:text-orange-600 peer-placeholder-shown:translate-y-0 peer-focus:-translate-y-3.5">Jam Latihan</label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="relative">
                        <input type="text" id="floating_location" name="location" x-model="formData.location"
                            class="block px-4 pb-2.5 pt-5 w-full text-sm font-bold text-gray-900 bg-gray-50 rounded-xl border-transparent appearance-none focus:outline-none focus:ring-0 focus:border-orange-500 peer" placeholder=" " />
                        <label for="floating_location" class="absolute text-[11px] font-black text-gray-500 uppercase tracking-wider duration-300 transform -translate-y-3.5 top-4 z-10 origin-[0] start-4 peer-focus:text-orange-600 peer-placeholder-shown:translate-y-0 peer-focus:-translate-y-3.5">Lokasi</label>
                    </div>
                    <div class="relative">
                        <input type="number" id="floating_quota" name="quota" x-model="formData.quota" min="1"
                            class="block px-4 pb-2.5 pt-5 w-full text-sm font-bold text-gray-900 bg-gray-50 rounded-xl border-transparent appearance-none focus:outline-none focus:ring-0 focus:border-orange-500 peer" placeholder=" " />
                        <label for="floating_quota" class="absolute text-[11px] font-black text-gray-500 uppercase tracking-wider duration-300 transform -translate-y-3.5 top-4 z-10 origin-[0] start-4 peer-focus:text-orange-600 peer-placeholder-shown:translate-y-0 peer-focus:-translate-y-3.5">Kuota (Opsional)</label>
                    </div>
                </div>
                
                <div class="relative">
                    <textarea id="floating_desc" name="description" x-model="formData.description" rows="2"
                        class="block px-4 pb-2.5 pt-5 w-full text-sm font-bold text-gray-900 bg-gray-50 rounded-xl border-transparent appearance-none focus:outline-none focus:ring-0 focus:border-orange-500 peer placeholder-transparent" placeholder="Keterangan ekskul..."></textarea>
                    <label for="floating_desc" class="absolute text-[11px] font-black text-gray-500 uppercase tracking-wider duration-300 transform -translate-y-3.5 top-4 z-10 origin-[0] start-4 peer-focus:text-orange-600 peer-placeholder-shown:translate-y-0 peer-focus:-translate-y-3.5">Keterangan</label>
                </div>

                <div>
                    <label class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" x-model="formData.is_active"
                            class="w-5 h-5 text-orange-500 border-gray-300 rounded focus:ring-orange-500">
                        <div class="flex flex-col">
                            <span class="text-sm font-black text-gray-900">Ekskul Aktif</span>
                            <span class="text-[10px] font-bold text-gray-500">Tandai jika ekskul ini masih berjalan di tahun ajaran ini</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="p-6 pb-8 sm:pb-6 border-t border-gray-100 bg-gray-50/50">
                <button type="submit"
                    class="w-full py-3.5 bg-orange-500 text-white rounded-xl text-sm font-black hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/30 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Data
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
