<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogCategoryIndexRequest;
use App\Http\Requests\Admin\BlogCategoryStoreRequest;
use App\Http\Requests\Admin\BlogCategoryUpdateRequest;
use App\Models\BlogCategory;
use App\Services\Admin\BlogCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct(private readonly BlogCategoryService $service) {}

    public function index(BlogCategoryIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.blog-categories.index', [
            'categories' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', BlogCategory::class);

        return view('admin.blog-categories.create', ['category' => new BlogCategory(['is_active' => true])]);
    }

    public function store(BlogCategoryStoreRequest $request): RedirectResponse
    {
        $category = $this->service->create($request->validated());

        return redirect()->route('admin.blog-categories.show', $category)->with('status', 'Blog category created.');
    }

    public function show(BlogCategory $blogCategory): View
    {
        $this->authorize('view', $blogCategory);

        return view('admin.blog-categories.show', [
            'category' => $blogCategory->loadCount('posts'),
            'posts' => $blogCategory->posts()->latest('published_at')->latest()->paginate(15),
        ]);
    }

    public function edit(BlogCategory $blogCategory): View
    {
        $this->authorize('update', $blogCategory);

        return view('admin.blog-categories.edit', ['category' => $blogCategory]);
    }

    public function update(BlogCategoryUpdateRequest $request, BlogCategory $blogCategory): RedirectResponse
    {
        $category = $this->service->update($blogCategory, $request->validated());

        return redirect()->route('admin.blog-categories.show', $category)->with('status', 'Blog category updated.');
    }

    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        $this->authorize('delete', $blogCategory);
        $this->service->delete($blogCategory);

        return redirect()->route('admin.blog-categories.index')->with('status', 'Blog category deleted.');
    }
}
