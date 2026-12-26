<?php

namespace App\Services\Admin;

use App\Enums\ContactMessageStatus;
use App\Models\ContactMessage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ContactMessageAdminService
{
    private const SORTABLE_COLUMNS = [
        'created_at',
        'status',
        'reference_number',
        'name',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = ContactMessage::query()->with('assignee');

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        if ($owner = $filters['owner'] ?? null) {
            $query->ownedBy($owner, auth()->id());
        }

        if ($inquiryType = $filters['inquiry_type'] ?? null) {
            $query->where('inquiry_type', $inquiryType);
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

    public function updateStatus(ContactMessage $contactMessage, ContactMessageStatus $status): ContactMessage
    {
        return DB::transaction(function () use ($contactMessage, $status) {
            $contactMessage->update(['status' => $status]);

            return $contactMessage->fresh();
        });
    }
}
