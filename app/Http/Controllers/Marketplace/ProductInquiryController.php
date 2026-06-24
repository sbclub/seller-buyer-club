<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\ProductInquiryStoreRequest;
use App\Services\Marketplace\MarketplaceProductService;
use App\Services\Marketplace\ProductEngagementService;
use Illuminate\Http\RedirectResponse;

class ProductInquiryController extends Controller
{
    public function __construct(
        private readonly MarketplaceProductService $productService,
        private readonly ProductEngagementService $engagementService,
    ) {}

    public function store(ProductInquiryStoreRequest $request, string $product): RedirectResponse
    {
        $product = $this->productService->findBySlug($product);

        $this->engagementService->createInquiry($product, $request->validated());

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Your inquiry has been sent. Our team will connect you with the manufacturer shortly.');
    }
}
