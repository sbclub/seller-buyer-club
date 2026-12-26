<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\MarketplaceProductIndexRequest;
use App\Services\Marketplace\MarketplaceProductService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly MarketplaceProductService $productService,
    ) {}

    public function index(MarketplaceProductIndexRequest $request): View
    {
        $filters = $request->filters();

        return view('marketplace.products.index', [
            'products' => $this->productService->paginate($filters),
            'categories' => $this->productService->filterCategories(),
            'filterAttributes' => $this->productService->filterAttributes($filters['category_id'] ?? null),
            'manufacturers' => $this->productService->filterManufacturers(),
            'filters' => $filters,
        ]);
    }

    public function show(string $product): View
    {
        $product = $this->productService->findBySlug($product);

        return view('marketplace.products.show', [
            'product' => $product,
            'relatedProducts' => $product->relatedProducts(),
        ]);
    }
}
