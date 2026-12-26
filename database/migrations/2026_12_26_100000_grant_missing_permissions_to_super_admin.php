<?php

use App\Support\PermissionCatalog;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Permissions added after a site was first seeded (contact messages, return requests,
 * blog) never reached its database, so those admin pages answered 403 even for the
 * Super Admin. Create whatever is missing and grant it to that role only.
 */
return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $role = Role::query()->where('name', PermissionCatalog::SUPER_ADMIN)->where('guard_name', 'web')->first();

        // A brand new database is filled by PermissionsSeeder instead.
        if (! $role) {
            return;
        }

        foreach (PermissionCatalog::ALL as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $role->givePermissionTo(PermissionCatalog::ALL);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Permissions are left in place: removing them would lock staff out again.
    }
};
