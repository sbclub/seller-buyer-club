<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryIndexRequest;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Models\Category;
use App\Services\Admin\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class CategoryController extends Controller
{
    public function __construct(private readonly CategoryService $service) {}

    public function index(CategoryIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.categories.index', [
            'categories' => $this->service->paginate(
                $filters,
                (int) ($filters['per_page'] ?? 15),
            ),
            'publicCounts' => Category::publicProductCounts(),
            'parentOptions' => $this->service->parentSelectOptions(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Category::class);

        $category = new Category;

        if ($parentId = request('parent_id')) {
            $category->parent_id = $parentId;
        }

        return view('admin.categories.create', [
            'category' => $category,
            'parentOptions' => $this->service->parentSelectOptions(),
        ]);
    }

    public function store(CategoryStoreRequest $request): RedirectResponse
    {
        $category = $this->service->create($request->validated());

        return redirect()
            ->route('admin.categories.show', $category)
            ->with('status', 'Category created successfully.');
    }

    public function show(Category $category): View
    {
        $this->authorize('view', $category);

        $category->load([
            'parent',
            'children' => fn ($query) => $query->withCount('products', 'children'),
        ])->loadCount('products');

        $activities = Activity::forSubject($category)
            ->with('causer')
            ->latest()
            ->limit(15)
            ->get();

        return view('admin.categories.show', [
            'category' => $category,
            'publicCounts' => Category::publicProductCounts(),
            'activities' => $activities,
        ]);
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('admin.categories.edit', [
            'category' => $category,
            'parentOptions' => $this->service->parentSelectOptions($category),
        ]);
    }

    public function update(CategoryUpdateRequest $request, Category $category): RedirectResponse
    {
        $this->service->update($category, $request->validated());

        return redirect()
            ->route('admin.categories.show', $category)
            ->with('status', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);
        $this->service->delete($category);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Category deleted successfully.');
    }
}
