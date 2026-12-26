<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Adds the standard specification fields that are missing. Fields and options that
 * already exist are left exactly as the admin team configured them.
 */
class CategoryAttributeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('seeders/data/category_attributes.php') as $path => $definitions) {
            $category = $this->findCategory($path);

            if (! $category) {
                continue;
            }

            foreach ($definitions as $index => $definition) {
                $exists = CategoryAttribute::withTrashed()
                    ->where('category_id', $category->id)
                    ->where('slug', $definition['slug'])
                    ->exists();

                if ($exists) {
                    continue;
                }

                // Ids are set here because DatabaseSeeder runs without model events.
                $attribute = CategoryAttribute::unguarded(fn () => CategoryAttribute::create([
                    'id' => (string) Str::uuid(),
                    'category_id' => $category->id,
                    'name' => $definition['name'],
                    'slug' => $definition['slug'],
                    'input_type' => $definition['type'],
                    'unit' => $definition['unit'] ?? null,
                    'is_required' => $definition['required'] ?? true,
                    'is_filterable' => true,
                    'is_variant' => false,
                    'applies_to_children' => $definition['inherit'] ?? true,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]));

                foreach ($definition['options'] ?? [] as $optionIndex => $label) {
                    $attribute->options()->forceCreate([
                        'id' => (string) Str::uuid(),
                        'label' => $label,
                        'value' => Str::slug($label),
                        'sort_order' => $optionIndex + 1,
                    ]);
                }
            }
        }
    }

    private function findCategory(string $path): ?Category
    {
        [$parentSlug, $childSlug] = array_pad(explode('/', $path, 2), 2, null);

        $parent = Category::query()->whereNull('parent_id')->where('slug', $parentSlug)->first();

        if (! $parent || $childSlug === null) {
            return $parent;
        }

        return Category::query()
            ->where('parent_id', $parent->id)
            ->where(fn ($query) => $query->where('slug', $childSlug)->orWhere('slug', "{$parentSlug}-{$childSlug}"))
            ->first();
    }
}
