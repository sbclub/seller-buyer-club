<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Services\Marketplace\MarketplaceHomeService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly MarketplaceHomeService $homeService,
    ) {}

    public function index(): View
    {
        return view('marketplace.home', [
            'featuredManufacturers' => $this->homeService->featuredManufacturers(),
            'latestProducts' => $this->homeService->latestProducts(),
            'popularCategories' => $this->homeService->popularCategories(),
            'platformStats' => $this->homeService->platformStats(),
        ]);
    }
}
