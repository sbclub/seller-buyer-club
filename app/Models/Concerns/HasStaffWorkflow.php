<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Shared by everything customers submit: contact messages, returns, inquiries and samples.
 */
trait HasStaffWorkflow
{
    use LogsActivity;

    protected static function bootHasStaffWorkflow(): void
    {
        static::saving(function (Model $case) {
            if ($case->isDirty('status')) {
                $case->closed_at = $case->isClosed() ? ($case->closed_at ?? now()) : null;
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'assigned_to', 'staff_notes'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to')->withTrashed();
    }

    public function isClosed(): bool
    {
        return in_array($this->status?->value, ['closed', 'rejected', 'delivered', 'cancelled'], true);
    }

    /**
     * "none", "me" or "anyone" – the owner filter used by every queue.
     */
    public function scopeOwnedBy(Builder $query, string $owner, ?int $userId): Builder
    {
        return match ($owner) {
            'none' => $query->whereNull('assigned_to'),
            'me' => $query->where('assigned_to', $userId),
            default => $query,
        };
    }
}
