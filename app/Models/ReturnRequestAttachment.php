<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRequestAttachment extends Model
{
    use HasUuid;

    /** Evidence can show addresses and invoices, so it is never on the public disk. */
    public const DISK = 'local';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    public function returnRequest(): BelongsTo
    {
        return $this->belongsTo(ReturnRequest::class);
    }
}
