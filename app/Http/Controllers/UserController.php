<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('role');

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleId = $request->role_id) {
            $query->where(function ($q) use ($roleId) {
                $q->where('role_id', $roleId)
                    ->orWhereHas('roles', fn($rq) => $rq->where('roles.id', $roleId));
            });
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();
        $roles = Role::orderBy('name')->get();

        $roleCounts = Role::select('roles.*')
            ->selectRaw('(
                SELECT COUNT(DISTINCT u.id) FROM users u
                LEFT JOIN role_user ru ON u.id = ru.user_id
                WHERE u.role_id = roles.id OR ru.role_id = roles.id
            ) as users_count')
            ->orderBy('name')
            ->get();
        $totalUsers = User::count();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('users.partials.list', compact('users'))->render(),
            ]);
        }

        return view('users.index', compact('users', 'roles', 'roleCounts', 'totalUsers'));
    }

    public function data(Request $request)
    {
        $query = User::with(['role', 'roles']);

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleId = $request->role_id) {
            $query->where(function ($q) use ($roleId) {
                $q->where('role_id', $roleId)
                    ->orWhereHas('roles', fn($rq) => $rq->where('roles.id', $roleId));
            });
        }

        $totalRecords = User::count();
        $filteredRecords = $query->count();

        if ($request->has('order')) {
            $orderColumnIndex = $request->input('order.0.column');
            $orderDirection = $request->input('order.0.dir');
            
            if ($orderColumnIndex == 1) {
                $query->orderBy('name', $orderDirection);
            } elseif ($orderColumnIndex == 2) {
                $query->orderBy('email', $orderDirection);
            } elseif ($orderColumnIndex == 3) {
                $query->join('roles', 'users.role_id', '=', 'roles.id')
                      ->orderBy('roles.name', $orderDirection)
                      ->select('users.*');
            }
        } else {
            $query->orderBy('name');
        }

        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip($request->input('start'))->take($request->input('length'));
        }

        $users = $query->get();
        $data = [];
        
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

        foreach ($users as $user) {
            $editUrl = route('users.edit', $user);
            $deleteUrl = route('users.destroy', $user);
            $csrf = csrf_token();
            $authId = auth()->id();
            
            $actions = '<div class="flex justify-end gap-2">';
            $actions .= '<a href="'.$editUrl.'" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></a>';
            if ($user->id !== $authId) {
                $actions .= '<form action="'.$deleteUrl.'" method="POST" class="inline" id="delete-form-'.$user->id.'">
                    <input type="hidden" name="_token" value="'.$csrf.'">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="button" onclick="confirmDelete(\'delete-form-'.$user->id.'\')" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>';
            }
            $actions .= '</div>';

            $checkbox = $user->id !== $authId 
                ? '<div class="flex items-center justify-center"><input type="checkbox" class="user-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer" value="'.$user->id.'"></div>'
                : '';

            $nameCell = '
                <div class="flex items-center gap-3">
                    <div>
                        <h4 class="text-xs font-bold text-gray-900 ml-2">'.$user->name.'</h4>
                        '.(!$user->is_active ? '<span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-[10px] font-medium bg-red-100 text-red-800 ml-2">Nonaktif</span>' : '').'
                    </div>
                </div>
            ';

            $allRoles = $user->roles->isNotEmpty() ? $user->roles : ($user->role ? collect([$user->role]) : collect());
            
            $roleHtml = '';
            if ($allRoles->isEmpty()) {
                $roleHtml = '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide bg-gray-100 text-gray-400 ring-1 ring-inset ring-gray-100">&mdash;</span>';
            } else {
                $roleHtml = '<div class="flex flex-wrap gap-1">';
                foreach ($allRoles as $roleObj) {
                    if ($roleObj instanceof \App\Models\Role) {
                        $rName = $roleObj->name;
                        $rDisplayName = $roleObj->display_name ?? ucfirst($roleObj->name);
                    } elseif (is_string($roleObj)) {
                        $rName = $roleObj;
                        $rDisplayName = ucfirst($roleObj);
                    } elseif (is_object($roleObj)) {
                        $rName = $roleObj->name ?? '';
                        $rDisplayName = $roleObj->display_name ?? ucfirst($rName);
                    } else {
                        $rName = $roleObj['name'] ?? '';
                        $rDisplayName = $roleObj['display_name'] ?? ucfirst($rName);
                    }
                    $normalized = strtolower($rName);
                    $badgeClass = $roleColors[$normalized] ?? 'bg-gray-100 text-gray-600 ring-gray-100';
                    $badgeLabel = $roleLabels[$normalized] ?? $rDisplayName;
                    $roleHtml .= '<span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wide ring-1 ring-inset '.$badgeClass.'">'.$badgeLabel.'</span>';
                }
                $roleHtml .= '</div>';
            }
            
            $data[] = [
                $checkbox,
                $nameCell,
                '<div class="text-xs text-gray-500">'.$user->email.'</div>',
                $roleHtml,
                $actions
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }

    public function create()
    {
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'exists:roles,id'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $primaryRole = Role::find($request->roles[0]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->roles[0],
            'role' => $primaryRole?->name,
            'password' => Hash::make($request->password),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->roles()->sync($request->roles);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = \App\Models\Role::orderBy('name')->get();
        $selectedRoleIds = $user->getAllRoleIds();
        return view('users.edit', compact('user', 'roles', 'selectedRoleIds'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'exists:roles,id'],
        ]);

        $primaryRole = Role::find($request->roles[0]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->roles[0],
            'role' => $primaryRole?->name,
            'is_active' => $request->boolean('is_active'),
        ]);

        $user->roles()->sync($request->roles);

        if ($request->filled('password')) {
            $request->validate(['password' => ['confirmed', Rules\Password::defaults()]]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        User::whereIn('id', $request->ids)
            ->where('id', '!=', auth()->id())
            ->delete();

        return redirect()->route('users.index')->with('success', count($request->ids) . ' pengguna berhasil dihapus.');
    }
}
