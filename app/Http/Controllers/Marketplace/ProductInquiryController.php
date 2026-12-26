<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\ProductInquiryStoreRequest;
use App\Services\Marketplace\CustomerSubmissionService;
use App\Services\Marketplace\MarketplaceProductService;
use App\Services\Marketplace\ProductEngagementService;
use Illuminate\Http\RedirectResponse;

class ProductInquiryController extends Controller
{
    public function __construct(
        private readonly MarketplaceProductService $productService,
        private readonly ProductEngagementService $engagementService,
        private readonly CustomerSubmissionService $submissions,
    ) {}

    public function store(ProductInquiryStoreRequest $request, string $product): RedirectResponse
    {
        $product = $this->productService->findBySlug($product);

        $inquiry = $this->engagementService->createInquiry($product, $request->validated());

        return redirect()
            ->route('products.show', $product)
            ->with('submission', $this->submissions->receipt($inquiry, 'inquiry', $inquiry->inquiry_number, $inquiry->contact_email));
    }
}
