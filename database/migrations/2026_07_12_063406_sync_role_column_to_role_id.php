<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $roles = DB::table('roles')->pluck('id', 'name')->toArray();

        $users = DB::table('users')
            ->whereNull('role_id')
            ->whereNotNull('role')
            ->get();

        foreach ($users as $user) {
            $roleId = $roles[$user->role] ?? null;
            if ($roleId) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['role_id' => $roleId]);
            }
        }
    }

    public function down(): void
    {
        DB::table('users')
            ->whereNotNull('role_id')
            ->update(['role_id' => null]);
    }
};
