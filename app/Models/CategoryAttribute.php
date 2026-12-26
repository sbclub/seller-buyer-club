<?php

namespace App\Models;

use App\Enums\AttributeInputType;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class CategoryAttribute extends Model
{
    use HasUuid, LogsActivity, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'input_type' => AttributeInputType::class,
            'is_required' => 'boolean',
            'is_filterable' => 'boolean',
            'is_variant' => 'boolean',
            'applies_to_children' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(AttributeOption::class, 'attribute_id')->orderBy('sort_order');
    }

    public function productValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class, 'attribute_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Text shown to buyers for a stored value: option labels instead of codes, with the unit.
     */
    public function displayValue(?string $stored): string
    {
        $decoded = json_decode((string) $stored, true);
        $values = is_array($decoded) ? $decoded : [(string) $stored];
        $labels = $this->options->pluck('label', 'value');

        $text = collect($values)->map(fn ($value) => $labels[$value] ?? $value)->implode(', ');

        return $this->unit ? "{$text} {$this->unit}" : $text;
    }

    public function requiresOptions(): bool
    {
        return $this->input_type instanceof AttributeInputType
            ? $this->input_type->requiresOptions()
            : false;
    }
}
