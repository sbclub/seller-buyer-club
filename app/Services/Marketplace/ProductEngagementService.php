<?php

namespace App\Services\Marketplace;

use App\Enums\InquiryStatus;
use App\Enums\SampleRequestStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductInquiry;
use App\Models\SampleRequest;
use Illuminate\Support\Str;

class ProductEngagementService
{
    public function __construct(private readonly CustomerSubmissionService $submissions) {}

    /**
     * An inquiry about one product, or a general quote request that keeps the sport and the
     * search the visitor came from.
     */
    public function createInquiry(?Product $product, array $data): ProductInquiry
    {
        $category = isset($data['category_id']) ? Category::query()->find($data['category_id']) : null;
        $context = $data['search_context'] ?? null;

        $inquiry = $this->submissions->store(
            ProductInquiry::class,
            'inquiry_number',
            'INQ',
            [
                'product_id' => $product?->id,
                'manufacturer_id' => $product?->manufacturer_id,
                'category_id' => $category?->id ?? $product?->category_id,
                'search_context' => $context,
                'buyer_id' => auth()->user()?->buyer?->id,
                'company_name' => $data['company_name'] ?? null,
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'],
                'subject' => Str::limit($product
                    ? 'Inquiry: '.$product->name
                    : 'Quote request: '.($context ?: $category?->name ?: 'sports goods'), 250),
                'message' => $data['message'],
                'quantity' => $data['quantity'] ?? null,
                'status' => InquiryStatus::Open,
            ],
            $data['submission_token'] ?? null,
            ['contact_email', 'product_id', 'category_id', 'message', 'quantity'],
        );

        $this->submissions->confirm(
            $inquiry,
            $inquiry->contact_email,
            $product ? 'inquiry' : 'quote request',
            $inquiry->inquiry_number,
            [
                'Product' => $product?->name,
                'Looking for' => $product ? null : collect([$category?->name, $context])->filter()->join(', '),
                'Quantity' => $inquiry->quantity ? number_format($inquiry->quantity) : null,
            ],
            route('admin.inquiries.show', $inquiry),
        );

        return $inquiry;
    }

    public function createSampleRequest(Product $product, array $data): SampleRequest
    {
        $sample = $this->submissions->store(
            SampleRequest::class,
            'request_number',
            'SMP',
            [
                'product_id' => $product->id,
                'manufacturer_id' => $product->manufacturer_id,
                'buyer_id' => auth()->user()?->buyer?->id,
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'],
                'quantity' => $data['quantity'],
                'message' => $data['message'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'status' => SampleRequestStatus::Requested,
            ],
            $data['submission_token'] ?? null,
            ['contact_email', 'product_id', 'quantity', 'shipping_address'],
        );

        $this->submissions->confirm(
            $sample,
            $sample->contact_email,
            'sample request',
            $sample->request_number,
            ['Product' => $product->name, 'Samples' => (string) $sample->quantity],
            route('admin.sample-requests.show', $sample),
        );

        return $sample;
    }
}
