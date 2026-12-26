<?php

use App\Support\PermissionCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Holds only what staff changed on the home page. A section without a row shows the
 * original text and picture from App\Support\HomePageSections.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_sections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('section', 50)->unique();
            $table->json('content')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // A brand new database gets its roles and permissions from PermissionsSeeder instead.
        $role = Role::query()->where('name', PermissionCatalog::SUPER_ADMIN)->where('guard_name', 'web')->first();

        if ($role) {
            Permission::firstOrCreate(['name' => 'home_page.update', 'guard_name' => 'web']);
            $role->givePermissionTo('home_page.update');
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_sections');
    }
};
