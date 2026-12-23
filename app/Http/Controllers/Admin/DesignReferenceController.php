<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/**
 * Shows the standalone home page design concepts (design-references/*.html) to admin staff.
 * They contain sample names, numbers and reviews, so they must not be public.
 */
class DesignReferenceController extends Controller
{
    public const PAGES = [
        'trade-network' => 'home-1-trade-network.html',
        'enterprise-editorial' => 'home-2-enterprise-editorial.html',
        'smart-sourcing' => 'home-3-smart-sourcing.html',
    ];

    public function __invoke(?string $page = null): Response
    {
        $path = base_path('design-references/'.($page === null ? 'index.html' : self::PAGES[$page]));

        abort_unless(is_file($path), 404);

        // The files link to each other and to /public with relative paths; point those at real URLs.
        $replacements = ['../public/assets/' => asset('assets').'/'];
        foreach (self::PAGES as $slug => $file) {
            $replacements[$file] = route('admin.design-references', $slug);
        }

        return response(strtr(file_get_contents($path), $replacements))
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'no-store, private');
    }
}
