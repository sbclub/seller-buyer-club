<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManufacturerImportBatch extends Model
{
    use HasUuid;

    public const PREVIEW = 'preview';

    public const IMPORTED = 'imported';

    public const ROLLED_BACK = 'rolled_back';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'mapping' => 'array',
            'rows' => 'array',
            'results' => 'array',
            'imported_at' => 'datetime',
            'rolled_back_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function manufacturers(): HasMany
    {
        return $this->hasMany(Manufacturer::class, 'import_batch_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::IMPORTED => 'Imported',
            self::ROLLED_BACK => 'Rolled back',
            default => 'Preview – nothing saved yet',
        };
    }
}
