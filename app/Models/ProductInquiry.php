<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use App\Models\Concerns\DescribesProduct;
use App\Models\Concerns\HasStaffWorkflow;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductInquiry extends Model
{
    use DescribesProduct, HasStaffWorkflow, HasUuid, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => InquiryStatus::class,
            'last_replied_at' => 'datetime',
            'closed_at' => 'datetime',
            'confirmation_sent_at' => 'datetime',
            'quantity' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * What a quote request without a product was looking for.
     */
    public function getGeneralLabelAttribute(): string
    {
        $context = collect([$this->category?->name, $this->search_context ? "“{$this->search_context}”" : null])->filter()->join(' · ');

        return $context === '' ? 'General quote request' : "Quote request: {$context}";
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
