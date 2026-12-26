<?php

namespace App\Services\Admin;

use App\Enums\InquiryStatus;
use App\Models\ProductInquiry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InquiryService
{
    private const SORTABLE_COLUMNS = [
        'created_at',
        'status',
        'inquiry_number',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = ProductInquiry::query()
            ->with(['product', 'category', 'manufacturer', 'buyer.user', 'assignee']);

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('inquiry_number', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%")
                    ->orWhere('contact_phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        if ($owner = $filters['owner'] ?? null) {
            $query->ownedBy($owner, auth()->id());
        }

        if ($productId = $filters['product_id'] ?? null) {
            $query->where('product_id', $productId);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = strtolower((string) ($filters['sort_dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        if (! in_array($sortBy, self::SORTABLE_COLUMNS, true)) {
            $sortBy = 'created_at';
        }

        return $query
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function updateStatus(ProductInquiry $inquiry, InquiryStatus $status): ProductInquiry
    {
        return DB::transaction(function () use ($inquiry, $status) {
            $inquiry->update(['status' => $status]);

            return $inquiry->fresh(['product', 'manufacturer', 'buyer.user']);
        });
    }
}
