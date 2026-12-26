<?php

use App\Http\Controllers\Marketplace\BlogController;
use App\Http\Controllers\Marketplace\ContactMessageController;
use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Marketplace\ManufacturerController;
use App\Http\Controllers\Marketplace\PageController;
use App\Http\Controllers\Marketplace\ProductController;
use App\Http\Controllers\Marketplace\ProductInquiryController;
use App\Http\Controllers\Marketplace\QuoteRequestController;
use App\Http\Controllers\Marketplace\ReturnRequestController;
use App\Http\Controllers\Marketplace\SampleRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/manufacturers', [ManufacturerController::class, 'index'])->name('manufacturers.index');
Route::get('/manufacturers/{manufacturer:company_slug}', [ManufacturerController::class, 'show'])->name('manufacturers.show');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('throttle:submissions')->group(function () {
    Route::post('/products/{product:slug}/inquiries', [ProductInquiryController::class, 'store'])->name('products.inquiries.store');
    Route::post('/products/{product:slug}/sample-requests', [SampleRequestController::class, 'store'])->name('products.sample-requests.store');
    Route::post('/request-quote', [QuoteRequestController::class, 'store'])->name('quote.store');
    Route::post('/return-exchange', [ReturnRequestController::class, 'store'])->name('pages.return-exchange.store');
    Route::post('/contact', [ContactMessageController::class, 'store'])->name('pages.contact.store');
});
Route::get('/request-quote', [QuoteRequestController::class, 'create'])->name('quote.create');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/shipping-policy', [PageController::class, 'shippingPolicy'])->name('pages.shipping-policy');
Route::get('/return-exchange', [PageController::class, 'returnExchange'])->name('pages.return-exchange');
Route::get('/faq', [PageController::class, 'faq'])->name('pages.faq');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/careers', [PageController::class, 'careers'])->name('pages.careers');
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/buyer-terms', [PageController::class, 'buyerTerms'])->name('pages.buyer-terms');
Route::get('/checkout-terms', [PageController::class, 'checkoutTerms'])->name('pages.checkout-terms');
Route::get('/seller-panel-terms', [PageController::class, 'sellerPanelTerms'])->name('pages.seller-panel-terms');
