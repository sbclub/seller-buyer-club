<?php

namespace App\Services\Marketplace;

use App\Enums\InquiryStatus;
use App\Enums\SampleRequestStatus;
use App\Models\Product;
use App\Models\ProductInquiry;
use App\Models\SampleRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductEngagementService
{
    /**
     * @param  array{contact_name: string, contact_email: string, contact_phone: string, message: string, quantity?: int|null}  $data
     */
    public function createInquiry(Product $product, array $data): ProductInquiry
    {
        return DB::transaction(function () use ($product, $data) {
            return ProductInquiry::create([
                'product_id' => $product->id,
                'manufacturer_id' => $product->manufacturer_id,
                'buyer_id' => auth()->user()?->buyer?->id,
                'inquiry_number' => $this->generateNumber('INQ'),
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'],
                'subject' => 'Inquiry: '.$product->name,
                'message' => $data['message'],
                'quantity' => $data['quantity'] ?? null,
                'status' => InquiryStatus::Open,
            ]);
        });
    }

    /**
     * @param  array{contact_name: string, contact_email: string, contact_phone: string, quantity: int, message?: string|null, shipping_address?: string|null}  $data
     */
    public function createSampleRequest(Product $product, array $data): SampleRequest
    {
        return DB::transaction(function () use ($product, $data) {
            return SampleRequest::create([
                'product_id' => $product->id,
                'manufacturer_id' => $product->manufacturer_id,
                'buyer_id' => auth()->user()?->buyer?->id,
                'request_number' => $this->generateNumber('SMP'),
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'],
                'quantity' => $data['quantity'],
                'message' => $data['message'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'status' => SampleRequestStatus::Requested,
            ]);
        });
    }

    private function generateNumber(string $prefix): string
    {
        do {
            $number = $prefix.'-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (
            ($prefix === 'INQ' && ProductInquiry::where('inquiry_number', $number)->exists())
            || ($prefix === 'SMP' && SampleRequest::where('request_number', $number)->exists())
        );

        return $number;
    }
}
