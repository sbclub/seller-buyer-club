<?php

namespace App\Services\Marketplace;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MarketplaceProductService
{
  public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator
  {
      $query = Product::query()
          ->approved()
          ->with(['manufacturer', 'category', 'inventory', 'pricingTiers', 'images']);

      if ($search = trim((string) ($filters['search'] ?? ''))) {
          $query->where(function ($builder) use ($search) {
              $builder->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
          });
      }

      if ($categoryId = $filters['category_id'] ?? null) {
          $query->where('category_id', $categoryId);
      }

      if ($manufacturerId = $filters['manufacturer_id'] ?? null) {
          $query->where('manufacturer_id', $manufacturerId);
      }

      if ($minPrice = $filters['min_price'] ?? null) {
          $query->where('base_price', '>=', $minPrice);
      }

      if ($maxPrice = $filters['max_price'] ?? null) {
          $query->where('base_price', '<=', $maxPrice);
      }

      $sort = $filters['sort'] ?? 'latest';

      return $query
          ->when($sort === 'price_asc', fn ($q) => $q->orderBy('base_price'))
          ->when($sort === 'price_desc', fn ($q) => $q->orderByDesc('base_price'))
          ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
          ->when($sort === 'latest', fn ($q) => $q->latest())
          ->paginate($perPage)
          ->withQueryString();
  }

  public function findBySlug(string $slug): Product
  {
      return Product::query()
          ->approved()
          ->where('slug', $slug)
          ->with([
              'manufacturer' => fn ($q) => $q->with(['addresses', 'socialLinks', 'documents'])->withCount(['products' => fn ($p) => $p->approved()]),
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
   * @return Collection<int, Category>
   */
  public function filterCategories(): Collection
  {
      return Category::query()->active()->orderBy('name')->get();
  }

  /**
   * @return Collection<int, Manufacturer>
   */
  public function filterManufacturers(): Collection
  {
      return Manufacturer::query()
          ->where('approval_status', ManufacturerApprovalStatus::Approved)
          ->orderBy('company_name')
          ->get(['id', 'company_name', 'company_slug']);
  }
}
