<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function paginate(): LengthAwarePaginator
    {
        return User::with('roles')->latest()->paginate(15);
    }

    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $roles = $data['roles'] ?? [];
            unset($data['roles']);
            $data['password'] = Hash::make($data['password']);
            $data['email_verified_at'] = ($data['email_verified'] ?? false) ? now() : null;
            unset($data['email_verified']);
            $user = User::create($data);
            $user->syncRoles($roles);

            return $user;
        });
    }

    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $roles = $data['roles'] ?? [];
            unset($data['roles']);
            if (blank($data['password'] ?? null)) {
                unset($data['password']);
            } else {
                $data['password'] = Hash::make($data['password']);
            }
            $data['email_verified_at'] = ($data['email_verified'] ?? false) ? ($user->email_verified_at ?? now()) : null;
            unset($data['email_verified']);
            $user->update($data);
            $user->syncRoles($roles);

            return $user->refresh();
        });
    }

    public function delete(User $user): void
    {
        DB::transaction(fn () => $user->delete());
    }
}
