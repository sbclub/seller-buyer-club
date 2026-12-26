<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Staff changes to one home page section. Null content or image means "use the original".
 */
class HomePageSection extends Model
{
    use HasUuid, LogsActivity;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $attributes = ['is_visible' => true];

    protected function casts(): array
    {
        return ['content' => 'array', 'is_visible' => 'boolean'];
    }

    public function isEdited(): bool
    {
        return $this->content !== null || $this->image !== null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['section', 'content', 'image', 'is_visible'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
