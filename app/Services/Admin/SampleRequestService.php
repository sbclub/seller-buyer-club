<?php

namespace App\Services\Admin;

use App\Enums\SampleRequestStatus;
use App\Models\SampleRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SampleRequestService
{
    private const SORTABLE_COLUMNS = [
        'created_at',
        'status',
        'request_number',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = SampleRequest::query()
            ->with(['product', 'manufacturer', 'buyer.user', 'assignee']);

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('request_number', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%")
                    ->orWhere('contact_phone', 'like', "%{$search}%")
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

    public function updateStatus(SampleRequest $sampleRequest, SampleRequestStatus $status, ?string $rejectionReason = null): SampleRequest
    {
        return DB::transaction(function () use ($sampleRequest, $status, $rejectionReason) {
            $payload = ['status' => $status];

            if ($status === SampleRequestStatus::Approved) {
                $payload['approved_at'] = now();
                $payload['rejected_at'] = null;
                $payload['rejection_reason'] = null;
            }

            if ($status === SampleRequestStatus::Rejected) {
                $payload['rejected_at'] = now();
                $payload['rejection_reason'] = $rejectionReason;
            }

            $sampleRequest->update($payload);

            return $sampleRequest->fresh(['product', 'manufacturer', 'buyer.user']);
        });
    }
}
