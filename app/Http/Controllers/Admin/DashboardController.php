<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'totalManufacturers' => Manufacturer::count(),
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
        ]);
    }
}
