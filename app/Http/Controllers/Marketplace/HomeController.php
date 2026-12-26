<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Services\Marketplace\BlogService;
use App\Services\Marketplace\MarketplaceHomeService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly MarketplaceHomeService $homeService,
        private readonly BlogService $blogService,
    ) {}

    public function index(): View
    {
        $latestProducts = $this->homeService->latestProducts();

        return view('marketplace.home', [
            'featuredManufacturers' => $this->homeService->featuredManufacturers(),
            'latestProducts' => $latestProducts,
            'priceExample' => $this->homeService->volumePriceExample($latestProducts),
            'popularCategories' => $this->homeService->popularCategories(),
            'platformStats' => $this->homeService->platformStats(),
            'latestPosts' => $this->blogService->latest(3),
        ]);
    }
}
