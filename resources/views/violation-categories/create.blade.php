<x-app-layout>
    <div class="p-5 pt-4" x-data="categoryCart()">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('violation-categories.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Kategori</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Kategori Pelanggaran Baru</p>
            </div>
        </div>

        <!-- Cart Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200">
                            <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest w-[40%]">Nama Pelanggaran</th>
                            <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest w-[80px]">Tingkat</th>
                            <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest w-[80px] text-center">Poin</th>
                            <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest text-center">Terlambat</th>
                            <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Existing cart items -->
                        <template x-for="(item, i) in cart" :key="i">
                            <tr :class="i % 2 === 0 ? 'bg-white' : 'bg-gray-50/70'" class="hover:bg-purple-50/30 transition-colors">
                                <td class="py-2.5 px-3 w-[40%]">
                                    <span class="text-[11px] font-bold text-gray-900 leading-tight block" x-text="item.name"></span>
                                    <span class="text-[9px] font-black px-1.5 py-0.5 rounded mt-0.5 inline-block"
                                        :class="item.severity === 'ringan' ? 'bg-emerald-100 text-emerald-700' : (item.severity === 'sedang' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700')"
                                        x-text="item.severity"></span>
                                </td>
                                <td class="py-2.5 px-3 w-[80px]">
                                    <span class="text-[10px] font-black uppercase"
                                        :class="item.severity === 'ringan' ? 'text-emerald-600' : (item.severity === 'sedang' ? 'text-amber-600' : 'text-red-600')"
                                        x-text="item.severity"></span>
                                </td>
                                <td class="py-2.5 px-3 w-[80px] text-center">
                                    <span class="text-[11px] font-black text-gray-900" x-text="item.point_value"></span>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <template x-if="item.is_late">
                                        <span class="text-[9px] font-black bg-purple-100 text-purple-700 px-1.5 py-0.5 rounded">Ya</span>
                                    </template>
                                    <template x-if="!item.is_late">
                                        <span class="text-[9px] font-bold text-gray-300">—</span>
                                    </template>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <button type="button" @click="removeFromCart(i)" class="w-7 h-7 bg-gray-50 hover:bg-red-50 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors mx-auto">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <!-- Inline add row -->
                        <tr class="bg-purple-50/50 border-t border-purple-100">
                            <td class="py-2.5 px-3 w-[40%]">
                                <textarea x-model="form.name" placeholder="Nama pelanggaran..." rows="2" class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-[11px] font-bold text-gray-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-200 transition-all outline-none placeholder-gray-400 resize-none"></textarea>
                            </td>
                            <td class="py-2.5 px-3 w-[80px]">
                                <select x-model="form.severity" class="w-full bg-white border border-gray-200 rounded-lg px-2 py-2 text-[11px] font-bold text-gray-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-200 transition-all outline-none appearance-none">
                                    <option value="ringan">Ringan</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="berat">Berat</option>
                                </select>
                            </td>
                            <td class="py-2.5 px-3 w-[80px] text-center">
                                <input type="number" x-model.number="form.point_value" min="1" class="w-full bg-white border border-gray-200 rounded-lg px-2 py-2 text-[11px] font-bold text-gray-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-200 transition-all outline-none text-center">
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="form.is_late" class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                </label>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                <button type="button" @click="addToCart()" :disabled="!canAdd" :class="canAdd ? 'bg-purple-600 hover:bg-purple-700 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'" class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors mx-auto">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Empty state -->
        <div x-show="cart.length === 0" class="text-center py-6 mb-4">
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <p class="text-xs font-bold text-gray-400">Belum ada kategori. Isi form di atas lalu klik +</p>
        </div>

        <!-- Submit Button -->
        <div x-show="cart.length > 0" x-transition class="mt-4 mb-8">
            <form method="POST" action="{{ route('violation-categories.store') }}">
                @csrf
                <template x-for="(item, i) in cart" :key="'row-'+i">
                    <div>
                        <input type="hidden" :name="'categories[' + i + '][name]'" :value="item.name">
                        <input type="hidden" :name="'categories[' + i + '][severity]'" :value="item.severity">
                        <input type="hidden" :name="'categories[' + i + '][point_value]'" :value="item.point_value">
                        <input type="hidden" :name="'categories[' + i + '][is_late]'" :value="item.is_late ? 1 : 0">
                    </div>
                </template>
                <button type="submit" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Semua (<span x-text="cart.length"></span>)
                </button>
            </form>
        </div>

        <div x-show="cart.length === 0" class="pb-10"></div>
    </div>

    <script>
        function categoryCart() {
            return {
                form: {
                    name: '',
                    severity: 'ringan',
                    point_value: 1,
                    is_late: false,
                },
                cart: [],

                get canAdd() {
                    return this.form.name.trim() !== '' && this.form.point_value > 0;
                },

                addToCart() {
                    if (!this.canAdd) return;
                    this.cart.push({
                        name: this.form.name.trim(),
                        severity: this.form.severity,
                        point_value: this.form.point_value,
                        is_late: this.form.is_late,
                    });
                    this.form.name = '';
                    this.form.point_value = 1;
                    this.form.is_late = false;
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },
            };
        }
    </script>
</x-app-layout>
