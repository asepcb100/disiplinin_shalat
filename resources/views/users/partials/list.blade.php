<!-- Users List -->
<div class="space-y-3" id="users-list">
    @forelse($users as $user)
        @php
            $allRoles = $user->roles->isNotEmpty()
                ? $user->roles
                : ($user->role ? collect([$user->role]) : collect());
            if ($allRoles->isEmpty() && isset($user->attributes['role']) && $user->attributes['role']) {
                $allRoles = collect([(object)['name' => $user->attributes['role'], 'display_name' => ucfirst($user->attributes['role'])]]);
            }
            $roleColors = [
                'admin' => 'bg-red-100 text-red-600 ring-red-100',
                'teacher' => 'bg-blue-100 text-blue-600 ring-blue-100',
                'student' => 'bg-emerald-100 text-emerald-600 ring-emerald-100',
                'parent' => 'bg-amber-100 text-amber-600 ring-amber-100',
                'bk' => 'bg-purple-100 text-purple-600 ring-purple-100',
                'staf' => 'bg-cyan-100 text-cyan-600 ring-cyan-100',
                'guru piket' => 'bg-amber-100 text-amber-600 ring-amber-100',
                'wakasis' => 'bg-orange-100 text-orange-600 ring-orange-100',
                'walikelas' => 'bg-orange-100 text-orange-600 ring-orange-100',
            ];
            $roleLabels = [
                'admin' => 'Admin',
                'teacher' => 'Guru',
                'student' => 'Siswa',
                'parent' => 'Orang Tua',
                'bk' => 'BK',
                'staf' => 'Staf',
                'guru piket' => 'Guru Piket',
                'wakasis' => 'Wakasis',
                'walikelas' => 'Walikelas',
            ];
        @endphp
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 hover:shadow-md hover:border-purple-100 transition-all">
            <div class="flex items-start gap-3">
                <!-- Checkbox -->
                <input type="checkbox" x-model="selectedIds" value="{{ $user->id }}"
                    class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer shrink-0 mt-3.5">

                <!-- Avatar -->
                <div class="w-11 h-11 rounded-2xl bg-purple-100 flex items-center justify-center shrink-0">
                    <span class="text-purple-700 font-black text-base">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>

                <!-- Info + Badge -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <h4 class="text-sm font-black text-gray-900 truncate">{{ $user->name }}</h4>
                        @if($user->is_active)
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0" title="Aktif"></span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-gray-300 shrink-0" title="Nonaktif"></span>
                        @endif
                    </div>
                    <p class="text-[11px] font-bold text-gray-400 truncate">{{ $user->email }}</p>
                    <div class="flex flex-wrap gap-1 mt-1.5">
                        @forelse($allRoles as $role)
                            @php
                                if ($role instanceof \App\Models\Role) {
                                    $rName = $role->name;
                                    $rDisplayName = $role->display_name ?? ucfirst($role->name);
                                } elseif (is_string($role)) {
                                    $rName = $role;
                                    $rDisplayName = ucfirst($role);
                                } elseif (is_object($role)) {
                                    $rName = $role->name ?? '';
                                    $rDisplayName = $role->display_name ?? ucfirst($rName);
                                } else {
                                    $rName = $role['name'] ?? '';
                                    $rDisplayName = $role['display_name'] ?? ucfirst($rName);
                                }
                                $normalized = strtolower($rName);
                                $badgeClass = $roleColors[$normalized] ?? 'bg-gray-100 text-gray-600 ring-gray-100';
                                $badgeLabel = $roleLabels[$normalized] ?? $rDisplayName;
                            @endphp
                            <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wide ring-1 ring-inset {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        @empty
                            <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wide bg-gray-100 text-gray-400 ring-1 ring-inset ring-gray-100">&mdash;</span>
                        @endforelse
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-1 shrink-0">
                    <a href="{{ route('users.edit', $user) }}"
                        class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </a>
                    <form id="delete-user-{{ $user->id }}" action="{{ route('users.destroy', $user) }}"
                        method="POST" class="m-0">
                        @csrf @method('DELETE')
                        <button type="button" onclick="confirmDelete('delete-user-{{ $user->id }}')"
                            class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-16 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
            <p class="font-bold text-sm">Tidak ada pengguna ditemukan</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if ($users->hasPages())
    <div class="mt-6">{{ $users->links() }}</div>
@endif
