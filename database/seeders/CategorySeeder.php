<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** @var array<string, Category> */
    private array $categories = [];

    public function run(): void
    {
        $definitions = require database_path('seeders/data/categories.php');

        DB::transaction(function () use ($definitions) {
            $this->removeExistingCategories();

            $parentSortOrder = 1;

            foreach ($definitions as $parentName => $definition) {
                $parent = $this->createCategory(
                    name: $parentName,
                    description: $definition['description'] ?? null,
                    parentId: null,
                    sortOrder: $parentSortOrder++,
                );

                $this->categories[$parent->slug] = $parent;

                $subcategorySortOrder = 1;

                foreach ($definition['subcategories'] ?? [] as $subcategoryName) {
                    $subcategoryName = trim((string) $subcategoryName);

                    if ($subcategoryName === '') {
                        continue;
                    }

                    $subcategory = $this->createCategory(
                        name: $subcategoryName,
                        description: null,
                        parentId: $parent->id,
                        sortOrder: $subcategorySortOrder++,
                    );

                    $this->categories[$subcategory->slug] = $subcategory;
                }
            }
        });
    }

    /**
     * @return array<string, Category>
     */
    public function seededCategories(): array
    {
        return $this->categories;
    }

    private function removeExistingCategories(): void
    {
        while (Category::withTrashed()->exists()) {
            $leafCategory = Category::withTrashed()
                ->whereDoesntHave('children', fn ($query) => $query->withTrashed())
                ->first();

            if (! $leafCategory) {
                break;
            }

            $leafCategory->forceDelete();
        }
    }

    private function createCategory(
        string $name,
        ?string $description,
        ?string $parentId,
        int $sortOrder,
    ): Category {
        $slug = $this->resolveSlug($name, $parentId);

        return Category::query()->create([
            'id' => (string) Str::uuid(),
            'parent_id' => $parentId,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'sort_order' => $sortOrder,
            'is_active' => true,
        ]);
    }

    private function resolveSlug(string $name, ?string $parentId): string
    {
        $base = Str::slug($name) ?: Str::slug(Str::random(8));
        $candidate = $base;
        $counter = 1;

        while (Category::withTrashed()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        if ($parentId) {
            return $candidate;
        }

        return $candidate;
    }
}
