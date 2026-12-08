<x-app-layout>
    <div class="p-5 pt-4" x-data="promotionPage()">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('academic-years.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Promosi Semester</h2>
                <p class="text-xs text-gray-500 font-medium">
                    {{ $period->name }} &rarr; {{ $target->name }}
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <p class="text-sm text-gray-600">
                    @if ($advancesGrade)
                        <strong>{{ $target->semester }}</strong> membuka tahun pelajaran baru
                        ({{ $target->academicYear->year_label }}), jadi siswa naik 1 tingkat.
                        Wali kelas akan dikosongkan dan diisi manual nanti.
                    @else
                        {{ $target->semester }} masih berjalan di tahun pelajaran
                        {{ $target->academicYear->year_label }}, jadi siswa tetap di kelas yang sama
                        dan wali kelas tidak berubah.
                    @endif
                </p>
            </div>

            @if ($classes->isEmpty())
                <div class="px-5 py-16 text-center text-sm text-gray-500">
                    Belum ada kelas pada {{ $period->name }}.
                </div>
            @else
                <form method="POST" action="{{ route('academic-years.promotion.store', $period) }}" id="promotionForm">
                    @csrf

                    {{-- Tabs: one per source class, so each roster is reviewed on its own. --}}
                    <div class="border-b border-gray-200 bg-gray-50 px-3 pt-3 overflow-x-auto">
                        <div class="flex gap-1 min-w-max" role="tablist">
                            <template x-for="tab in tabs" :key="tab.id">
                                <button type="button" role="tab" @click="activeTab = tab.id"
                                    :aria-selected="activeTab === tab.id"
                                    :class="activeTab === tab.id
                                        ? 'bg-white text-gray-900 border-gray-200 shadow-sm'
                                        : 'text-gray-500 hover:text-gray-800 border-transparent hover:bg-white/60'"
                                    class="px-4 py-2.5 rounded-t-xl border-b-2 text-xs font-bold transition-colors whitespace-nowrap">
                                    <span x-text="tab.name"></span>
                                    <span class="ml-1.5 font-mono text-[10px] px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500"
                                        x-text="tab.count"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <template x-for="tab in tabs" :key="`panel-${tab.id}`">
                        <div x-show="activeTab === tab.id" role="tabpanel">
                            <div class="divide-y divide-gray-100">
                                <template x-for="student in tab.students" :key="student.id">
                                    <div class="px-5 py-3 flex flex-wrap items-center gap-3 hover:bg-gray-50">
                                        <input type="hidden" :name="`decisions[${student.id}][notes]`" x-model="student.notes">

                                        <div class="w-20 shrink-0 text-xs text-gray-500 font-mono" x-text="student.nis"></div>

                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-900 truncate" x-text="student.name"></p>
                                            <p class="text-[11px] text-gray-500" x-text="student.classLabel"></p>
                                        </div>

                                        <select x-model="student.action" :name="`decisions[${student.id}][action]`"
                                            class="w-32 text-xs font-semibold border border-gray-300 rounded-lg px-2 py-1.5">
                                            <option value="promote">Naik Kelas</option>
                                            <option value="retain">Tidak Naik</option>
                                            <option value="transfer">Pindah Kelas</option>
                                            <option value="exit">Keluar/Lulus</option>
                                        </select>

                                        <select x-model="student.targetClassId" :name="`decisions[${student.id}][target_class_id]`"
                                            x-show="student.action === 'transfer'"
                                            class="w-44 text-xs border border-gray-300 rounded-lg px-2 py-1.5">
                                            <option value="">-- Kelas Tujuan --</option>
                                            @foreach ($targetClasses as $option)
                                                <option value="{{ $option->id }}">
                                                    {{ $option->name }} (Kelas {{ $option->grade }}{{ $option->major ? ' ' . $option->major : '' }})
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="button" @click="promptNote(student)"
                                            class="shrink-0 text-xs font-semibold text-blue-600 hover:underline"
                                            x-text="student.notes ? 'Edit Catatan' : 'Catatan'"></button>
                                    </div>
                                </template>

                                <div x-show="tab.students.length === 0" class="px-5 py-10 text-center text-sm text-gray-400">
                                    Belum ada siswa di kelas ini.
                                </div>
                            </div>
                        </div>
                    </template>
                </form>

                <div class="px-5 py-4 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center gap-3">
                    <p class="flex-1 text-xs text-gray-500 font-medium">
                        <span x-text="totalStudents"></span> siswa di
                        <span x-text="tabs.length"></span> kelas
                    </p>
                    <button type="button" @click="previewPromotion()"
                        class="px-4 py-2 text-xs font-bold bg-white text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-100">
                        Preview
                    </button>
                    <button type="submit" form="promotionForm"
                        class="px-4 py-2 text-xs font-bold bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                        Simpan Promosi
                    </button>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('promotionPage', () => ({
                    activeTab: @json($classes->first()?->id),

                    tabs: @json($classes->map(fn ($class) => [
                        'id' => $class->id,
                        'name' => $class->name,
                        'count' => $class->students->count(),
                        'students' => $class->students->map(fn ($student) => [
                            'id' => $student->id,
                            'nis' => $student->nis,
                            'name' => $student->full_name,
                            'classLabel' => 'Kelas ' . $class->grade . ($class->major ? ' ' . $class->major : ''),
                            'action' => 'promote',
                            'targetClassId' => '',
                            'notes' => '',
                        ])->values(),
                    ])->values()),

                    get totalStudents() {
                        return this.tabs.reduce((sum, tab) => sum + tab.students.length, 0);
                    },

                    promptNote(student) {
                        const note = window.prompt('Catatan untuk siswa ini:', student.notes || '');

                        if (note !== null) {
                            student.notes = note;
                        }
                    },

                    previewPromotion() {
                        const form = document.getElementById('promotionForm');
                        const csrfToken = document.querySelector('meta[name="csrf-token"]');

                        if (!form || !csrfToken) {
                            return;
                        }

                        fetch(@js(route('academic-years.promotion.preview', $period)), {
                                method: 'POST',
                                body: new FormData(form),
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken.content,
                                    'Accept': 'text/html',
                                },
                            })
                            .then(response => response.text())
                            .then(html => {
                                const preview = window.open('', '_blank', 'width=1000,height=700');

                                if (!preview) {
                                    return;
                                }

                                preview.document.write(html);
                                preview.document.close();
                            });
                    },
                }));
            });
        </script>
    @endpush
</x-app-layout>
