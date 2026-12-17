<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Services\Marketplace\BlogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private readonly BlogService $blog) {}

    public function index(Request $request): View
    {
        $search = $this->searchTerm($request);
        // The featured post is left out of the grid on every page, and shown on top of page 1.
        $featured = $search ? null : $this->blog->featured();

        return view('marketplace.blog.index', [
            'posts' => $this->blog->paginate(['search' => $search, 'exclude_id' => $featured?->id]),
            'featured' => $request->integer('page', 1) <= 1 ? $featured : null,
            'search' => $search,
            'heading' => $search ? 'Search results' : 'SBC Insights',
            'intro' => $search
                ? 'Articles matching “'.$search.'”.'
                : 'Guides, market updates and sourcing tips for wholesale buyers and manufacturers.',
            'activeCategory' => null,
            'activeTag' => null,
            'sidebar' => $this->blog->sidebar(),
        ]);
    }

    public function category(string $slug): View
    {
        $category = $this->blog->findCategory($slug);

        return view('marketplace.blog.index', [
            'posts' => $this->blog->paginate(['category_id' => $category->id]),
            'featured' => null,
            'search' => null,
            'heading' => $category->name,
            'intro' => $category->description ?: 'All articles in '.$category->name.'.',
            'activeCategory' => $category,
            'activeTag' => null,
            'sidebar' => $this->blog->sidebar(),
        ]);
    }

    public function tag(string $slug): View
    {
        $tag = $this->blog->findTag($slug);

        return view('marketplace.blog.index', [
            'posts' => $this->blog->paginate(['tag_id' => $tag->id]),
            'featured' => null,
            'search' => null,
            'heading' => '#'.$tag->name,
            'intro' => 'Articles tagged “'.$tag->name.'”.',
            'activeCategory' => null,
            'activeTag' => $tag,
            'sidebar' => $this->blog->sidebar(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->blog->findPost($slug);
        $this->blog->recordView($post);

        return view('marketplace.blog.show', [
            'post' => $post,
            'related' => $this->blog->related($post),
            'adjacent' => $this->blog->adjacent($post),
            'sidebar' => $this->blog->sidebar($post),
        ]);
    }

    private function searchTerm(Request $request): ?string
    {
        $term = trim((string) $request->query('q', ''));

        return $term === '' ? null : mb_substr($term, 0, 100);
    }
}
