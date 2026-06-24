<?php

namespace App\Services\Marketplace;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Category;
use App\Models\Manufacturer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class MarketplaceManufacturerService
{
  public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator
  {
      $query = Manufacturer::query()
          ->where('approval_status', ManufacturerApprovalStatus::Approved)
          ->with(['addresses', 'socialLinks', 'documents'])
          ->withCount(['products' => fn ($q) => $q->approved()]);

      if ($search = trim((string) ($filters['search'] ?? ''))) {
          $query->where(function ($builder) use ($search) {
              $builder->where('company_name', 'like', "%{$search}%")
                  ->orWhere('business_type', 'like', "%{$search}%")
                  ->orWhere('business_description', 'like', "%{$search}%");
          });
      }

      if ($businessType = trim((string) ($filters['business_type'] ?? ''))) {
          $query->where('business_type', 'like', "%{$businessType}%");
      }

      if ($categoryId = $filters['category_id'] ?? null) {
          $query->whereHas('products', fn ($q) => $q->approved()->where('category_id', $categoryId));
      }

      if ($location = trim((string) ($filters['location'] ?? ''))) {
          $query->whereHas('addresses', function ($q) use ($location) {
              $q->where('city', 'like', "%{$location}%")
                  ->orWhere('state', 'like', "%{$location}%")
                  ->orWhere('country', 'like', "%{$location}%");
          });
      }

      $sort = $filters['sort'] ?? 'latest';

      return $query
          ->when($sort === 'name', fn ($q) => $q->orderBy('company_name'))
          ->when($sort !== 'name', fn ($q) => $q->latest())
          ->paginate($perPage)
          ->withQueryString();
  }

  public function findBySlug(string $slug): Manufacturer
  {
      return Manufacturer::query()
          ->where('company_slug', $slug)
          ->where('approval_status', ManufacturerApprovalStatus::Approved)
          ->with(['addresses', 'socialLinks', 'documents'])
          ->withCount(['products' => fn ($q) => $q->approved()])
          ->firstOrFail();
  }

  /**
   * @return Collection<int, string>
   */
  public function businessTypes(): Collection
  {
      return Manufacturer::query()
          ->where('approval_status', ManufacturerApprovalStatus::Approved)
          ->whereNotNull('business_type')
          ->distinct()
          ->orderBy('business_type')
          ->pluck('business_type');
  }

  /**
   * @return Collection<int, Category>
   */
  public function filterCategories(): Collection
  {
      return Category::query()->active()->orderBy('name')->get();
  }
}
