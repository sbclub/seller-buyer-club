<?php

namespace App\Models;

use App\Enums\SampleRequestStatus;
use App\Models\Concerns\DescribesProduct;
use App\Models\Concerns\HasStaffWorkflow;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SampleRequest extends Model
{
    use DescribesProduct, HasStaffWorkflow, HasUuid, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => SampleRequestStatus::class,
            'sample_cost' => 'decimal:2',
            'quantity' => 'integer',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'closed_at' => 'datetime',
            'confirmation_sent_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function contactLabel(): string
    {
        return $this->contact_name
            ?: $this->buyer?->user?->name
            ?: 'Guest';
    }
}
