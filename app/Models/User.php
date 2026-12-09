<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role_id', 'role', 'phone', 'avatar_url', 'is_active', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function homeVisits()
    {
        return $this->hasMany(HomeVisit::class, 'conducted_by');
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->using(RoleUser::class)
            ->withTimestamps();
    }

    public function getRoleModelAttribute()
    {
        $role = $this->roles()->first() ?? $this->role()->first();

        if ($role) {
            return $role;
        }

        if (isset($this->attributes['role']) && $this->attributes['role']) {
            return Role::where('name', $this->attributes['role'])->first();
        }

        return null;
    }

    public function getAllRoleIds(): array
    {
        $pivotIds = $this->roles->pluck('id')->filter()->values()->all();
        $fkId = $this->role_id;

        return array_unique(array_filter(array_merge($pivotIds, $fkId ? [$fkId] : [])));
    }

    public function hasRole(string $name): bool
    {
        $search = $this->normalizeRoleName($name);

        if ($this->relationLoaded('roles') && $this->roles->isNotEmpty()) {
            return $this->roles->contains(function (Role $role) use ($search) {
                return $this->normalizeRoleName($role->name) === $search
                    || $this->normalizeRoleName($role->display_name ?? '') === $search;
            });
        }

        if ($this->roles()->exists()) {
            return $this->roles()->get()->contains(function (Role $role) use ($search) {
                return $this->normalizeRoleName($role->name) === $search
                    || $this->normalizeRoleName($role->display_name ?? '') === $search;
            });
        }

        if ($this->role_id) {
            $roleRelation = $this->role()->first();

            if ($roleRelation instanceof Role) {
                $relationName = $this->normalizeRoleName($roleRelation->name);
                $relationDisplayName = $this->normalizeRoleName($roleRelation->display_name ?? '');

                return $relationName === $search || $relationDisplayName === $search;
            }
        }

        if (isset($this->attributes['role'])) {
            return $this->normalizeRoleName($this->attributes['role']) === $search;
        }

        return false;
    }

    private function normalizeRoleName(string $role): string
    {
        return match (Str::lower(trim($role))) {
            'admin', 'administrator', 'super admin' => 'admin',
            'teacher', 'guru' => 'teacher',
            'student', 'siswa' => 'student',
            'parent', 'orang tua' => 'parent',
            'bk', 'bimbingan konseling', 'bimbingan konseling (bk)' => 'bk',
            default => Str::lower(trim($role)),
        };
    }

    public function children()
    {
        return $this->belongsToMany(Student::class, 'parent_students', 'parent_user_id', 'student_id')
            ->withPivot('relationship')
            ->withTimestamps();
    }
}
