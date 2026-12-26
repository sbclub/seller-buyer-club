<?php

namespace App\Support;

/**
 * Every permission the admin routes check. The seeder and the migration that
 * repairs older databases both read this list, so routes, roles and navigation
 * cannot fall out of step again.
 */
final class PermissionCatalog
{
    public const SUPER_ADMIN = 'Super Admin';

    public const ALL = [
        'category.view', 'category.create', 'category.update', 'category.delete',
        'attribute.view', 'attribute.create', 'attribute.update', 'attribute.delete',
        'manufacturer.view', 'manufacturer.create', 'manufacturer.update', 'manufacturer.approve', 'manufacturer.reject', 'manufacturer.delete',
        'buyer.view', 'buyer.create', 'buyer.update', 'buyer.delete',
        'product.view', 'product.create', 'product.update', 'product.approve', 'product.reject', 'product.delete',
        'inquiry.view', 'inquiry.update',
        'contact_message.view', 'contact_message.update',
        'return_request.view', 'return_request.update',
        'sample_request.view', 'sample_request.update',
        'blog_post.view', 'blog_post.create', 'blog_post.update', 'blog_post.delete',
        'blog_category.view', 'blog_category.create', 'blog_category.update', 'blog_category.delete',
        'home_page.update',
        'dashboard.view',
        'role.view', 'role.create', 'role.update', 'role.delete',
        'user.view', 'user.create', 'user.update', 'user.delete',
    ];
}
