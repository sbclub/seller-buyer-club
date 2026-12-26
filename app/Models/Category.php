<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Category extends Model
{
    use HasUuid, LogsActivity, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /**
     * @return list<string>
     */
    public function getDescendantIds(): array
    {
        $ids = [];
        $level = [$this->getKey()];

        while ($level !== []) {
            $level = static::query()->whereIn('parent_id', $level)->pluck('id')->all();
            $ids = array_merge($ids, $level);
        }

        return $ids;
    }

    /**
     * A sport together with everything filed under it, so "Cricket" also finds bats.
     *
     * @return list<string>
     */
    public static function withDescendants(string $categoryId): array
    {
        $category = static::query()->find($categoryId);

        return $category ? [$category->getKey(), ...$category->getDescendantIds()] : [$categoryId];
    }

    /**
     * Products guests can see in each category, with child categories added to their parents.
     *
     * @return array<string, int>
     */
    public static function publicProductCounts(): array
    {
        $direct = Product::query()
            ->publiclyVisible()
            ->whereNotNull('category_id')
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $parents = static::query()->pluck('parent_id', 'id');
        $counts = $parents->map(fn () => 0)->all();

        foreach ($direct as $categoryId => $total) {
            for ($id = $categoryId; $id !== null && isset($counts[$id]); $id = $parents[$id]) {
                $counts[$id] += (int) $total;
            }
        }

        return $counts;
    }

    /**
     * @return Collection<int, Category>
     */
    public function getAncestors(): Collection
    {
        $ancestors = collect();
        $parent = $this->parent;

        while ($parent) {
            $ancestors->prepend($parent);
            $parent = $parent->parent;
        }

        return $ancestors;
    }

    public function getBreadcrumbPath(): string
    {
        return $this->getAncestors()
            ->pluck('name')
            ->push($this->name)
            ->implode(' › ');
    }

    /**
     * @return list<string>
     */
    public function excludedParentIds(): array
    {
        return array_merge([$this->id], $this->getDescendantIds());
    }
}
