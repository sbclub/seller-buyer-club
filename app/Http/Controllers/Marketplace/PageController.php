<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PageController extends Controller
{
    public function shippingPolicy(): View
    {
        return view('marketplace.pages.shipping-policy');
    }

    public function returnExchange(): View
    {
        return view('marketplace.pages.return-exchange');
    }

    public function faq(): View
    {
        return view('marketplace.pages.faq');
    }

    public function contact(): View
    {
        return view('marketplace.pages.contact');
    }

    public function about(): View
    {
        return view('marketplace.pages.about');
    }

    public function careers(): View
    {
        return view('marketplace.pages.careers');
    }

    public function privacy(): View
    {
        return view('marketplace.pages.privacy');
    }

    public function terms(): View
    {
        return view('marketplace.pages.terms');
    }
}
