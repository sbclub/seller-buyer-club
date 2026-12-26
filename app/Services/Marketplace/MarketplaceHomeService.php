<?php

namespace App\Services\Marketplace;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Support\Collection;

class MarketplaceHomeService
{
  /**
   * @return Collection<int, Manufacturer>
   */
  public function featuredManufacturers(int $limit = 4, int $productsPerManufacturer = 3): Collection
  {
      return Manufacturer::query()
          ->approved()
          ->whereHas('products', fn ($query) => $query->approved())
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
          ->publiclyVisible()
          ->with(['manufacturer', 'category', 'inventory', 'pricingTiers', 'images'])
          ->latest()
          ->limit($limit)
          ->get();
  }

  /**
   * Sports with the most products guests can see. A sport's own sub-categories count towards it.
   *
   * @return Collection<int, Category>
   */
  public function popularCategories(int $limit = 8): Collection
  {
      $counts = Category::publicProductCounts();

      return Category::query()
          ->active()
          ->roots()
          ->orderBy('sort_order')
          ->orderBy('name')
          ->get()
          ->each(fn (Category $category) => $category->setAttribute('public_products_count', $counts[$category->id] ?? 0))
          ->sortByDesc('public_products_count')
          ->take($limit)
          ->values();
  }

  /**
   * @return array{manufacturers: int, products: int, categories: int}
   */
  public function platformStats(): array
  {
      return [
          'manufacturers' => Manufacturer::query()->approved()->count(),
          'products' => Product::query()->publiclyVisible()->count(),
          'categories' => Category::query()
              ->active()
              ->roots()
              ->pluck('id')
              ->intersect(array_keys(array_filter(Category::publicProductCounts())))
              ->count(),
      ];
  }
}
