<?php

namespace App\Services\Admin;

use App\Enums\ReturnRequestStatus;
use App\Models\ReturnRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ReturnRequestAdminService
{
    private const SORTABLE_COLUMNS = [
        'created_at',
        'status',
        'reference_number',
        'name',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = ReturnRequest::query()->with('assignee');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%");
            });
        }

        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        if ($owner = $filters['owner'] ?? null) {
            $query->ownedBy($owner, auth()->id());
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

    public function updateStatus(ReturnRequest $returnRequest, ReturnRequestStatus $status): ReturnRequest
    {
        return DB::transaction(function () use ($returnRequest, $status) {
            $returnRequest->update(['status' => $status]);

            return $returnRequest->fresh();
        });
    }
}
