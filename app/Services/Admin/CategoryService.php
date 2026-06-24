<?php

namespace App\Services\Admin;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    private const SORTABLE_COLUMNS = [
        'name',
        'slug',
        'sort_order',
        'is_active',
        'created_at',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Category::query()
            ->with('parent')
            ->withCount(['products', 'children']);

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (array_key_exists('parent_id', $filters) && $filters['parent_id'] !== null && $filters['parent_id'] !== '') {
            if ($filters['parent_id'] === 'root') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $filters['parent_id']);
            }
        }

        if (array_key_exists('is_active', $filters) && $filters['is_active'] !== null && $filters['is_active'] !== '') {
            $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        if ($createdFrom = $filters['created_from'] ?? null) {
            $query->whereDate('created_at', '>=', $createdFrom);
        }

        if ($createdTo = $filters['created_to'] ?? null) {
            $query->whereDate('created_at', '<=', $createdTo);
        }

        $sortBy = $filters['sort_by'] ?? 'sort_order';
        $sortDir = strtolower((string) ($filters['sort_dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';

        if (! in_array($sortBy, self::SORTABLE_COLUMNS, true)) {
            $sortBy = 'sort_order';
        }

        return $query
            ->orderBy($sortBy, $sortDir)
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return Collection<int, array{id: string, name: string, depth: int}>
     */
    public function parentSelectOptions(?Category $excludeCategory = null): Collection
    {
        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();
        $grouped = $categories->groupBy(fn (Category $category) => $category->parent_id ?? 'root');
        $excludeIds = $excludeCategory ? $excludeCategory->excludedParentIds() : [];

        return $this->buildParentOptions($grouped, 'root', 0, $excludeIds);
    }

    public function create(array $data): Category
    {
        return $this->persist(new Category, $data);
    }

    public function update(Category $category, array $data): Category
    {
        return $this->persist($category, $data);
    }

    public function delete(Category $category): void
    {
        if ($category->children()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Cannot delete a category that has child categories. Reassign or delete children first.',
            ]);
        }

        if ($category->products()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Cannot delete a category that has products assigned.',
            ]);
        }

        DB::transaction(fn () => $category->delete());
    }

    private function persist(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data) {
            $parentId = $data['parent_id'] ?? null;
            $this->assertValidParent($category, $parentId);

            $data = $this->storeImages($category, $data);
            $data['slug'] = $this->resolveSlug(
                $data['name'],
                $data['slug'] ?? null,
                $category->exists ? $category->id : null,
            );

            $category->fill($data)->save();

            return $category->refresh();
        });
    }

    private function assertValidParent(Category $category, ?string $parentId): void
    {
        if (blank($parentId)) {
            return;
        }

        if ($category->exists && $parentId === $category->id) {
            throw ValidationException::withMessages([
                'parent_id' => 'A category cannot be its own parent.',
            ]);
        }

        if ($category->exists && in_array($parentId, $category->getDescendantIds(), true)) {
            throw ValidationException::withMessages([
                'parent_id' => 'A category cannot be assigned to its own descendant.',
            ]);
        }
    }

    private function resolveSlug(string $name, ?string $slug, ?string $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $name) ?: Str::slug(Str::random(8));
        $candidate = $base;
        $counter = 1;

        while ($this->slugExists($candidate, $ignoreId)) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function slugExists(string $slug, ?string $ignoreId = null): bool
    {
        return Category::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }

    private function storeImages(Category $category, array $data): array
    {
        foreach (['icon', 'banner_image'] as $field) {
            if (($data[$field] ?? null) instanceof UploadedFile) {
                if ($category->{$field}) {
                    Storage::disk('public')->delete($category->{$field});
                }

                $data[$field] = $data[$field]->store('categories', 'public');
            } else {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * @param  Collection<string, Collection<int, Category>>  $grouped
     * @param  list<string>  $excludeIds
     * @return Collection<int, array{id: string, name: string, depth: int}>
     */
    private function buildParentOptions(Collection $grouped, string $parentKey, int $depth, array $excludeIds): Collection
    {
        $options = collect();

        foreach ($grouped->get($parentKey, collect()) as $category) {
            if (in_array($category->id, $excludeIds, true)) {
                continue;
            }

            $options->push([
                'id' => $category->id,
                'name' => $category->name,
                'depth' => $depth,
            ]);

            $options = $options->merge(
                $this->buildParentOptions($grouped, $category->id, $depth + 1, $excludeIds),
            );
        }

        return $options;
    }
}
