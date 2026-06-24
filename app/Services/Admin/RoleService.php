<?php

namespace App\Services\Admin;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function paginate(): LengthAwarePaginator
    {
        return Role::withCount('users')->with('permissions')->orderBy('name')->paginate(12);
    }

    public function create(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
            $role->syncPermissions($data['permissions'] ?? []);

            return $role;
        });
    }

    public function update(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            if ($role->name !== 'Super Admin') {
                $role->update(['name' => $data['name']]);
                $role->syncPermissions($data['permissions'] ?? []);
            }

            return $role->refresh();
        });
    }

    public function delete(Role $role): void
    {
        if ($role->name === 'Super Admin') {
            throw ValidationException::withMessages(['role' => 'The Super Admin role cannot be deleted.']);
        }
        DB::transaction(fn () => $role->delete());
    }
}
