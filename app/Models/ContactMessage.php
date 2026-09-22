<?php

namespace App\Models;

use App\Enums\ContactMessageStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use HasUuid, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => ContactMessageStatus::class,
        ];
    }

    public static function inquiryTypeOptions(): array
    {
        return [
            'buyer' => 'Buyer – Looking for sports goods',
            'manufacturer' => 'Manufacturer – Want to sell products',
            'distributor' => 'Distributor – Wholesale business',
            'other' => 'Other – General inquiry',
        ];
    }

    public function inquiryTypeLabel(): string
    {
        return self::inquiryTypeOptions()[$this->inquiry_type] ?? ucfirst((string) $this->inquiry_type);
    }
}
