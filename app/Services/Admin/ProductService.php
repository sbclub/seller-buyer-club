<?php

namespace App\Services\Admin;

use App\Enums\ProductStatus;
use App\Enums\StockStatus;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductService
{
    private const SORTABLE_COLUMNS = [
        'name',
        'sku',
        'base_price',
        'status',
        'created_at',
    ];

    /**
     * @var list<string>
     */
    private const EXCLUDED_ATTRIBUTE_SLUGS = [
        'dimensions',
        'load-capacity',
    ];

    /**
     * Fixed product columns that a category attribute can also describe. When the category
     * has the attribute, only the attribute is used, so each fact is stored once.
     *
     * @var array<string, list<string>>
     */
    public const ATTRIBUTE_CONCEPTS = [
        'grade' => ['grade'],
        'weight' => ['item_weight', 'weight_unit'],
        'weight-kg' => ['item_weight', 'weight_unit'],
        'age-group' => ['age_group'],
    ];

    public function __construct(private readonly ProductImageProcessor $imageProcessor) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Product::query()
            ->with(['category', 'manufacturer', 'inventory'])
            ->withCount('images');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $filters['category_id'] ?? null) {
            $query->whereIn('category_id', Category::withDescendants($categoryId));
        }

        if ($manufacturerId = $filters['manufacturer_id'] ?? null) {
            $query->where('manufacturer_id', $manufacturerId);
        }

        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        if (($minPrice = $filters['min_price'] ?? null) !== null) {
            $query->where('base_price', '>=', $minPrice);
        }

        if (($maxPrice = $filters['max_price'] ?? null) !== null) {
            $query->where('base_price', '<=', $maxPrice);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = strtolower((string) ($filters['sort_dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        if (! in_array($sortBy, self::SORTABLE_COLUMNS, true)) {
            $sortBy = 'created_at';
        }

        return $query
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * The category's own attributes plus those its parents pass down. When both define the
     * same slug, the one closest to the product wins.
     *
     * @return Collection<int, CategoryAttribute>
     */
    public function categoryAttributes(Category $category): Collection
    {
        $lineage = $category->getAncestors()->push($category);

        $attributes = CategoryAttribute::query()
            ->whereIn('category_id', $lineage->pluck('id'))
            ->where('is_active', true)
            ->whereNotIn('slug', self::EXCLUDED_ATTRIBUTE_SLUGS)
            ->with('options')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->groupBy('category_id');

        return $lineage
            ->flatMap(fn (Category $level) => ($attributes[$level->id] ?? collect())
                ->filter(fn (CategoryAttribute $attribute) => $level->is($category) || $attribute->applies_to_children))
            ->keyBy('slug')
            ->values();
    }

    /**
     * Everything that still has to be confirmed before guests may see the product.
     *
     * @return list<string>
     */
    public function publicationIssues(Product $product): array
    {
        $product->loadMissing(['category', 'manufacturer', 'inventory', 'pricingTiers', 'images', 'attributeValues']);
        $issues = $this->completenessIssues($product);

        if (! $product->manufacturer) {
            array_unshift($issues, 'Choose the supplier.');
        } elseif (! $product->manufacturer->isApproved()) {
            array_unshift($issues, "The supplier {$product->manufacturer->company_name} is not approved yet ({$product->manufacturer->approval_status->label()}).");
        }

        return $issues;
    }

    /**
     * @return list<string>
     */
    private function completenessIssues(Product $product): array
    {
        $issues = [];

        if (! $product->category) {
            $issues[] = 'Choose a category.';
        }

        if (blank($product->description) && blank($product->short_description)) {
            $issues[] = 'Add a description.';
        }

        $price = $product->startingPrice();
        if ($price === null || $price <= 0) {
            $issues[] = 'Confirm a price above zero.';
        }

        if (! $product->moq) {
            $issues[] = 'Confirm the minimum order quantity.';
        }

        $stock = $product->stockStatus();
        if ($stock === StockStatus::Unknown) {
            $issues[] = 'Confirm the stock status.';
        } elseif ($stock === StockStatus::PreOrder && ! $product->inventory->lead_time_days) {
            $issues[] = 'Add a lead time for the pre-order.';
        }

        if (blank($product->primary_image) && $product->images->isEmpty()) {
            $issues[] = 'Add at least one product photo.';
        }

        if ($product->category) {
            $answered = $product->attributeValues->filter(fn ($value) => filled($value->value))->pluck('attribute_id');

            foreach ($this->categoryAttributes($product->category) as $attribute) {
                if ($attribute->is_required && ! $answered->contains($attribute->id)) {
                    $issues[] = "Fill in {$attribute->name}.";
                }
            }
        }

        return $issues;
    }

    private function assertReadyFor(Product $product, string $status): void
    {
        $issues = match ($status) {
            ProductStatus::Approved->value => $this->publicationIssues($product),
            ProductStatus::PendingApproval->value => $product->manufacturer_id
                ? $this->completenessIssues($product->loadMissing(['category', 'inventory', 'pricingTiers', 'images', 'attributeValues']))
                : ['Choose the supplier.'],
            default => [],
        };

        if ($issues !== []) {
            $goal = $status === ProductStatus::Approved->value ? 'published' : 'sent for approval';

            throw ValidationException::withMessages([
                'status' => ["This product cannot be {$goal} yet:", ...$issues],
            ]);
        }
    }

    public function create(array $data): Product
    {
        return $this->persist(new Product, $data);
    }

    public function update(Product $product, array $data): Product
    {
        return $this->persist($product, $data);
    }

    public function updateStatus(Product $product, string $status, ?string $remarks = null): Product
    {
        return DB::transaction(function () use ($product, $status, $remarks) {
            $this->assertReadyFor($product, $status);
            $product->status = $status;

            if ($status === ProductStatus::Approved->value) {
                $product->approved_at = now();
                $product->approved_by = Auth::id();
                $product->rejection_reason = null;
            }

            if ($status === ProductStatus::Rejected->value) {
                $product->rejection_reason = $remarks;
            }

            $product->save();

            return $product->refresh();
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(fn () => $product->delete());
    }

    private function persist(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $inventory = $data['inventory'] ?? null;
            // Present but empty means every volume price was removed; absent means "leave as is".
            $tiers = array_key_exists('pricing_tiers', $data) ? ($data['pricing_tiers'] ?? []) : null;
            $attributeValues = $data['attribute_values'] ?? null;
            $galleryImages = $data['gallery_images'] ?? [];
            $removeGalleryIds = $data['remove_gallery_images'] ?? [];
            $videos = $data['videos'] ?? null;
            $removeVideoIds = $data['remove_videos'] ?? [];
            $primaryImage = $data['primary_image'] ?? null;

            unset(
                $data['inventory'],
                $data['pricing_tiers'],
                $data['attribute_values'],
                $data['gallery_images'],
                $data['remove_gallery_images'],
                $data['videos'],
                $data['remove_videos'],
                $data['primary_image'],
                $data['parent_category_id'],
                $data['subcategory_id'],
            );

            $product->fill($data);
            $product->name = $data['name'] ?? $product->name ?? '';
            $product->manufacturer_id = $data['manufacturer_id'] ?? $product->manufacturer_id;
            $product->category_id = $data['category_id'] ?? $product->category_id;
            $this->dropDuplicatedColumns($product);
            if (blank($product->sku)) {
                $product->sku = 'SKU-'.strtoupper(Str::random(10));
            }
            $product->slug = $this->resolveSlug((string) $product->name, $data['slug'] ?? null, $product->exists ? $product->id : null);
            $product->save();

            if ($primaryImage instanceof UploadedFile) {
                $this->deleteStoredFile($product->primary_image);
                $processed = $this->imageProcessor->process($primaryImage, "products/{$product->id}");
                $product->update(['primary_image' => $processed['path']]);
            }

            $this->syncGalleryImages($product, $galleryImages, $removeGalleryIds);
            $this->syncVideos($product, $videos, $removeVideoIds);

            if ($inventory !== null) {
                $quantity = $inventory['stock_quantity'] ?? null;

                $product->inventory()->updateOrCreate([], [
                    ...$inventory,
                    'stock_quantity' => $quantity,
                    'stock_status' => StockStatus::resolve($inventory['stock_status'] ?? null, $quantity === null ? null : (int) $quantity)->value,
                ]);
            }

            if ($tiers !== null) {
                $tiers = array_values(array_filter(
                    $tiers,
                    static fn ($tier) => filled($tier['min_quantity'] ?? null) && filled($tier['price'] ?? null),
                ));

                $product->pricingTiers()->delete();

                if ($tiers !== []) {
                    $product->pricingTiers()->createMany($tiers);
                }
            }

            if ($attributeValues !== null) {
                $this->syncAttributeValues($product, $attributeValues);
            }

            // Fresh: the relations may have been loaded before the new values were saved.
            $product->refresh()->load([
                'category',
                'manufacturer',
                'inventory',
                'pricingTiers',
                'images',
                'videos',
                'attributeValues.attribute',
            ]);

            // Also stops an edit from leaving a live product without its price, photo or stock.
            $this->assertReadyFor($product, $product->status->value);

            return $product;
        });
    }

    private function dropDuplicatedColumns(Product $product): void
    {
        $category = $product->category_id ? Category::query()->find($product->category_id) : null;

        if (! $category) {
            return;
        }

        foreach ($this->categoryAttributes($category) as $attribute) {
            foreach (self::ATTRIBUTE_CONCEPTS[$attribute->slug] ?? [] as $column) {
                $product->{$column} = null;
            }
        }
    }

    private function resolveSlug(string $name, ?string $slug, ?string $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $name) ?: Str::slug(Str::random(8));
        $candidate = $base;
        $counter = 1;

        while (Product::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    /**
     * @param  array<int, UploadedFile>  $galleryImages
     * @param  array<int, string>  $removeGalleryIds
     */
    private function syncGalleryImages(Product $product, array $galleryImages, array $removeGalleryIds): void
    {
        if ($removeGalleryIds !== []) {
            $product->images()->whereIn('id', $removeGalleryIds)->get()->each(function (ProductImage $image) {
                $this->deleteStoredFile($image->image_path);
                $this->deleteStoredFile($image->thumbnail_path);
                $image->delete();
            });
        }

        $sortOrder = (int) $product->images()->max('sort_order');

        foreach ($galleryImages as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $processed = $this->imageProcessor->process($file, "products/{$product->id}/gallery");

            $product->images()->create([
                'image_path' => $processed['path'],
                'thumbnail_path' => $processed['thumbnail_path'],
                'is_primary' => false,
                'sort_order' => ++$sortOrder,
            ]);
        }
    }

    /**
     * @param  array<int, array{title?: string, video_url?: string, video_file?: UploadedFile}>|null  $videos
     * @param  array<int, string>  $removeVideoIds
     */
    private function syncVideos(Product $product, ?array $videos, array $removeVideoIds): void
    {
        if ($removeVideoIds !== []) {
            $product->videos()->whereIn('id', $removeVideoIds)->get()->each(function ($video) {
                if (str_starts_with((string) $video->video_url, 'products/')) {
                    $this->deleteStoredFile($video->video_url);
                }
                $video->delete();
            });
        }

        if ($videos === null) {
            return;
        }

        foreach ($videos as $videoData) {
            $url = $videoData['video_url'] ?? null;

            if (($videoData['video_file'] ?? null) instanceof UploadedFile) {
                $url = $videoData['video_file']->store("products/{$product->id}/videos", 'public');
            }

            if (blank($url)) {
                continue;
            }

            $product->videos()->create([
                'video_url' => $url,
                'title' => $videoData['title'] ?? null,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $attributeValues
     */
    private function syncAttributeValues(Product $product, array $attributeValues): void
    {
        $product->attributeValues()->delete();
        $category = $product->category_id ? Category::query()->find($product->category_id) : null;
        $allowed = $category ? $this->categoryAttributes($category)->keyBy('id') : collect();

        foreach ($attributeValues as $attributeId => $value) {
            // A field left over from another category, or an option that no longer exists, is not stored.
            if (! $attribute = $allowed->get($attributeId)) {
                continue;
            }

            if ($attribute->options->isNotEmpty()) {
                $chosen = array_intersect((array) $value, $attribute->options->pluck('value')->all());
                $value = is_array($value) ? $chosen : ($chosen[0] ?? null);
            }

            if (blank($value)) {
                continue;
            }

            if (is_array($value)) {
                $value = json_encode(array_values($value));
            }

            $product->attributeValues()->create([
                'attribute_id' => $attributeId,
                'value' => (string) $value,
            ]);
        }
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
