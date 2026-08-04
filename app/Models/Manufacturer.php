<?php

namespace App\Models;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ManufacturerDocumentType;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Manufacturer extends Model
{
    use HasUuid, LogsActivity, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'annual_turnover' => 'decimal:2',
            'is_product_customizable' => 'boolean',
            'selling_on_other_platforms' => 'boolean',
            'approval_status' => ManufacturerApprovalStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(ManufacturerAddress::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ManufacturerDocument::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(ManufacturerContact::class);
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(ManufacturerBankAccount::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(ManufacturerSocialLink::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(ManufacturerVerification::class)->latest();
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function registeredAddress(): HasOne
    {
        return $this->hasOne(ManufacturerAddress::class)->where('type', 'registered');
    }

    public function factoryAddress(): HasOne
    {
        return $this->hasOne(ManufacturerAddress::class)->where('type', 'factory');
    }

    public function logoUrl(): ?string
    {
        return $this->company_logo ? storage_public_url($this->company_logo) : null;
    }

    public function bannerUrl(): ?string
    {
        $factoryImage = $this->relationLoaded('documents')
            ? $this->documents->firstWhere('document_type', ManufacturerDocumentType::FactoryImage->value)
            : $this->documents()->where('document_type', ManufacturerDocumentType::FactoryImage->value)->first();

        if ($factoryImage) {
            return storage_public_url($factoryImage->file_path);
        }

        return null;
    }

    public function defaultBannerUrl(): string
    {
        return asset('assets/marketplace/images/mfg-banner-default.jpg');
    }

    /**
     * @return list<string>
     */
    public function factoryImageUrls(): array
    {
        $documents = $this->relationLoaded('documents')
            ? $this->documents->where('document_type', ManufacturerDocumentType::FactoryImage->value)
            : $this->documents()->where('document_type', ManufacturerDocumentType::FactoryImage->value)->get();

        return $documents
            ->map(fn (ManufacturerDocument $document) => storage_public_url($document->file_path))
            ->filter()
            ->values()
            ->all();
    }
}
