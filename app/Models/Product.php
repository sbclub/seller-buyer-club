<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\StockStatus;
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
     * What guests may see: an approved product from a supplier that is itself approved.
     * Suspending or rejecting a supplier therefore hides its products straight away.
     */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->approved()->whereHas('manufacturer', fn (Builder $supplier) => $supplier->approved());
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === ProductStatus::Approved && (bool) $this->manufacturer?->isApproved();
    }

    /**
     * @return Collection<int, Product>
     */
    public function relatedProducts(int $limit = 6): Collection
    {
        return static::query()
            ->publiclyVisible()
            ->where('category_id', $this->category_id)
            ->whereKeyNot($this->getKey())
            ->with(['manufacturer', 'category', 'inventory', 'pricingTiers', 'images'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Lowest unit price a buyer can reach. Search filters and sorting use the same figure.
     */
    public function startingPrice(): ?float
    {
        return $this->priceRange()['min'] ?? null;
    }

    /**
     * Volume prices replace the base price once there are any. Null while no price is confirmed.
     *
     * @return array{min: float, max: float}|null
     */
    public function priceRange(): ?array
    {
        $prices = $this->pricingTiers->pluck('price')->map(fn ($price) => (float) $price);

        if ($prices->isEmpty()) {
            return $this->base_price === null
                ? null
                : ['min' => (float) $this->base_price, 'max' => (float) $this->base_price];
        }

        return ['min' => $prices->min(), 'max' => $prices->max()];
    }

    /**
     * The one price text used on cards, the detail page, inquiries and sample requests.
     */
    public function priceLabel(): string
    {
        $range = $this->priceRange();

        if ($range === null) {
            return 'Price on request';
        }

        return $range['min'] === $range['max']
            ? self::formatPrice($range['min'])
            : self::formatPrice($range['min']).' – '.self::formatPrice($range['max']);
    }

    public static function formatPrice(float $price): string
    {
        return '₹'.number_format($price, fmod($price, 1.0) === 0.0 ? 0 : 2);
    }

    /**
     * Unit price for an order quantity; the base price applies outside the volume tiers.
     */
    public function unitPriceFor(int $quantity): ?float
    {
        $tier = $this->pricingTiers->first(fn (ProductPricingTier $tier) => $quantity >= $tier->min_quantity
            && ($tier->max_quantity === null || $quantity <= $tier->max_quantity));

        $price = $tier?->price ?? $this->base_price;

        return $price === null ? null : (float) $price;
    }

    public function moqLabel(): string
    {
        return $this->moq ? number_format($this->moq).' '.str('unit')->plural($this->moq) : 'On request';
    }

    public function stockStatus(): StockStatus
    {
        $quantity = $this->inventory?->stock_quantity;

        return StockStatus::resolve($this->inventory?->stock_status, $quantity === null ? null : (int) $quantity);
    }

    public function stockStatusLabel(): string
    {
        return $this->stockStatus()->label();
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
