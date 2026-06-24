<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttributeInputType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryAttributeIndexRequest;
use App\Http\Requests\Admin\CategoryAttributeStoreRequest;
use App\Http\Requests\Admin\CategoryAttributeUpdateRequest;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Services\Admin\CategoryAttributeService;
use App\Services\Admin\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class CategoryAttributeController extends Controller
{
    public function __construct(
        private readonly CategoryAttributeService $service,
        private readonly CategoryService $categoryService,
    ) {}

    public function index(CategoryAttributeIndexRequest $request): View
    {
        $filters = $request->validated();
        $category = isset($filters['category_id'])
            ? Category::find($filters['category_id'])
            : null;

        return view('admin.category-attributes.index', [
            'attributes' => $this->service->paginate(
                $filters,
                (int) ($filters['per_page'] ?? 15),
            ),
            'filters' => $filters,
            'category' => $category,
            'inputTypes' => AttributeInputType::cases(),
            'categoryOptions' => $this->categoryService->parentSelectOptions(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', CategoryAttribute::class);

        $attribute = new CategoryAttribute;

        if ($categoryId = request('category_id')) {
            $attribute->category_id = $categoryId;
        }

        return view('admin.category-attributes.create', [
            'categoryAttribute' => $attribute,
            'categoryOptions' => $this->categoryService->parentSelectOptions(),
            'inputTypes' => AttributeInputType::cases(),
        ]);
    }

    public function store(CategoryAttributeStoreRequest $request): RedirectResponse
    {
        $attribute = $this->service->create($request->validated());

        return redirect()
            ->route('admin.category-attributes.show', $attribute)
            ->with('status', 'Attribute created successfully.');
    }

    public function show(CategoryAttribute $categoryAttribute): View
    {
        $this->authorize('view', $categoryAttribute);

        $categoryAttribute->load(['category', 'options']);

        $activities = Activity::forSubject($categoryAttribute)
            ->with('causer')
            ->latest()
            ->limit(15)
            ->get();

        return view('admin.category-attributes.show', [
            'categoryAttribute' => $categoryAttribute,
            'activities' => $activities,
        ]);
    }

    public function edit(CategoryAttribute $categoryAttribute): View
    {
        $this->authorize('update', $categoryAttribute);

        $categoryAttribute->load('options');

        return view('admin.category-attributes.edit', [
            'categoryAttribute' => $categoryAttribute,
            'categoryOptions' => $this->categoryService->parentSelectOptions(),
            'inputTypes' => AttributeInputType::cases(),
        ]);
    }

    public function update(CategoryAttributeUpdateRequest $request, CategoryAttribute $categoryAttribute): RedirectResponse
    {
        $this->service->update($categoryAttribute, $request->validated());

        return redirect()
            ->route('admin.category-attributes.show', $categoryAttribute)
            ->with('status', 'Attribute updated successfully.');
    }

    public function destroy(CategoryAttribute $categoryAttribute): RedirectResponse
    {
        $this->authorize('delete', $categoryAttribute);
        $this->service->delete($categoryAttribute);

        return redirect()
            ->route('admin.category-attributes.index', ['category_id' => $categoryAttribute->category_id])
            ->with('status', 'Attribute deleted successfully.');
    }
}
