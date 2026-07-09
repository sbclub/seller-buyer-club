<?php

namespace App\Services\Marketplace;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MarketplaceHomeService
{
  /**
   * @return Collection<int, Manufacturer>
   */
  public function featuredManufacturers(int $limit = 4, int $productsPerManufacturer = 3): Collection
  {
      return Manufacturer::query()
          ->where('approval_status', ManufacturerApprovalStatus::Approved)
          ->with([
              'addresses',
              'documents',
              'products' => fn ($query) => $query
                  ->approved()
                  ->with(['category', 'pricingTiers', 'images', 'inventory'])
                  ->latest()
                  ->limit($productsPerManufacturer),
          ])
          ->withCount(['products' => fn ($q) => $q->approved()])
          ->latest()
          ->limit($limit)
          ->get();
  }

  /**
   * @return Collection<int, Product>
   */
  public function latestProducts(int $limit = 10): Collection
  {
      return Product::query()
          ->approved()
          ->with(['manufacturer', 'category', 'pricingTiers', 'images'])
          ->latest()
          ->limit($limit)
          ->get();
  }

  /**
   * @return Collection<int, Category>
   */
  public function popularCategories(int $limit = 8): Collection
  {
      return Category::query()
          ->active()
          ->withCount(['products' => fn ($query) => $query->approved()])
          ->orderByDesc('products_count')
          ->limit($limit)
          ->get();
  }

  /**
   * @return array{manufacturers: int, products: int, categories: int}
   */
  public function platformStats(): array
  {
      return [
          'manufacturers' => Manufacturer::query()
              ->where('approval_status', ManufacturerApprovalStatus::Approved)
              ->count(),
          'products' => Product::query()->approved()->count(),
          'categories' => Category::query()->active()->count(),
      ];
  }
}
