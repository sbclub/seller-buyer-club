<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\MarketplaceManufacturerIndexRequest;
use App\Services\Marketplace\MarketplaceManufacturerService;
use App\Services\Marketplace\MarketplaceProductService;
use Illuminate\View\View;

class ManufacturerController extends Controller
{
    public function __construct(
        private readonly MarketplaceManufacturerService $manufacturerService,
        private readonly MarketplaceProductService $productService,
    ) {}

    public function index(MarketplaceManufacturerIndexRequest $request): View
    {
        return view('marketplace.manufacturers.index', [
            'manufacturers' => $this->manufacturerService->paginate($request->filters()),
            'businessTypes' => $this->manufacturerService->businessTypes(),
            'categories' => $this->manufacturerService->filterCategories(),
            'filters' => $request->filters(),
        ]);
    }

    public function show(string $manufacturer): View
    {
        $manufacturer = $this->manufacturerService->findBySlug($manufacturer);

        return view('marketplace.manufacturers.show', [
            'manufacturer' => $manufacturer,
            'products' => $this->productService->paginate([
                'manufacturer_id' => $manufacturer->id,
            ]),
        ]);
    }
}
