<x-app-layout>
    @push('styles')
    <style>
        .schedule-grid { border-collapse: collapse; width: 100%; }
        .schedule-grid th, .schedule-grid td { border: 1px solid #e2e8f0; padding: 0; text-align: center; vertical-align: top; }
        .schedule-grid thead th { background: #f8fafc; padding: 0.5rem; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .schedule-grid tbody tr:nth-child(odd) td { background-color: #f8fafc; }
        .schedule-grid tbody tr:nth-child(even) td { background-color: #ffffff; }
        .schedule-grid .time-cell { width: 90px; padding: 0.35rem 0.5rem !important; background: #f1f5f9 !important; vertical-align: middle; }
        .schedule-grid .time-cell .time-label { font-size: 0.65rem; font-weight: 900; color: #334155; }
        .schedule-grid .time-cell .time-sub { font-size: 0.55rem; font-weight: 700; color: #94a3b8; }

        .slot-cell { min-height: 60px; cursor: pointer; transition: background 0.15s; position: relative; }
        .slot-cell:hover { background-color: #ede9fe !important; }
        .slot-empty { display: flex; align-items: center; justify-content: center; min-height: 60px; color: #cbd5e1; }
        .slot-empty:hover { color: #7c3aed; }

        .slot-filled { padding: 0.3rem; min-height: 60px; display: flex; flex-direction: column; justify-content: center; gap: 0.15rem; }
        .slot-filled .subject-badge { font-size: 0.55rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.03em; padding: 0.1rem 0.3rem; border-radius: 0.25rem; display: inline-block; width: fit-content; margin: 0 auto; }
        .slot-filled .subject-name { font-size: 0.65rem; font-weight: 800; color: #1e293b; line-height: 1.2; }
        .slot-filled .teacher-name { font-size: 0.55rem; font-weight: 600; color: #64748b; }
        .slot-filled .merge-badge { font-size: 0.5rem; font-weight: 900; color: #7c3aed; background: #ede9fe; padding: 0.05rem 0.25rem; border-radius: 0.2rem; display: inline-block; margin: 0 auto; }

        .break-row td { background-color: #fff7ed !important; }
        .break-label { color: #ea580c; font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.4rem; }

        /* Popover */
        .popover-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.15); z-index: 60; }
        .popover-panel { position: fixed; z-index: 70; background: white; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 1.25rem; width: 320px; }

        /* Nav tabs scrollable */
        .tabs-scroll { overflow-x: auto; -ms-overflow-style: none; scrollbar-width: none; }
        .tabs-scroll::-webkit-scrollbar { display: none; }

        /* Conflict badge */
        .conflict-dot { position: absolute; top: 2px; right: 2px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 1.5px solid white; }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="scheduleManager()" x-init="init()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-5">
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Penyusunan Jadwal</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5" x-text="yearLabel"></p>
            </div>
            <div class="relative" x-data="{ showPreviewMenu: false }">
                <button @click="showPreviewMenu = !showPreviewMenu" @click.away="showPreviewMenu = false" class="px-4 py-2.5 bg-slate-800 text-white text-xs font-black rounded-xl shadow-md hover:bg-slate-900 transition-colors shrink-0 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Preview Jadwal
                    <svg class="w-3 h-3 ml-1 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="showPreviewMenu" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95">
                    <a href="{{ route('schedules.preview.all') }}" target="_blank" class="block px-4 py-3 text-xs font-bold text-gray-700 hover:bg-slate-50 hover:text-purple-600 border-b border-gray-50 transition-colors">Jadwal Semuanya</a>
                    <button @click="showClassPreviewModal = true; showPreviewMenu = false" class="w-full text-left block px-4 py-3 text-xs font-bold text-gray-700 hover:bg-slate-50 hover:text-purple-600 border-b border-gray-50 transition-colors">Jadwal Kelas...</button>
                    <button @click="showTeacherPreviewModal = true; showPreviewMenu = false" class="w-full text-left block px-4 py-3 text-xs font-bold text-gray-700 hover:bg-slate-50 hover:text-purple-600 transition-colors">Jadwal Guru...</button>
                </div>
            </div>

            <button @click="showTeacherPanel = true" class="px-4 py-2.5 bg-purple-600 text-white text-xs font-black rounded-xl shadow-md hover:bg-purple-700 transition-colors shrink-0 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Cek Beban Guru
            </button>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-5 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        @if($schedules->isEmpty())
            <div class="p-12 flex flex-col items-center justify-center text-center bg-white rounded-3xl shadow-sm border border-gray-200">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Jadwal</h3>
                <p class="text-xs font-bold text-gray-500 mb-4">Buat jadwal untuk kelas pertama Anda.</p>
                <a href="{{ route('schedules.create') }}" class="px-6 py-3 bg-purple-600 text-white text-xs font-black rounded-xl shadow-md hover:bg-purple-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Jadwal Kelas
                </a>
            </div>
        @else
        <div class="bg-gray-50 flex-1 h-full flex flex-col relative rounded-tl-3xl shadow-[inset_0_4px_6px_rgba(0,0,0,0.05)]">
            <div class="px-6 py-5 shrink-0 flex items-center justify-between border-b border-gray-200/60 bg-white/50 backdrop-blur-xl">
                <div>
                    <h2 class="text-xl font-black text-gray-800 tracking-tight">Atur Jadwal</h2>
                    <p class="text-xs font-bold text-gray-500 mt-0.5" x-text="yearLabel"></p>
                </div>
            </div>

            <!-- Scrollable Content -->
            <div class="p-2 overflow-y-auto flex-1">

            <!-- Master Grid -->
            <template x-for="(dayLabel, dayKey) in days" :key="dayKey">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-4">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-black text-gray-800" x-text="dayLabel"></h3>
                    </div>
                    <div class="overflow-x-auto relative pb-2">
                        <table class="schedule-grid w-max border-collapse">
                            <thead>
                                <tr>
                                    <th class="time-cell sticky left-0 bg-white z-20 shadow-[2px_0_5px_rgba(0,0,0,0.05)] border-b border-gray-200 px-2 py-2" style="width: 90px; min-width: 90px; max-width: 90px;">Waktu</th>
                                    <template x-for="schedule in schedules" :key="schedule.id">
                                        <th x-text="schedule.class_name" class="border-b border-gray-200 px-2 py-2 text-[11px] font-black text-gray-600 bg-white text-center" style="width: 140px; min-width: 140px; max-width: 140px;"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="slot in timeSlots" :key="slot.id">
                                    <tr :class="slot.is_break ? 'bg-orange-50/50' : 'hover:bg-gray-50/50 transition-colors border-b border-gray-100'">
                                        <td class="time-cell sticky left-0 bg-white z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)] border-r border-gray-100 p-2 align-top" style="width: 90px; min-width: 90px; max-width: 90px;">
                                            <div class="text-[11px] font-black text-gray-800 leading-tight" x-text="slot.start + ' - ' + slot.end"></div>
                                            <div class="text-[9px] font-bold text-gray-400 uppercase mt-0.5" x-text="slot.label || ('Jam ke-' + slot.sequence)"></div>
                                        </td>
                                        <template x-if="slot.is_break">
                                            <td :colspan="schedules.length" class="p-2 relative border-b border-orange-100">
                                                <div class="flex items-center justify-center text-[10px] font-black text-orange-600 tracking-widest uppercase opacity-80 sticky left-0 right-0 w-full" style="width: calc(100vw - 300px); justify-content: center;">
                                                    ☕ <span class="ml-1">Istirahat</span>
                                                </div>
                                            </td>
                                        </template>
                                        <template x-if="!slot.is_break">
                                            <template x-for="schedule in schedules" :key="schedule.id">
                                                <td class="p-1 border-r border-gray-100 align-top h-full" style="width: 140px; min-width: 140px; max-width: 140px;">
                                                    <div class="slot-cell h-full w-full rounded-lg cursor-pointer transition-all min-h-[64px]"
                                                         :class="{ 'ring-2 ring-purple-400 ring-offset-1 bg-purple-50/40': dragOverKey === dayKey + '_' + slot.id + '_' + schedule.id }"
                                                         @click="openPopover(dayKey, slot, schedule, $event)"
                                                         @dragover.prevent="onDragOver(dayKey, slot, schedule)"
                                                         @dragleave="onDragLeave(dayKey, slot, schedule)"
                                                         @drop.prevent="onDrop(dayKey, slot, schedule)">
                                                        <!-- Filled -->
                                                        <template x-if="getEntry(dayKey, slot.id, schedule.id)">
                                                            <div class="h-full w-full rounded-lg p-2 flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group"
                                                                 draggable="true"
                                                                 @dragstart="onDragStart($event, dayKey, slot, schedule)"
                                                                 @dragend="onDragEnd()"
                                                                 :style="'background-color: ' + (getEntry(dayKey, slot.id, schedule.id).subject_color || '#6366f1') + '15; border-left: 3px solid ' + (getEntry(dayKey, slot.id, schedule.id).subject_color || '#6366f1')">
                                                                
                                                                <!-- Hand cursor on hover: signals the entry can be dragged -->
                                                                <span class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity duration-150 pointer-events-none z-10">
                                                                    <svg class="w-4 h-4 text-gray-500 drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24">
                                                                        <path d="M9 11V5.5a1.5 1.5 0 013 0V11m0-.5V4.5a1.5 1.5 0 013 0V11m0-.5V6.5a1.5 1.5 0 013 0V14a7 7 0 01-7 7h-1.5a6 6 0 01-4.76-2.34l-3.2-4a1.5 1.5 0 012.34-1.86L9 14.5V11z"></path>
                                                                    </svg>
                                                                </span>

                                                                <div class="flex flex-col gap-0.5 pr-5">
                                                                    <template x-if="getEntry(dayKey, slot.id, schedule.id).merge_group_id">
                                                                        <span class="text-[8px] font-black uppercase px-1.5 py-0.5 rounded bg-black/5 text-gray-600 inline-block w-max mb-0.5">🔗 MERGER</span>
                                                                    </template>
                                                                    <span class="text-[11px] font-black text-gray-800 leading-tight" x-text="getEntry(dayKey, slot.id, schedule.id).subject_name"></span>
                                                                    <span class="text-[9px] font-bold text-gray-500 line-clamp-2" x-text="getEntry(dayKey, slot.id, schedule.id).teacher_name || '-'"></span>
                                                                </div>
                                                                
                                                                <template x-if="getEntry(dayKey, slot.id, schedule.id).merged_classes && getEntry(dayKey, slot.id, schedule.id).merged_classes.length > 0">
                                                                    <div class="mt-1 text-[8px] font-bold text-gray-400 pt-1 border-t border-black/5">
                                                                        <span x-text="'+ ' + getEntry(dayKey, slot.id, schedule.id).merged_classes.join(', ')"></span>
                                                                    </div>
                                                                </template>

                                                                <template x-if="getEntry(dayKey, slot.id, schedule.id).has_conflict">
                                                                    <div class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-red-500 shadow-[0_0_0_2px_rgba(254,226,226,1)] animate-pulse"></div>
                                                                </template>
                                                            </div>
                                                        </template>
                                                        <!-- Empty -->
                                                        <template x-if="!getEntry(dayKey, slot.id, schedule.id)">
                                                            <div class="h-full w-full rounded-lg border border-dashed border-gray-200 bg-gray-50/50 hover:bg-gray-100 hover:border-purple-300 flex items-center justify-center text-gray-300 hover:text-purple-400 transition-colors">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </td>
                                            </template>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
            </div>
            
            <!-- Conflict Alert Banner -->
            <template x-if="conflicts.length > 0">
                <div class="mt-4 bg-red-50 border border-red-200 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                        <span class="text-sm font-black text-red-700" x-text="conflicts.length + ' Bentrok Terdeteksi'"></span>
                    </div>
                    <template x-for="(c, ci) in conflicts" :key="ci">
                        <p class="text-xs font-bold text-red-600 ml-7" x-text="'• ' + c"></p>
                    </template>
                </div>
            </template>

            <!-- Popover -->
            <template x-if="popover.show">
                <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="closePopover()"></div>
                    <div class="relative bg-white w-full max-w-sm rounded-[2rem] shadow-2xl p-6 overflow-visible flex flex-col">
                        <h4 class="text-xs font-black text-gray-500 uppercase tracking-wider mb-3">
                            <span x-text="popover.dayLabel + ', ' + popover.slotLabel"></span>
                            <span class="block text-[10px] text-purple-600 mt-1" x-text="popover.className"></span>
                        </h4>

                        <!-- Merger toggle -->
                        <label class="flex items-center gap-2 mb-4 cursor-pointer p-2 rounded-lg hover:bg-gray-50 border border-gray-100">
                            <input type="checkbox" x-model="popover.isMerger" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                            <span class="text-xs font-bold text-gray-700">Jadwal Merger (Gabung Kelas)</span>
                        </label>

                        <!-- Copy from last toggle -->
                        <template x-if="popover.canCopy">
                            <label class="flex items-center gap-2 mb-4 bg-amber-50 p-3 rounded-xl border border-amber-200 cursor-pointer hover:bg-amber-100 transition-colors">
                                <input type="checkbox" x-model="popover.useCopy" class="w-4 h-4 text-amber-600 border-amber-300 rounded focus:ring-amber-500">
                                <span class="text-xs font-bold text-amber-800">Salin Guru & Mapel dari jam sebelumnya</span>
                            </label>
                        </template>

                        <!-- Partner classes (if merger) -->
                        <template x-if="popover.isMerger">
                            <div class="mb-3">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Kelas Partner</label>
                                <div class="max-h-28 overflow-y-auto space-y-1 border border-gray-100 rounded-xl p-2">
                                    <template x-for="s in schedules.filter(s => s.id != popover.scheduleId)" :key="s.id">
                                        <label class="flex items-center gap-2 cursor-pointer p-1 rounded-lg hover:bg-gray-50">
                                            <input type="checkbox" :value="s.id" x-model="popover.partnerIds" class="w-3.5 h-3.5 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                            <span class="text-xs font-bold text-gray-700" x-text="s.class_name"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Fields -->
                        <div x-show="!popover.useCopy">
                            <!-- Teacher -->
                            <div class="mb-3">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Guru Pengajar</label>
                                <select x-ref="teacherSel" class="w-full teacher-select"></select>
                            </div>

                            <!-- Subject -->
                            <div class="mb-3">
                                <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                                <select x-ref="subSel" class="w-full subject-select"></select>
                            </div>
                        </div>

                        <!-- Conflict warning in popover -->
                        <template x-if="popover.conflictMsg">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-2 mb-3">
                                <p class="text-[10px] font-bold text-red-600 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path></svg>
                                    <span x-text="popover.conflictMsg"></span>
                                </p>
                            </div>
                        </template>

                        <!-- Actions -->
                        <div class="flex gap-2 pt-2">
                            <template x-if="popover.entryId">
                                <button @click="deleteCurrentEntry()" class="px-3 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-black hover:bg-red-100 transition-colors">Hapus</button>
                            </template>
                            <div class="flex-1"></div>
                            <button @click="closePopover()" class="px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-black hover:bg-gray-200 transition-colors">Batal</button>
                            <button @click="saveCurrentEntry()" :disabled="(!popover.useCopy && !popover.subjectId) || popover.saving" class="px-4 py-2 bg-purple-600 text-white rounded-xl text-xs font-black shadow-md hover:bg-purple-700 transition-colors disabled:opacity-50">
                                <span x-text="popover.saving ? 'Menyimpan...' : 'Simpan'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        <!-- Offcanvas Teacher Load Panel -->
        <div x-show="showTeacherPanel" 
             style="display: none;" 
             class="fixed inset-0 z-50 flex justify-end">
            
            <!-- Backdrop -->
            <div x-show="showTeacherPanel"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"
                 @click="showTeacherPanel = false"></div>

            <!-- Panel -->
            <div x-show="showTeacherPanel"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="relative flex w-full max-w-lg flex-col bg-white shadow-2xl h-full border-l border-gray-200">
                
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-lg font-black text-gray-800">Cek Beban Guru</h2>
                    <button @click="showTeacherPanel = false" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="flex-1 overflow-y-auto p-5 space-y-4">
                    <template x-for="summary in teacherLoadSummary()" :key="summary.id">
                        <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <h3 class="text-sm font-black text-gray-800" x-text="summary.name"></h3>
                                <div class="text-right shrink-0">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Beban</p>
                                    <p class="text-lg font-black text-gray-900 leading-none"><span x-text="summary.totalTarget"></span> <span class="text-[10px]">JP</span></p>
                                </div>
                            </div>
                            
                            <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
                                <table class="w-full text-left text-[10px] sm:text-xs">
                                    <thead class="bg-slate-800 text-white font-black uppercase tracking-wider">
                                        <tr>
                                            <th class="px-3 py-2.5 border-b border-slate-700">Kelas</th>
                                            <th class="px-3 py-2.5 border-b border-slate-700">Mapel</th>
                                            <th class="px-3 py-2.5 border-b border-slate-700 text-center">Beban</th>
                                            <th class="px-3 py-2.5 border-b border-slate-700 text-center">Sudah</th>
                                            <th class="px-3 py-2.5 border-b border-slate-700 text-center">Sisa</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <template x-for="(load, index) in summary.loads">
                                            <tr :class="index % 2 === 1 ? 'bg-slate-50' : 'bg-white'" class="hover:bg-slate-100 transition-colors">
                                                <td class="px-3 py-2.5 font-bold text-slate-900 whitespace-nowrap" x-text="load.className"></td>
                                                <td class="px-3 py-2.5 font-bold text-slate-900" x-text="load.subjName"></td>
                                                <td class="px-3 py-2.5 font-black text-center text-slate-900" x-text="load.target"></td>
                                                <td class="px-3 py-2.5 font-black text-center text-purple-700" x-text="load.scheduled"></td>
                                                <td class="px-3 py-2.5 font-black text-center" :class="load.remaining > 0 ? 'text-orange-600' : 'text-emerald-600'" x-text="load.remaining"></td>
                                            </tr>
                                        </template>
                                        <template x-if="summary.loads.length === 0">
                                            <tr>
                                                <td colspan="5" class="px-3 py-4 text-center text-slate-400 font-bold italic">Belum ada beban mengajar</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot x-show="summary.loads.length > 0" class="bg-slate-100 border-t-2 border-slate-300 font-black">
                                        <tr>
                                            <td class="px-3 py-2.5 text-slate-900" colspan="2">Total</td>
                                            <td class="px-3 py-2.5 text-center text-slate-900" x-text="summary.totalTarget"></td>
                                            <td class="px-3 py-2.5 text-center text-purple-700" x-text="summary.totalScheduled"></td>
                                            <td class="px-3 py-2.5 text-center" :class="summary.totalRemaining > 0 ? 'text-orange-600' : 'text-emerald-600'" x-text="summary.totalRemaining"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        <!-- Class Preview Modal -->
        <div x-show="showClassPreviewModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center">
            <div x-show="showClassPreviewModal" x-transition.opacity class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showClassPreviewModal = false"></div>
            <div x-show="showClassPreviewModal" x-transition.scale class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 overflow-hidden border border-gray-100">
                <h3 class="text-lg font-black text-gray-800 mb-4">Pilih Kelas</h3>
                <select x-model="previewClassId" class="w-full bg-gray-50 border-gray-200 rounded-xl px-3 py-2 text-sm font-bold text-gray-700 mb-4 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                    <option value="">-- Pilih Kelas --</option>
                    <template x-for="sched in schedules" :key="sched.id">
                        <option :value="sched.class_id" x-text="sched.class_name"></option>
                    </template>
                </select>
                <div class="flex justify-end gap-2">
                    <button @click="showClassPreviewModal = false" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-black hover:bg-gray-200 transition-colors">Batal</button>
                    <button @click="if(previewClassId) { window.open('/schedules/preview/class/' + previewClassId, '_blank'); showClassPreviewModal = false; }" 
                            class="px-4 py-2 bg-purple-600 text-white rounded-xl text-xs font-black shadow-md hover:bg-purple-700 transition-colors disabled:opacity-50"
                            :disabled="!previewClassId">Lihat Preview</button>
                </div>
            </div>
        </div>

        <!-- Teacher Preview Modal -->
        <div x-show="showTeacherPreviewModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center">
            <div x-show="showTeacherPreviewModal" x-transition.opacity class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showTeacherPreviewModal = false"></div>
            <div x-show="showTeacherPreviewModal" x-transition.scale class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 overflow-hidden border border-gray-100">
                <h3 class="text-lg font-black text-gray-800 mb-4">Pilih Guru</h3>
                <select x-model="previewTeacherId" class="w-full bg-gray-50 border-gray-200 rounded-xl px-3 py-2 text-sm font-bold text-gray-700 mb-4 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                    <option value="">-- Pilih Guru --</option>
                    <template x-for="t in allTeachers" :key="t.id">
                        <option :value="t.id" x-text="t.name"></option>
                    </template>
                </select>
                <div class="flex justify-end gap-2">
                    <button @click="showTeacherPreviewModal = false" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-black hover:bg-gray-200 transition-colors">Batal</button>
                    <button @click="if(previewTeacherId) { window.open('/schedules/preview/teacher/' + previewTeacherId, '_blank'); showTeacherPreviewModal = false; }" 
                            class="px-4 py-2 bg-purple-600 text-white rounded-xl text-xs font-black shadow-md hover:bg-purple-700 transition-colors disabled:opacity-50"
                            :disabled="!previewTeacherId">Lihat Preview</button>
                </div>
            </div>
        </div>
        @endif
    </div>

    @push('scripts')
    <script>
        function scheduleManager() {
            return {
                allGridData: @json($allGridData ?? new \stdClass()),
                conflicts: @json($conflicts ?? []),
                yearLabel: @json($yearLabel ?? 'Tidak ada tahun ajaran aktif'),

                schedules: @json($schedulesJson),

                teachers: @json($teachersJson),

                allTeachers: @json($teachersJson),

                allSubjects: @json($subjects),

                timeSlots: @json($timeSlotsJson),

                days: @json($days ?? []),

                popover: {
                    show: false, x: 0, y: 0,
                    dayKey: '', dayLabel: '', slotId: '', slotLabel: '',
                    subjectId: '', teacherId: '', scheduleId: '', entryId: null,
                    className: '', classId: null,
                    isMerger: false, partnerIds: [],
                    conflictMsg: '', saving: false, canCopy: false, useCopy: false,
                    copiedScheduleId: '', copiedSubjectId: '', copiedTeacherId: '',
                },
                occupiedSlotInfo: { schedules: {}, teachers: {} },

                showTeacherPanel: false,
                showClassPreviewModal: false,
                previewClassId: '',
                showTeacherPreviewModal: false,
                previewTeacherId: '',

                teacherLoadSummary() {
                    const summaries = this.allTeachers.map(t => {
                        const loads = (t.loads || []).map(load => ({
                            className: load.class_name,
                            subjName: load.subject_name,
                            target: load.target,
                            scheduled: load.scheduled,
                            remaining: load.remaining,
                        }));

                        return {
                            id: t.id,
                            name: t.name,
                            loads: loads,
                            totalTarget: t.total_hours,
                            totalScheduled: t.scheduled_hours,
                            totalRemaining: t.remaining_hours
                        };
                    });

                    return summaries.sort((a, b) => b.totalRemaining - a.totalRemaining);
                },

                lastUsed: {
                    subjectId: '',
                    teacherId: ''
                },

                _openingPopover: false,

                // Drag & drop: geser entri jadwal antar sel
                dragSource: null,
                dragOverKey: '',
                moving: false,

                init() {
                    this.$watch('popover.teacherId', (newVal, oldVal) => {
                        if (newVal !== oldVal && !this._openingPopover) {
                            this.checkTeacherConflict();
                            this.popover.subjectId = '';
                            this.$nextTick(() => {
                                this.populateSubjectSelect('');
                            });
                        } else if (newVal !== oldVal) {
                            this.checkTeacherConflict();
                        }
                    });
                    this.$watch('popover.useCopy', () => {
                        this.$nextTick(() => {
                            if (!this.popover.useCopy) {
                                this.populateTeacherSelect(this.popover.teacherId || '');
                                this.populateSubjectSelect(this.popover.subjectId || '');
                            }
                        });
                    });
                    if (sessionStorage.getItem('swal_success')) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: sessionStorage.getItem('swal_success'),
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            customClass: { popup: 'rounded-xl' }
                        });
                        sessionStorage.removeItem('swal_success');
                    }
                },

                getEntry(dayKey, slotId, scheduleId) {
                    const key = dayKey + '_' + slotId + '_' + scheduleId;
                    return this.allGridData[key] || null;
                },

                cellKey(dayKey, slotId, scheduleId) {
                    return dayKey + '_' + slotId + '_' + scheduleId;
                },

                onDragStart(event, dayKey, slot, schedule) {
                    if (slot.is_break) {
                        event.preventDefault();
                        return;
                    }

                    const entry = this.getEntry(dayKey, slot.id, schedule.id);
                    if (!entry) {
                        event.preventDefault();
                        return;
                    }

                    this.dragSource = { entryId: entry.id, fromDayKey: dayKey, fromSlotId: slot.id };
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', entry.id);
                },

                onDragOver(dayKey, slot, schedule) {
                    if (!this.dragSource || slot.is_break) return;

                    const key = this.cellKey(dayKey, slot.id, schedule.id);
                    if (key === this.dragOverKey) return;

                    this.dragOverKey = key;
                },

                onDragLeave(dayKey, slot, schedule) {
                    const key = this.cellKey(dayKey, slot.id, schedule.id);
                    if (this.dragOverKey === key) {
                        this.dragOverKey = '';
                    }
                },

                onDragEnd() {
                    this.dragSource = null;
                    this.dragOverKey = '';
                },

                async onDrop(dayKey, slot, schedule) {
                    this.dragOverKey = '';

                    if (!this.dragSource || slot.is_break || this.moving) return;

                    const source = this.dragSource;
                    this.dragSource = null;

                    if (source.fromDayKey === dayKey && source.fromSlotId === slot.id) return;

                    const previousGridData = this.allGridData;
                    const previousConflicts = this.conflicts;

                    // Optimistic move so the grid feels instant
                    const fromKey = this.cellKey(source.fromDayKey, source.fromSlotId, this.scheduleIdOfEntry(source.entryId));
                    const toKey = this.cellKey(dayKey, slot.id, schedule.id);
                    const moved = this.allGridData[fromKey];
                    if (moved) {
                        this.allGridData = { ...this.allGridData };
                        delete this.allGridData[fromKey];
                        this.allGridData[toKey] = { ...moved };
                    }

                    this.moving = true;

                    try {
                        const res = await fetch('{{ route("schedules.move-entry") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                entry_id: source.entryId,
                                day_of_week: dayKey,
                                time_slot_id: slot.id,
                            })
                        });

                        const data = await res.json();

                        if (!res.ok || !data.success) {
                            this.allGridData = previousGridData;
                            this.conflicts = previousConflicts;
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: data.message || 'Gagal memindahkan jadwal.',
                                showConfirmButton: false,
                                timer: 3000,
                                customClass: { popup: 'rounded-xl' }
                            });
                            return;
                        }

                        // Server is the source of truth for the grid and conflicts
                        this.allGridData = data.allGridData;
                        this.conflicts = data.conflicts || [];

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message,
                            showConfirmButton: false,
                            timer: 1500,
                            timerProgressBar: true,
                            customClass: { popup: 'rounded-xl' }
                        });
                    } catch (e) {
                        this.allGridData = previousGridData;
                        this.conflicts = previousConflicts;
                        console.error('Failed to move schedule entry', e);
                    } finally {
                        this.moving = false;
                    }
                },

                scheduleIdOfEntry(entryId) {
                    for (const key in this.allGridData) {
                        if (this.allGridData[key].id === entryId) {
                            return this.allGridData[key].schedule_id;
                        }
                    }
                    return null;
                },

                filteredTeachers() {
                    if (!this.popover.classId) return this.allTeachers;
                    const filtered = this.allTeachers.filter(t => {
                        return t.loads && t.loads.some(l => l.class_room_id == this.popover.classId);
                    });
                    if (this.popover.teacherId && !filtered.some(t => t.id == this.popover.teacherId)) {
                        const current = this.allTeachers.find(t => t.id == this.popover.teacherId);
                        if (current) filtered.push(current);
                    }
                    return filtered;
                },

                isTeacherFulfilled(teacherId) {
                    if (!this.popover.classId) return false;
                    const teacher = this.allTeachers.find(t => t.id == teacherId);
                    if (!teacher || !teacher.loads) return false;

                    const loadsForClass = teacher.loads.filter(l => l.class_room_id == this.popover.classId);
                    if (loadsForClass.length === 0) return true;

                    let maxHours = 0;
                    for (const load of loadsForClass) maxHours += (load.target || 0);

                    let scheduledHours = 0;
                    for (const key in this.allGridData) {
                        const entry = this.allGridData[key];
                        if (this.popover.entryId && entry.id === this.popover.entryId) continue;

                        const sched = this.schedules.find(s => s.id == entry.schedule_id);
                        if (sched && sched.class_id == this.popover.classId && entry.teacher_id == teacherId) {
                            scheduledHours++;
                        }
                    }

                    return scheduledHours >= maxHours;
                },

                filteredSubjects() {
                    if (!this.popover.teacherId) return this.allSubjects;
                    const t = this.allTeachers.find(t => t.id == this.popover.teacherId);
                    if (!t) return this.allSubjects;

                    const validSubjectIds = t.loads
                        .filter(load => load.class_room_id == this.popover.classId)
                        .map(load => load.subject_id);

                    const filtered = this.allSubjects.filter(sub => validSubjectIds.includes(sub.id));
                    if (this.popover.subjectId && !filtered.some(s => s.id == this.popover.subjectId)) {
                        const current = this.allSubjects.find(s => s.id == this.popover.subjectId);
                        if (current) filtered.push(current);
                    }
                    return filtered;
                },

                populateTeacherSelect(selectValue) {
                    const el = this.$refs.teacherSel;
                    if (!el) return;
                    const self = this;
                    const teachers = this.filteredTeachers();
                    let html = '<option value="">- Pilih Guru -</option>';
                    teachers.forEach(t => {
                        const disabled = (this.occupiedSlotInfo.teachers[t.id] !== undefined && this.occupiedSlotInfo.teachers[t.id] !== this.popover.className) || (this.isTeacherFulfilled(t.id) && t.id != this.popover.teacherId);
                        let label = t.name;
                        if (this.occupiedSlotInfo.teachers[t.id] && this.occupiedSlotInfo.teachers[t.id] !== this.popover.className) label += ' (Terisi: ' + this.occupiedSlotInfo.teachers[t.id] + ')';
                        if (this.isTeacherFulfilled(t.id) && (!this.occupiedSlotInfo.teachers[t.id] || this.occupiedSlotInfo.teachers[t.id] === this.popover.className) && t.id != this.popover.teacherId) label += ' (Jam Terpenuhi)';
                        html += '<option value="' + t.id + '"' + (disabled ? ' disabled' : '') + '>' + label + '</option>';
                    });
                    if ($(el).data('select2')) $(el).select2('destroy');
                    el.innerHTML = html;
                    this.$nextTick(() => {
                        if ($.fn.select2) {
                            $(el).select2({
                                width: '100%',
                                dropdownParent: $(el).closest('.relative'),
                                language: { noResults: () => 'Tidak ditemukan' }
                            }).on('change', function() { self.popover.teacherId = $(this).val() || ''; });
                        }
                        $(el).val(selectValue).trigger('change.select2');
                    });
                },

                populateSubjectSelect(selectValue) {
                    const el = this.$refs.subSel;
                    if (!el) return;
                    const self = this;
                    const subjects = this.filteredSubjects();
                    let html = '<option value="">- Pilih Mapel -</option>';
                    subjects.forEach(sub => { html += '<option value="' + sub.id + '">' + sub.name + '</option>'; });
                    if ($(el).data('select2')) $(el).select2('destroy');
                    el.innerHTML = html;
                    this.$nextTick(() => {
                        if ($.fn.select2) {
                            $(el).select2({
                                width: '100%',
                                dropdownParent: $(el).closest('.relative'),
                                language: { noResults: () => 'Tidak ditemukan' }
                            }).on('change', function() { self.popover.subjectId = $(this).val() || ''; });
                        }
                        $(el).val(selectValue).trigger('change.select2');
                    });
                },

                getRemainingHours(teacherId, classId, subjectId) {
                    const teacher = this.allTeachers.find(t => t.id == teacherId);
                    if (!teacher || !teacher.loads) return 0;
                    
                    const load = teacher.loads.find(l => l.class_room_id == classId && l.subject_id == subjectId);
                    if (!load) return 0;

                    const maxHours = load.target || 0;
                    let scheduledHours = 0;

                    for (const key in this.allGridData) {
                        const entry = this.allGridData[key];
                        if (this.popover.entryId && entry.id === this.popover.entryId) continue;

                        const sched = this.schedules.find(s => s.id == entry.schedule_id);
                        if (sched && sched.class_id == classId && entry.teacher_id == teacherId && entry.subject_id == subjectId) {
                            scheduledHours++;
                        }
                    }

                    return maxHours - scheduledHours;
                },

                async fetchOccupiedSlots(dayKey, slotId, excludeEntryId) {
                    this.occupiedSlotInfo = { schedules: {}, teachers: {} };
                    try {
                        const url = new URL('/schedules/slot-occupied', window.location.origin);
                        url.searchParams.append('day_of_week', dayKey);
                        url.searchParams.append('time_slot_id', slotId);
                        if (excludeEntryId) url.searchParams.append('exclude_entry_id', excludeEntryId);
                        
                        const res = await fetch(url);
                        this.occupiedSlotInfo = await res.json();
                    } catch (e) {
                        console.error('Failed to fetch slot occupied status', e);
                    }
                },

                async openPopover(dayKey, slot, schedule, event) {
                    if (slot.is_break) return;

                    const entry = this.getEntry(dayKey, slot.id, schedule.id);
                    const isNew = !entry;
                    let copied = false;
                    
                    let targetSubjectId = '';
                    let targetTeacherId = '';

                    if (isNew) {
                        const currentIndex = this.timeSlots.findIndex(s => s.id === slot.id);
                        let previousEntry = null;
                        
                        for (let i = currentIndex - 1; i >= 0; i--) {
                            const prevSlot = this.timeSlots[i];
                            if (prevSlot.is_break) continue;
                            
                            const e = this.getEntry(dayKey, prevSlot.id, schedule.id);
                            if (e) {
                                previousEntry = e;
                                break;
                            }
                        }

                        if (previousEntry && previousEntry.teacher_id) {
                            targetTeacherId = previousEntry.teacher_id;
                            targetSubjectId = previousEntry.subject_id;
                            copied = true;
                        } 
                        else if (this.lastUsed.teacherId) {
                            targetTeacherId = this.lastUsed.teacherId;
                            targetSubjectId = this.lastUsed.subjectId;
                            copied = true;
                        }
                    }

                    await this.fetchOccupiedSlots(dayKey, slot.id, entry ? entry.id : null);

                    this._openingPopover = true;
                    this.popover = {
                        show: true,
                        dayKey: dayKey,
                        dayLabel: this.days[dayKey],
                        slotId: slot.id,
                        slotLabel: slot.start + ' - ' + slot.end,
                        scheduleId: schedule.id,
                        className: schedule.class_name,
                        classId: schedule.class_id,
                        subjectId: entry ? entry.subject_id : '',
                        teacherId: entry ? entry.teacher_id : '',
                        entryId: entry ? entry.id : null,
                        isMerger: entry ? !!entry.merge_group_id : false,
                        partnerIds: [],
                        conflictMsg: '',
                        saving: false,
                        canCopy: copied,
                        useCopy: copied,
                        copiedSubjectId: targetSubjectId,
                        copiedTeacherId: targetTeacherId,
                    };

                    this.$nextTick(() => {
                        this.populateTeacherSelect(this.popover.teacherId || '');
                        this.populateSubjectSelect(this.popover.subjectId || '');
                        this._openingPopover = false;
                    });
                },

                closePopover() {
                    if (this.$refs.teacherSel && $(this.$refs.teacherSel).data('select2')) {
                        $(this.$refs.teacherSel).select2('destroy');
                    }
                    if (this.$refs.subSel && $(this.$refs.subSel).data('select2')) {
                        $(this.$refs.subSel).select2('destroy');
                    }
                    this.popover.show = false;
                },

                async checkTeacherConflict() {
                    this.popover.conflictMsg = '';
                    if (!this.popover.teacherId) return;

                    try {
                        const res = await fetch('{{ route("schedules.check-conflict") }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({
                                teacher_id: this.popover.teacherId,
                                day_of_week: this.popover.dayKey,
                                time_slot_id: this.popover.slotId,
                                exclude_entry_id: this.popover.entryId,
                            })
                        });
                        const data = await res.json();
                        if (data.has_conflict) {
                            const details = data.conflicts.map(c => c.class_name + ' (' + c.subject_name + ')').join(', ');
                            this.popover.conflictMsg = 'Guru sudah dijadwalkan di: ' + details;
                        }
                    } catch (e) { /* ignore */ }
                },

                async saveCurrentEntry() {
                    const finalTeacherId = this.popover.useCopy ? this.popover.copiedTeacherId : this.popover.teacherId;
                    const finalSubjectId = this.popover.useCopy ? this.popover.copiedSubjectId : this.popover.subjectId;

                    if (!finalTeacherId) {
                        Swal.fire({ title: 'Pilih Guru', text: 'Silakan pilih guru pengajar terlebih dahulu.', icon: 'warning', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        return;
                    }
                    if (!finalSubjectId) {
                        Swal.fire({ title: 'Pilih Mapel', text: 'Silakan pilih mata pelajaran terlebih dahulu.', icon: 'warning', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        return;
                    }
                    
                    this.popover.saving = true;

                    try {
                        const body = {
                            schedule_id: this.popover.scheduleId,
                            day_of_week: this.popover.dayKey,
                            time_slot_id: this.popover.slotId,
                            subject_id: finalSubjectId,
                            teacher_id: finalTeacherId,
                            is_merger: this.popover.isMerger,
                            partner_schedule_ids: this.popover.isMerger ? this.popover.partnerIds : [],
                        };

                        const res = await fetch('{{ route("schedules.save-entry") }}', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                            },
                            body: JSON.stringify(body),
                        });

                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.lastUsed.subjectId = body.subject_id;
                            this.lastUsed.teacherId = body.teacher_id;
                            
                            sessionStorage.setItem('swal_success', 'Jadwal berhasil disimpan!');
                            window.location.reload();
                        } else {
                            let errorMsg = data.message || 'Terjadi kesalahan saat menyimpan.';
                            if (data.errors) {
                                errorMsg = Object.values(data.errors).flat().join('\n');
                            }
                            Swal.fire({ title: 'Gagal!', text: errorMsg, icon: 'error', toast: true, position: 'top-end', showConfirmButton: false, timer: 5000 });
                            this.popover.saving = false;
                        }
                    } catch (e) {
                        console.error('Save failed', e);
                        Swal.fire({ title: 'Error!', text: 'Gagal menghubungi server.', icon: 'error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        this.popover.saving = false;
                    }
                },

                async deleteCurrentEntry() {
                    if (!this.popover.entryId) return;

                    const result = await Swal.fire({
                        title: 'Hapus Jadwal?',
                        text: 'Jadwal di slot ini akan dihapus.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: '<span class="text-gray-700">Batal</span>',
                        customClass: {
                            popup: 'rounded-3xl',
                            confirmButton: 'rounded-xl px-6 py-2.5 font-black text-sm',
                            cancelButton: 'rounded-xl px-6 py-2.5 font-black text-sm border border-gray-200',
                        }
                    });

                    if (result.isConfirmed) {
                        try {
                            const res = await fetch('/schedules/delete-entry/' + this.popover.entryId, {
                                method: 'DELETE',
                                headers: { 
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                            });
                            
                            if (res.ok) {
                                sessionStorage.setItem('swal_success', 'Jadwal berhasil dihapus!');
                                window.location.reload();
                            } else {
                                Swal.fire({ title: 'Gagal!', text: 'Gagal menghapus jadwal.', icon: 'error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                            }
                        } catch (e) { console.error(e); }
                    }
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
