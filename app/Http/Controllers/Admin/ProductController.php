<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductIndexRequest;
use App\Http\Requests\Admin\ProductStoreRequest;
use App\Http\Requests\Admin\ProductUpdateRequest;
use App\Http\Requests\Admin\ProductUpdateStatusRequest;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Services\Admin\CategoryService;
use App\Services\Admin\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $service,
        private readonly CategoryService $categoryService,
    ) {}

    public function index(ProductIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.products.index', [
            'products' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
            'statuses' => ProductStatus::cases(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'manufacturers' => Manufacturer::query()->whereHas('products')->orWhere('approval_status', 'approved')->orderBy('company_name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        $product = new Product(['status' => ProductStatus::Draft]);

        return view('admin.products.create', [
            'product' => $product,
            ...$this->formData($product),
        ]);
    }

    public function store(ProductStoreRequest $request): RedirectResponse
    {
        $product = $this->service->create($this->validatedWithUploads($request));

        return redirect()
            ->route('admin.products.show', $product)
            ->with('status', $this->savedMessage($product));
    }

    public function show(Product $product): View
    {
        $this->authorize('view', $product);

        $product->load([
            'category',
            'manufacturer',
            'inventory',
            'pricingTiers',
            'images',
            'videos',
            'attributeValues.attribute.options',
            'approver',
        ]);

        $activities = Activity::forSubject($product)
            ->with('causer')
            ->latest()
            ->limit(15)
            ->get();

        return view('admin.products.show', [
            'product' => $product,
            'relatedProducts' => $product->relatedProducts(),
            'activities' => $activities,
            'statuses' => ProductStatus::cases(),
            'publicationIssues' => $this->service->publicationIssues($product),
        ]);
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        $product->load(['inventory', 'pricingTiers', 'images', 'videos', 'attributeValues']);

        return view('admin.products.edit', ['product' => $product, ...$this->formData($product)]);
    }

    public function update(ProductUpdateRequest $request, Product $product): RedirectResponse
    {
        $this->service->update($product, $this->validatedWithUploads($request));

        return redirect()
            ->route('admin.products.show', $product)
            ->with('status', $this->savedMessage($product->fresh()));
    }

    public function updateStatus(ProductUpdateStatusRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $this->service->updateStatus($product, $validated['status'], $validated['remarks'] ?? null);

        return redirect()
            ->route('admin.products.show', $product)
            ->with('status', 'Product status updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $this->service->delete($product);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product deleted successfully.');
    }

    public function categoryAttributes(Category $category): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        return response()->json(
            $this->service->categoryAttributes($category)->map(fn ($attribute) => [
                'id' => $attribute->id,
                'name' => $attribute->name,
                'slug' => $attribute->slug,
                'unit' => $attribute->unit,
                'inherited' => $attribute->category_id !== $category->id,
                'input_type' => $attribute->input_type->value,
                'is_required' => $attribute->is_required,
                'options' => $attribute->options->map(fn ($option) => [
                    'label' => $option->label,
                    'value' => $option->value,
                ])->values(),
            ]),
        );
    }

    public function subcategories(Category $category): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        return response()->json(
            $category->children()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Category $child) => [
                    'id' => $child->id,
                    'name' => $child->name,
                ])
                ->values(),
        );
    }

    private function savedMessage(Product $product): string
    {
        return match ($product->status) {
            ProductStatus::Draft => 'Private draft saved. It is not visible on the marketplace.',
            ProductStatus::PendingApproval => 'Product saved and sent for approval.',
            default => 'Product updated successfully.',
        };
    }

    private function formData(Product $product): array
    {
        $category = $product->category_id
            ? Category::with('parent')->find($product->category_id)
            : null;

        $parentCategoryId = old('parent_category_id', $category?->parent_id ?? $category?->id);
        $subcategoryId = old('subcategory_id', $category?->parent_id ? $category->id : null);
        $attributeCategoryId = $subcategoryId ?: $parentCategoryId;
        $attributeCategory = $attributeCategoryId ? Category::find($attributeCategoryId) : null;

        return [
            'parentCategories' => Category::query()->active()->roots()->orderBy('name')->get(),
            'manufacturers' => Manufacturer::query()
                ->eligibleForProducts()
                ->when($product->manufacturer_id, fn ($query, $id) => $query->orWhere('id', $id))
                ->orderBy('company_name')
                ->get(['id', 'company_name', 'approval_status']),
            'attributeConcepts' => ProductService::ATTRIBUTE_CONCEPTS,
            'categoryAttributes' => $attributeCategory ? $this->service->categoryAttributes($attributeCategory) : collect(),
            'parentCategoryId' => $parentCategoryId,
            'subcategoryId' => $subcategoryId,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedWithUploads(ProductStoreRequest $request): array
    {
        $data = $request->validated();

        $data['category_id'] = $data['subcategory_id'] ?? $data['parent_category_id'] ?? null;
        unset($data['parent_category_id'], $data['subcategory_id']);

        if ($request->hasFile('primary_image')) {
            $data['primary_image'] = $request->file('primary_image');
        }

        $galleryImages = $request->file('gallery_images');
        if (is_array($galleryImages)) {
            $data['gallery_images'] = array_values(array_filter(
                $galleryImages,
                static fn ($file) => $file instanceof \Illuminate\Http\UploadedFile && $file->isValid(),
            ));
        }

        return $data;
    }
}
