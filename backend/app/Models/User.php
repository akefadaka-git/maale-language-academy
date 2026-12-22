<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Modules\Authorization\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['id', 'name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
    public $incrementing = false;
    protected $keyType = 'string';

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot(['id', 'assigned_by', 'assigned_at', 'revoked_at'])
            ->withTimestamps()
            ->wherePivotNull('revoked_at');
    }

    public function hasPermission(string $permission): bool
    {
        return DB::table('user_roles')
            ->join('role_permission', 'role_permission.role_id', '=', 'user_roles.role_id')
            ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
            ->where('user_roles.user_id', $this->getKey())
            ->whereNull('user_roles.revoked_at')
            ->where('permissions.key', $permission)
            ->exists();
    }

    public function assignRole(string $roleKey, ?string $assignedBy = null): void
    {
        $roleId = DB::table('roles')->where('key', $roleKey)->value('id');
        if (!$roleId) {
            throw new \InvalidArgumentException("Unknown role: {$roleKey}");
        }

        DB::table('user_roles')->updateOrInsert(
            ['user_id' => $this->getKey(), 'role_id' => $roleId],
            [
                'id' => (string) Str::uuid(),
                'assigned_by' => $assignedBy,
                'assigned_at' => now(),
                'revoked_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function revokeRole(string $roleKey): void
    {
        DB::table('user_roles')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->where('user_roles.user_id', $this->getKey())
            ->where('roles.key', $roleKey)
            ->whereNull('user_roles.revoked_at')
            ->update(['user_roles.revoked_at' => now(), 'user_roles.updated_at' => now()]);
    }
}
