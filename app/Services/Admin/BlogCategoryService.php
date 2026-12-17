<?php

namespace App\Services\Admin;

use App\Models\BlogCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogCategoryService
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = BlogCategory::query()->withCount('posts');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%"));
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', $filters['is_active'] === '1');
        }

        return $query->orderBy('sort_order')->orderBy('name')->paginate($perPage)->withQueryString();
    }

    public function create(array $data): BlogCategory
    {
        return $this->persist(new BlogCategory, $data);
    }

    public function update(BlogCategory $category, array $data): BlogCategory
    {
        return $this->persist($category, $data);
    }

    public function delete(BlogCategory $category): void
    {
        $count = $category->posts()->count();

        if ($count > 0) {
            throw ValidationException::withMessages([
                'category' => $count === 1
                    ? 'This category still has 1 post. Move it to another category before deleting the category.'
                    : "This category still has {$count} posts. Move them to another category before deleting the category.",
            ]);
        }

        $category->delete();
    }

    private function persist(BlogCategory $category, array $data): BlogCategory
    {
        return DB::transaction(function () use ($category, $data) {
            $category->fill([
                'name' => trim($data['name']),
                'slug' => $this->uniqueSlug($data['slug'] ?? null, $data['name'], $category->exists ? $category->id : null),
                'description' => $data['description'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ])->save();

            return $category->refresh();
        });
    }

    private function uniqueSlug(?string $slug, string $name, ?string $ignoreId): string
    {
        $base = Str::slug($slug ?: $name) ?: 'category-'.Str::lower(Str::random(6));
        $candidate = $base;
        $counter = 2;

        while (BlogCategory::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
