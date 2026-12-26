<?php

namespace App\Models;

use App\Enums\ReturnRequestStatus;
use App\Models\Concerns\HasStaffWorkflow;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnRequest extends Model
{
    use HasStaffWorkflow, HasUuid, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => ReturnRequestStatus::class,
            'closed_at' => 'datetime',
            'confirmation_sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'report_window_hours' => 'integer',
        ];
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReturnRequestAttachment::class);
    }

    /**
     * Last moment a defect could be reported, using the window in force when the form was sent.
     */
    public function reportDeadline(): ?Carbon
    {
        return $this->delivered_at?->copy()->addHours($this->report_window_hours ?? config('sbc.returns.report_window_hours'));
    }

    /**
     * Null when the delivery time is not known. A report exactly at the deadline is in time.
     */
    public function reportedInTime(): ?bool
    {
        $deadline = $this->reportDeadline();

        return $deadline ? ($this->created_at ?? now())->lessThanOrEqualTo($deadline) : null;
    }
}
