<?php

namespace App\Services\Marketplace;

use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Services\Admin\ProductService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MarketplaceProductService
{
  /** The figure shown as "From ₹…": the lowest volume price, or the base price without tiers. */
  private const STARTING_PRICE = 'COALESCE((SELECT MIN(price) FROM product_pricing_tiers WHERE product_pricing_tiers.product_id = products.id), products.base_price)';

  public function __construct(private readonly ProductService $catalogue) {}

  public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator
  {
      $query = Product::query()
          ->publiclyVisible()
          ->with(['manufacturer', 'category', 'inventory', 'pricingTiers', 'images']);

      if ($search = trim((string) ($filters['search'] ?? ''))) {
          $query->where(function ($builder) use ($search) {
              $builder->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$search}%")
                      ->orWhereHas('parent', fn ($parent) => $parent->where('name', 'like', "%{$search}%")));
          });
      }

      if ($categoryId = $filters['category_id'] ?? null) {
          $query->whereIn('category_id', Category::withDescendants($categoryId));
      }

      if ($manufacturerId = $filters['manufacturer_id'] ?? null) {
          $query->where('manufacturer_id', $manufacturerId);
      }

      if (($minPrice = $filters['min_price'] ?? null) !== null) {
          $query->whereRaw(self::STARTING_PRICE.' >= CAST(? AS DECIMAL(15, 2))', [(float) $minPrice]);
      }

      if (($maxPrice = $filters['max_price'] ?? null) !== null) {
          $query->whereRaw(self::STARTING_PRICE.' <= CAST(? AS DECIMAL(15, 2))', [(float) $maxPrice]);
      }

      foreach (array_filter($filters['specs'] ?? [], filled(...)) as $attributeId => $value) {
          $query->whereHas('attributeValues', fn ($q) => $q->where('attribute_id', $attributeId)
              ->where(fn ($match) => $match->where('value', $value)->orWhere('value', 'like', '%'.json_encode($value).'%')));
      }

      $sort = $filters['sort'] ?? 'latest';

      return $query
          ->when($sort === 'price_asc', fn ($q) => $q->orderByRaw(self::STARTING_PRICE.' asc'))
          ->when($sort === 'price_desc', fn ($q) => $q->orderByRaw(self::STARTING_PRICE.' desc'))
          ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
          ->when($sort === 'latest', fn ($q) => $q->latest())
          ->paginate($perPage)
          ->withQueryString();
  }

  public function findBySlug(string $slug): Product
  {
      return Product::query()
          ->publiclyVisible()
          ->where('slug', $slug)
          ->with([
              'manufacturer' => fn ($q) => $q->with(['addresses', 'documents'])->withCount(['products' => fn ($p) => $p->approved()]),
              'category.parent',
              'inventory',
              'pricingTiers',
              'images',
              'videos',
              'attributeValues.attribute.options',
          ])
          ->firstOrFail();
  }

  /**
   * Sports with their sub-categories, each carrying the number of products guests can see.
   *
   * @return Collection<int, Category>
   */
  public function filterCategories(): Collection
  {
      $counts = Category::publicProductCounts();
      $withCount = fn (Category $category) => $category->setAttribute('public_products_count', $counts[$category->id] ?? 0);

      return Category::query()
          ->active()
          ->roots()
          ->with(['children' => fn ($query) => $query->active()])
          ->orderBy('sort_order')
          ->orderBy('name')
          ->get()
          ->each(function (Category $sport) use ($withCount) {
              $withCount($sport);
              $sport->children->each($withCount);
          });
  }

  /**
   * Specifications a buyer can filter by once a sport is chosen: those with fixed options.
   *
   * @return Collection<int, CategoryAttribute>
   */
  public function filterAttributes(?string $categoryId): Collection
  {
      $category = $categoryId ? Category::query()->active()->find($categoryId) : null;

      return $category
          ? $this->catalogue->categoryAttributes($category)
              ->filter(fn (CategoryAttribute $attribute) => $attribute->is_filterable && $attribute->options->isNotEmpty())
              ->values()
          : collect();
  }

  /**
   * @return Collection<int, Manufacturer>
   */
  public function filterManufacturers(): Collection
  {
      return Manufacturer::query()
          ->approved()
          ->orderBy('company_name')
          ->get(['id', 'company_name', 'company_slug']);
  }
}
