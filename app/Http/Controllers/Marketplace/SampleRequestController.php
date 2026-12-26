<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\SampleRequestStoreRequest;
use App\Services\Marketplace\CustomerSubmissionService;
use App\Services\Marketplace\MarketplaceProductService;
use App\Services\Marketplace\ProductEngagementService;
use Illuminate\Http\RedirectResponse;

class SampleRequestController extends Controller
{
    public function __construct(
        private readonly MarketplaceProductService $productService,
        private readonly ProductEngagementService $engagementService,
        private readonly CustomerSubmissionService $submissions,
    ) {}

    public function store(SampleRequestStoreRequest $request, string $product): RedirectResponse
    {
        $product = $this->productService->findBySlug($product);

        $sample = $this->engagementService->createSampleRequest($product, $request->validated());

        return redirect()
            ->route('products.show', $product)
            ->with('submission', $this->submissions->receipt($sample, 'sample request', $sample->request_number, $sample->contact_email));
    }
}
