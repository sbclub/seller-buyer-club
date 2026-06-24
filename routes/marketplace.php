<?php

use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Marketplace\ManufacturerController;
use App\Http\Controllers\Marketplace\ProductController;
use App\Http\Controllers\Marketplace\ProductInquiryController;
use App\Http\Controllers\Marketplace\SampleRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/manufacturers', [ManufacturerController::class, 'index'])->name('manufacturers.index');
Route::get('/manufacturers/{manufacturer:company_slug}', [ManufacturerController::class, 'show'])->name('manufacturers.show');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product:slug}/inquiries', [ProductInquiryController::class, 'store'])->name('products.inquiries.store');
Route::post('/products/{product:slug}/sample-requests', [SampleRequestController::class, 'store'])->name('products.sample-requests.store');
