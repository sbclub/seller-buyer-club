<?php

namespace App\Support;

use App\Models\User;

/**
 * Which admin page a staff member starts on. A support role without the dashboard still
 * lands on a page it may open.
 */
final class AdminArea
{
    private const PAGES = [
        'dashboard.view' => 'admin.dashboard',
        'contact_message.view' => 'admin.contact-messages.index',
        'inquiry.view' => 'admin.inquiries.index',
        'sample_request.view' => 'admin.sample-requests.index',
        'return_request.view' => 'admin.return-requests.index',
        'manufacturer.view' => 'admin.manufacturers.index',
        'product.view' => 'admin.products.index',
        'buyer.view' => 'admin.buyers.index',
        'category.view' => 'admin.categories.index',
        'attribute.view' => 'admin.category-attributes.index',
        'blog_post.view' => 'admin.blog-posts.index',
        'blog_category.view' => 'admin.blog-categories.index',
        'home_page.update' => 'admin.home-page.index',
        'user.view' => 'admin.users.index',
        'role.view' => 'admin.roles.index',
    ];

    public static function homeFor(User $user): ?string
    {
        foreach (self::PAGES as $permission => $route) {
            if ($user->can($permission)) {
                return route($route);
            }
        }

        return null;
    }
}
