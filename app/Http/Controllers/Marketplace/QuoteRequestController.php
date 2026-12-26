<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\QuoteRequestStoreRequest;
use App\Models\Product;
use App\Services\Marketplace\CustomerSubmissionService;
use App\Services\Marketplace\MarketplaceProductService;
use App\Services\Marketplace\ProductEngagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "Request a Quote" for guests and members. It keeps the product, sport or search the
 * visitor came from, so nobody has to describe it twice.
 */
class QuoteRequestController extends Controller
{
    public function __construct(
        private readonly MarketplaceProductService $products,
        private readonly ProductEngagementService $engagement,
        private readonly CustomerSubmissionService $submissions,
    ) {}

    public function create(Request $request): View
    {
        $context = $request->validate([
            'product' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'uuid'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return view('marketplace.quote', [
            'product' => $this->product($context['product'] ?? null),
            'categories' => $this->products->filterCategories(),
            'categoryId' => $context['category_id'] ?? null,
            'search' => $context['search'] ?? null,
        ]);
    }

    public function store(QuoteRequestStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $product = $this->product($data['product'] ?? null);
        $inquiry = $this->engagement->createInquiry($product, $data);

        return redirect()
            ->route('quote.create')
            ->with('submission', $this->submissions->receipt($inquiry, 'quote request', $inquiry->inquiry_number, $inquiry->contact_email));
    }

    /** A product taken off the marketplace meanwhile must not cost the visitor their request. */
    private function product(?string $slug): ?Product
    {
        return filled($slug) ? rescue(fn () => $this->products->findBySlug($slug), report: false) : null;
    }
}
