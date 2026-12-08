<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(Request $request)
    {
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

        return view('users.index', compact('roles', 'roleCounts', 'totalUsers'));
    }

    public function data(Request $request)
    {
        $query = User::with(['role', 'roles']);

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('role', fn ($rq) => $rq->where('name', 'like', "%{$search}%")->orWhere('display_name', 'like', "%{$search}%"))
                    ->orWhereHas('roles', fn ($rq) => $rq->where('name', 'like', "%{$search}%")->orWhere('display_name', 'like', "%{$search}%"));
            });
        }

        if ($roleId = $request->input('role_id')) {
            $query->where(function ($q) use ($roleId) {
                $q->where('role_id', $roleId)
                    ->orWhereHas('roles', fn ($rq) => $rq->where('roles.id', $roleId));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', (bool) $request->input('status'));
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
                $query->leftJoin('roles', 'users.role_id', '=', 'roles.id')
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
            'admin' => 'bg-red-100 text-red-700 ring-red-200',
            'administrator' => 'bg-red-100 text-red-700 ring-red-200',
            'teacher' => 'bg-blue-100 text-blue-700 ring-blue-200',
            'guru' => 'bg-blue-100 text-blue-700 ring-blue-200',
            'student' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            'siswa' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            'parent' => 'bg-amber-100 text-amber-700 ring-amber-200',
            'orang tua' => 'bg-amber-100 text-amber-700 ring-amber-200',
            'bk' => 'bg-purple-100 text-purple-700 ring-purple-200',
            'pembina_ekskul' => 'bg-indigo-100 text-indigo-700 ring-indigo-200',
            'pembina ekskul' => 'bg-indigo-100 text-indigo-700 ring-indigo-200',
            'staf' => 'bg-cyan-100 text-cyan-700 ring-cyan-200',
            'guru piket' => 'bg-teal-100 text-teal-700 ring-teal-200',
            'wakasis' => 'bg-orange-100 text-orange-700 ring-orange-200',
            'walikelas' => 'bg-pink-100 text-pink-700 ring-pink-200',
        ];

        foreach ($users as $user) {
            $editUrl = route('users.edit', $user);
            $deleteUrl = route('users.destroy', $user);
            $csrf = csrf_token();
            $authId = auth()->id();

            $actions = '
                <div class="flex items-center gap-1 justify-end">
                    <a href="'.$editUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-slate-200 hover:text-slate-700 transition-colors" title="Edit Pengguna">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </a>
            ';

            if ($user->id !== $authId) {
                $actions .= '
                    <form action="'.$deleteUrl.'" method="POST" class="inline" id="delete-form-'.$user->id.'">
                        <input type="hidden" name="_token" value="'.$csrf.'">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" onclick="confirmDelete(\'delete-form-'.$user->id.'\')" class="w-8 h-8 rounded-full bg-transparent flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus Pengguna">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                ';
            }

            $actions .= '</div>';

            $checkbox = $user->id !== $authId
                ? '<div class="flex items-center justify-center"><input type="checkbox" class="user-checkbox w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer" value="'.$user->id.'"></div>'
                : '';

            $nameCell = '
                <div class="flex items-center gap-2">
                    <span class="font-bold text-xs text-gray-900 ml-2">'.e($user->name).'</span>
                    '.(! $user->is_active ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">Nonaktif</span>' : '').'
                </div>
            ';

            $allRoles = $user->roles->isNotEmpty() ? $user->roles : ($user->role ? collect([$user->role]) : collect());

            $roleHtml = '';
            if ($allRoles->isEmpty()) {
                $roleHtml = '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide bg-gray-100 text-gray-400 ring-1 ring-inset ring-gray-100">&mdash;</span>';
            } else {
                $roleHtml = '<div class="flex flex-wrap gap-1">';
                foreach ($allRoles as $roleObj) {
                    $rName = $roleObj->name ?? '';
                    $rDisplayName = $roleObj->display_name ?? ucfirst($rName);
                    $normalized = strtolower($rName);
                    $badgeClass = $roleColors[$normalized] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
                    $roleHtml .= '<span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide ring-1 ring-inset '.$badgeClass.'">'.e($rDisplayName).'</span>';
                }
                $roleHtml .= '</div>';
            }

            $data[] = [
                $checkbox,
                $nameCell,
                '<div class="text-xs font-medium text-gray-500">'.e($user->email).'</div>',
                $roleHtml,
                $actions,
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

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
        $roles = Role::orderBy('name')->get();
        $selectedRoleIds = $user->getAllRoleIds();

        return view('users.edit', compact('user', 'roles', 'selectedRoleIds'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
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

        DB::transaction(function () use ($user) {
            if ($user->teacher) {
                ClassRoom::where('homeroom_teacher_id', $user->teacher->id)->update(['homeroom_teacher_id' => null]);
            }

            $user->delete();
        });

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array']);

        $validIds = array_values(array_filter($request->ids, fn ($id) => $id !== auth()->id()));

        if (empty($validIds)) {
            return redirect()->route('users.index')->with('error', 'Tidak ada pengguna yang dapat dihapus.');
        }

        DB::transaction(function () use ($validIds) {
            $teachers = Teacher::whereIn('user_id', $validIds)->pluck('id')->all();
            if (! empty($teachers)) {
                ClassRoom::whereIn('homeroom_teacher_id', $teachers)->update(['homeroom_teacher_id' => null]);
            }

            User::whereIn('id', $validIds)->delete();
        });

        return redirect()->route('users.index')->with('success', count($validIds).' pengguna berhasil dihapus.');
    }
}
