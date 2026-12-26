<?php

namespace App\Services\Marketplace;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\ManufacturerAddress;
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
  public function latestProducts(int $limit = 8): Collection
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
   * A real volume price to show in the hero: the best tier of the newest product that gets cheaper with quantity.
   *
   * @param  Collection<int, Product>  $products
   * @return array{product: Product, price: string, quantity: int, saving: int}|null
   */
  public function volumePriceExample(Collection $products): ?array
  {
      foreach ($products as $product) {
          $first = $product->pricingTiers->sortBy('min_quantity')->first();
          $best = $product->pricingTiers->sortBy('price')->first();

          if ($first && $best && $best->price > 0 && $best->price < $first->price) {
              return [
                  'product' => $product,
                  'price' => Product::formatPrice((float) $best->price),
                  'quantity' => (int) $best->min_quantity,
                  // Rounded down, so the page never promises more than the price list gives.
                  'saving' => (int) floor((1 - $best->price / $first->price) * 100),
              ];
          }
      }

      return null;
  }

  /**
   * @return array{manufacturers: int, products: int, categories: int, states: int}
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
          'states' => ManufacturerAddress::query()
              ->whereHas('manufacturer', fn ($query) => $query->approved())
              ->pluck('state')
              ->map(fn (?string $state) => mb_strtolower(trim((string) $state)))
              ->filter()
              ->unique()
              ->count(),
      ];
  }
}
