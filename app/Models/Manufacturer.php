<?php

namespace App\Models;

use App\Enums\BusinessType;
use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ManufacturerDocumentType;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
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
            'invitation_sent_at' => 'datetime',
            'is_unbranded' => 'boolean',
            'is_product_customizable' => 'boolean',
            'selling_on_other_platforms' => 'boolean',
            'approval_status' => ManufacturerApprovalStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            // Identity numbers stay in the record itself, not in the activity history.
            ->logExcept(['aadhar_number', 'pan_number'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approval_status', ManufacturerApprovalStatus::Approved);
    }

    public function scopeAwaitingReview(Builder $query): Builder
    {
        return $query->whereIn('approval_status', ManufacturerApprovalStatus::awaitingReview());
    }

    /**
     * Suppliers a private product draft may be saved against. Publishing needs an approved one.
     */
    public function scopeEligibleForProducts(Builder $query): Builder
    {
        return $query->whereNotIn('approval_status', [
            ManufacturerApprovalStatus::Rejected,
            ManufacturerApprovalStatus::Suspended,
        ]);
    }

    public function isDraft(): bool
    {
        return $this->approval_status === ManufacturerApprovalStatus::Draft;
    }

    public function isApproved(): bool
    {
        return $this->approval_status === ManufacturerApprovalStatus::Approved;
    }

    public function businessTypeLabel(): ?string
    {
        return BusinessType::display($this->business_type);
    }

    public function brandLabel(): ?string
    {
        return $this->is_unbranded ? 'Unbranded' : ($this->brand_name ?: null);
    }

    /**
     * City and state only. SBC manages contact between buyers and suppliers, so public
     * pages never show the street address, phone, email or website.
     */
    public function publicLocation(): ?string
    {
        $address = $this->addresses->firstWhere('type', 'registered') ?? $this->addresses->first();

        return $address
            ? (collect([$address->city, $address->state])->filter()->join(', ') ?: null)
            : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ManufacturerImportBatch::class, 'import_batch_id');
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

    public function operatingAddress(): HasOne
    {
        return $this->hasOne(ManufacturerAddress::class)->where('type', 'operating');
    }

    public function factoryAddress(): HasOne
    {
        return $this->hasOne(ManufacturerAddress::class)->where('type', 'factory');
    }

    /**
     * Logo to display anywhere a manufacturer is shown: the company logo, then the
     * brand logo, and finally the default SBC logo when neither was uploaded.
     */
    public function logoUrl(): string
    {
        return $this->companyLogoUrl() ?? $this->brandLogoUrl() ?? static::defaultLogoUrl();
    }

    public function hasCustomLogo(): bool
    {
        return filled($this->company_logo) || filled($this->brand_logo);
    }

    public function companyLogoUrl(): ?string
    {
        return storage_public_url($this->company_logo);
    }

    public function brandLogoUrl(): ?string
    {
        return storage_public_url($this->brand_logo);
    }

    public static function defaultLogoUrl(): string
    {
        return asset('assets/marketplace/images/sbc-logo-icon.svg');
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
        return asset('assets/marketplace/images/sports/workshop.svg');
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
