<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = ['category.view', 'category.create', 'category.update', 'category.delete', 'attribute.view', 'attribute.create', 'attribute.update', 'attribute.delete', 'manufacturer.view', 'manufacturer.create', 'manufacturer.update', 'manufacturer.approve', 'manufacturer.reject', 'manufacturer.delete', 'buyer.view', 'buyer.create', 'buyer.update', 'buyer.delete', 'product.view', 'product.create', 'product.update', 'product.approve', 'product.reject', 'product.delete', 'inquiry.view', 'inquiry.update', 'contact_message.view', 'contact_message.update', 'return_request.view', 'return_request.update', 'sample_request.view', 'sample_request.update', 'blog_post.view', 'blog_post.create', 'blog_post.update', 'blog_post.delete', 'blog_category.view', 'blog_category.create', 'blog_category.update', 'blog_category.delete', 'dashboard.view', 'role.view', 'role.create', 'role.update', 'role.delete', 'user.view', 'user.create', 'user.update', 'user.delete'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        Role::firstOrCreate(['name' => 'Manufacturer', 'guard_name' => 'web']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
