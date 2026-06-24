<?php

namespace App\Models;

use App\Enums\BuyerStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Buyer extends Model
{
    use HasUuid, LogsActivity, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => BuyerStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(BuyerAddress::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(BuyerContact::class);
    }

    public function billingAddress(): HasOne
    {
        return $this->hasOne(BuyerAddress::class)->where('type', 'billing');
    }

    public function shippingAddress(): HasOne
    {
        return $this->hasOne(BuyerAddress::class)->where('type', 'shipping');
    }

    public function primaryContact(): HasOne
    {
        return $this->hasOne(BuyerContact::class)->where('is_primary', true);
    }
}
