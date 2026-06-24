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
        return view('marketplace.products.index', [
            'products' => $this->productService->paginate($request->filters()),
            'categories' => $this->productService->filterCategories(),
            'manufacturers' => $this->productService->filterManufacturers(),
            'filters' => $request->filters(),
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
