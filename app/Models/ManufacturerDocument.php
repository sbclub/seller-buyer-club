<?php

namespace App\Models;

use App\Enums\ManufacturerDocumentType;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManufacturerDocument extends Model
{
    use HasUuid;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    /**
     * Factory photos are shown on the supplier page. Identity and tax documents are private
     * and only leave the server through the permission-checked admin route.
     */
    public static function diskFor(string $type): string
    {
        return $type === ManufacturerDocumentType::FactoryImage->value ? 'public' : 'local';
    }

    public function viewUrl(): string
    {
        return $this->document_type === ManufacturerDocumentType::FactoryImage->value
            ? (string) storage_public_url($this->file_path)
            : route('admin.manufacturers.documents.show', [$this->manufacturer_id, $this->id]);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
