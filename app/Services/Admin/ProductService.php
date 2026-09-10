<?php

namespace App\Services\Admin;

use App\Enums\ProductStatus;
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
            $query->where('category_id', $categoryId);
        }

        if ($manufacturerId = $filters['manufacturer_id'] ?? null) {
            $query->where('manufacturer_id', $manufacturerId);
        }

        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        if ($minPrice = $filters['min_price'] ?? null) {
            $query->where('base_price', '>=', $minPrice);
        }

        if ($maxPrice = $filters['max_price'] ?? null) {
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
     * @return Collection<int, CategoryAttribute>
     */
    public function categoryAttributes(Category $category): Collection
    {
        return $category->attributes()
            ->where('is_active', true)
            ->whereNotIn('slug', self::EXCLUDED_ATTRIBUTE_SLUGS)
            ->with('options')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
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
            $tiers = $data['pricing_tiers'] ?? null;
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
            $product->base_price = $data['base_price'] ?? $product->base_price ?? 0;
            $product->moq = $data['moq'] ?? $product->moq ?? 1;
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
                $inventory = array_filter(
                    $inventory,
                    static fn ($value) => $value !== null && $value !== '',
                );

                if ($inventory !== []) {
                    $product->inventory()->updateOrCreate([], $inventory);
                }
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

            return $product->load([
                'category',
                'manufacturer',
                'inventory',
                'pricingTiers',
                'images',
                'videos',
                'attributeValues.attribute',
            ]);
        });
    }

    private function resolveSlug(string $name, ?string $slug, ?string $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $name) ?: Str::slug(Str::random(8));
        $candidate = $base;
        $counter = 1;

        while (Product::query()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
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

        foreach ($attributeValues as $attributeId => $value) {
            if (blank($value) && $value !== '0') {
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
