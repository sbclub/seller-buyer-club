<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'admin@sbc.com']);
        $user->fill(['name' => 'Super Admin', 'password' => Hash::make('Admin@123456'), 'status' => 'active', 'email_verified_at' => now()]);
        $user->uuid ??= (string) Str::uuid();
        $user->save();
        $user->syncRoles(['Super Admin']);
    }
}
