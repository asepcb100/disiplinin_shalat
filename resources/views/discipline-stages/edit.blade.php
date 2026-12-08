<x-app-layout>
    <div class="p-5 pt-4">

        {{-- Header Section --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('discipline-stages.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">Edit Tahapan: {{ $stage->name }}</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                    Kode: {{ $stage->stage_code }} &bull; Urutan {{ $stage->order }}
                </p>
            </div>
        </div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold border border-red-200">
                <p class="font-black mb-1">Periksa kembali data yang diisi:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Container --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 max-w-3xl">
            <form action="{{ route('discipline-stages.update', $stage) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Kode Tahapan (Unik) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="stage_code" value="{{ old('stage_code', $stage->stage_code) }}" required
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Nama Tahapan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $stage->name) }}" required
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Min Poin Potongan <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="min_points" value="{{ old('min_points', $stage->min_points) }}" min="0" required
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Max Poin Potongan
                        </label>
                        <input type="number" name="max_points" value="{{ old('max_points', $stage->max_points) }}" min="0" placeholder="Kosongkan jika tak terbatas"
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Urutan Tampilan
                        </label>
                        <input type="number" name="order" value="{{ old('order', $stage->order) }}" min="1"
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Pihak Pembina (Handler Role) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="handler_role" value="{{ old('handler_role', $stage->handler_role) }}" required
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Warna Tema Badge <span class="text-rose-500">*</span>
                        </label>
                        <select name="badge_color" required
                            class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                            <option value="emerald" {{ old('badge_color', $stage->badge_color) === 'emerald' ? 'selected' : '' }}>Hijau (Emerald - Aman)</option>
                            <option value="amber" {{ old('badge_color', $stage->badge_color) === 'amber' ? 'selected' : '' }}>Kuning/Oranye (Amber - Peringatan BK)</option>
                            <option value="rose" {{ old('badge_color', $stage->badge_color) === 'rose' ? 'selected' : '' }}>Merah Muda (Rose - Waka Kesiswaan)</option>
                            <option value="purple" {{ old('badge_color', $stage->badge_color) === 'purple' ? 'selected' : '' }}>Ungu/Merah Tua (Kritis / DO)</option>
                            <option value="blue" {{ old('badge_color', $stage->badge_color) === 'blue' ? 'selected' : '' }}>Biru (Blue)</option>
                            <option value="indigo" {{ old('badge_color', $stage->badge_color) === 'indigo' ? 'selected' : '' }}>Indigo</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                        Rekomendasi Sanksi / Surat
                    </label>
                    <input type="text" name="sanction_recommendation" value="{{ old('sanction_recommendation', $stage->sanction_recommendation) }}"
                        class="w-full bg-slate-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                        Tindakan Pembinaan & Prosedur SOP <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="counseling_action" rows="4" required
                        class="w-full bg-slate-50 border border-gray-200 rounded-2xl p-4 text-xs font-medium text-gray-800 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">{{ old('counseling_action', $stage->counseling_action) }}</textarea>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <button type="button" onclick="if(confirm('Hapus tahapan pembinaan ini?')) document.getElementById('delete-stage-form').submit();"
                        class="text-xs font-black text-rose-600 hover:text-rose-800 transition-colors">
                        Hapus Tahapan
                    </button>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('discipline-stages.index') }}"
                            class="px-5 py-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-2xl bg-[#057a55] hover:bg-[#046c4e] text-white text-xs font-black shadow-sm transition-all shadow-[#057a55]/20">
                            Perbarui Tahapan
                        </button>
                    </div>
                </div>
            </form>

            <form id="delete-stage-form" action="{{ route('discipline-stages.destroy', $stage) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>

    </div>
</x-app-layout>
