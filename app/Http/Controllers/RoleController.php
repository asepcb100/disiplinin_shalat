<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::select('roles.*')
            ->selectRaw('(
                SELECT COUNT(DISTINCT u.id) FROM users u
                LEFT JOIN role_user ru ON u.id = ru.user_id
                WHERE u.role_id = roles.id OR ru.role_id = roles.id
            ) as users_count')
            ->orderBy('name')
            ->get();

        $totalRoles = $roles->count();
        $totalUsers = User::count();

        return view('roles.index', compact('roles', 'totalRoles', 'totalUsers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
            'display_name' => 'nullable|string|max:100',
        ]);

        Role::create($validated);

        return redirect()->route('roles.index')->with('success', 'Role berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,'.$role->id,
            'display_name' => 'nullable|string|max:100',
        ]);

        $role->update($validated);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        if (in_array(strtolower($role->name), ['admin', 'superadmin'])) {
            return redirect()->route('roles.index')->with('error', 'Role administrator sistem tidak dapat dihapus.');
        }

        $userCount = User::where('role_id', $role->id)
            ->orWhereHas('roles', fn ($q) => $q->where('roles.id', $role->id))
            ->count();

        if ($userCount > 0) {
            return redirect()->route('roles.index')->with('error', "Role '{$role->display_name}' tidak dapat dihapus karena masih digunakan oleh {$userCount} pengguna.");
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
