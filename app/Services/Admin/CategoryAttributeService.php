<?php

namespace App\Services\Admin;

use App\Enums\AttributeInputType;
use App\Models\CategoryAttribute;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryAttributeService
{
    private const SORTABLE_COLUMNS = [
        'name',
        'slug',
        'input_type',
        'sort_order',
        'is_active',
        'created_at',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = CategoryAttribute::query()
            ->with('category')
            ->withCount('options');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $filters['category_id'] ?? null) {
            $query->where('category_id', $categoryId);
        }

        if ($inputType = $filters['input_type'] ?? null) {
            $query->where('input_type', $inputType);
        }

        if (array_key_exists('is_active', $filters) && $filters['is_active'] !== null && $filters['is_active'] !== '') {
            $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        if (array_key_exists('is_required', $filters) && $filters['is_required'] !== null && $filters['is_required'] !== '') {
            $query->where('is_required', filter_var($filters['is_required'], FILTER_VALIDATE_BOOLEAN));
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

    public function create(array $data): CategoryAttribute
    {
        return $this->persist(new CategoryAttribute, $data);
    }

    public function update(CategoryAttribute $attribute, array $data): CategoryAttribute
    {
        return $this->persist($attribute, $data);
    }

    public function delete(CategoryAttribute $attribute): void
    {
        if ($attribute->productValues()->exists()) {
            throw ValidationException::withMessages([
                'attribute' => 'Cannot delete an attribute that is used by products.',
            ]);
        }

        DB::transaction(fn () => $attribute->delete());
    }

    private function persist(CategoryAttribute $attribute, array $data): CategoryAttribute
    {
        return DB::transaction(function () use ($attribute, $data) {
            $options = $data['options'] ?? [];
            unset($data['options']);

            $categoryId = $data['category_id'] ?? $attribute->category_id;
            $data['slug'] = $this->resolveSlug(
                $data['name'],
                $data['slug'] ?? null,
                $categoryId,
                $attribute->exists ? $attribute->id : null,
            );

            $inputType = $data['input_type'] ?? $attribute->input_type;
            $typeEnum = $inputType instanceof AttributeInputType
                ? $inputType
                : AttributeInputType::from((string) $inputType);

            if (! $typeEnum->requiresOptions()) {
                $options = [];
            }

            $attribute->fill($data)->save();

            $attribute->options()->delete();

            foreach ($options as $index => $option) {
                if (blank($option['label'] ?? null) || blank($option['value'] ?? null)) {
                    continue;
                }

                $attribute->options()->create([
                    'label' => $option['label'],
                    'value' => $option['value'],
                    'sort_order' => $index,
                ]);
            }

            if ($typeEnum->requiresOptions() && $attribute->options()->count() === 0) {
                throw ValidationException::withMessages([
                    'options' => 'At least one option is required for this input type.',
                ]);
            }

            return $attribute->load('options', 'category');
        });
    }

    private function resolveSlug(string $name, ?string $slug, string $categoryId, ?string $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $name) ?: Str::slug(Str::random(8));
        $candidate = $base;
        $counter = 1;

        while ($this->slugExists($candidate, $categoryId, $ignoreId)) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function slugExists(string $slug, string $categoryId, ?string $ignoreId = null): bool
    {
        return CategoryAttribute::query()
            ->where('category_id', $categoryId)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
