<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Product extends Model
{
    use HasUuid, LogsActivity, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'base_price' => 'decimal:2',
            'item_weight' => 'decimal:2',
            'status' => ProductStatus::class,
            'product_tags' => 'array',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(ProductVideo::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(ProductInventory::class);
    }

    public function pricingTiers(): HasMany
    {
        return $this->hasMany(ProductPricingTier::class)->orderBy('min_quantity');
    }

    public function attributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(ProductInquiry::class);
    }

    public function sampleRequests(): HasMany
    {
        return $this->hasMany(SampleRequest::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::Approved);
    }

    /**
     * @return Collection<int, Product>
     */
    public function relatedProducts(int $limit = 6): Collection
    {
        return static::query()
            ->approved()
            ->where('category_id', $this->category_id)
            ->whereKeyNot($this->getKey())
            ->with(['manufacturer', 'inventory'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function startingPrice(): float
    {
        $tierPrice = $this->pricingTiers()->orderBy('price')->value('price');

        return (float) ($tierPrice ?? $this->base_price);
    }

    /**
     * @return array{min: float, max: float}
     */
    public function priceRange(): array
    {
        $prices = $this->relationLoaded('pricingTiers')
            ? $this->pricingTiers->pluck('price')->map(fn ($price) => (float) $price)
            : $this->pricingTiers()->pluck('price')->map(fn ($price) => (float) $price);

        if ($prices->isEmpty()) {
            $base = (float) $this->base_price;

            return ['min' => $base, 'max' => $base];
        }

        return ['min' => $prices->min(), 'max' => $prices->max()];
    }

    public function stockStatusLabel(): string
    {
        return match ($this->inventory?->stock_status) {
            'in_stock' => 'In Stock',
            'out_of_stock' => 'Out of Stock',
            'pre_order' => 'Pre-order',
            default => 'Available',
        };
    }

    public function imageUrl(): ?string
    {
        if ($this->primary_image) {
            return storage_public_url($this->primary_image);
        }

        $image = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->orderBy('sort_order')->first();

        if (! $image) {
            return null;
        }

        return storage_public_url($image->thumbnail_path ?: $image->image_path);
    }
}
