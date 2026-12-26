<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BuyerController;
use App\Http\Controllers\Admin\CaseWorkflowController;
use App\Http\Controllers\Admin\CategoryAttributeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesignReferenceController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\ManufacturerController;
use App\Http\Controllers\Admin\ManufacturerImportController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReturnRequestController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SampleRequestController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\UserController;
use App\Support\HomePageSections;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
    // Search and profile are open to every staff member; search results follow their permissions.
    Route::get('/search', SearchController::class)->name('search');
    Route::get('/profile', [AccountController::class, 'adminProfile'])->name('profile');
    Route::get('/design-references/{page?}', DesignReferenceController::class)
        ->whereIn('page', array_keys(DesignReferenceController::PAGES))
        ->middleware('permission:dashboard.view')
        ->name('design-references');
    $resources = [
        'roles' => [RoleController::class, 'role'],
        'users' => [UserController::class, 'user'],
        'categories' => [CategoryController::class, 'category'],
        'category-attributes' => [CategoryAttributeController::class, 'attribute'],
        'manufacturers' => [ManufacturerController::class, 'manufacturer'],
        'buyers' => [BuyerController::class, 'buyer'],
        'products' => [ProductController::class, 'product'],
        'blog-posts' => [BlogPostController::class, 'blog_post'],
        'blog-categories' => [BlogCategoryController::class, 'blog_category'],
    ];

    foreach ($resources as $uri => [$controller, $permission]) {
        $parameters = match ($uri) {
            'category-attributes' => ['category-attributes' => 'categoryAttribute'],
            'blog-posts' => ['blog-posts' => 'blogPost'],
            'blog-categories' => ['blog-categories' => 'blogCategory'],
            default => [],
        };
        Route::resource($uri, $controller)->parameters($parameters)->only(['create', 'store'])->middleware("permission:{$permission}.create");
        Route::resource($uri, $controller)->parameters($parameters)->only(['edit', 'update'])->middleware("permission:{$permission}.update");
        Route::resource($uri, $controller)->parameters($parameters)->only(['index', 'show'])->middleware("permission:{$permission}.view");
        Route::resource($uri, $controller)->parameters($parameters)->only('destroy')->middleware("permission:{$permission}.delete");
    }

    Route::controller(HomePageController::class)
        ->prefix('home-page')
        ->name('home-page.')
        ->middleware('permission:home_page.update')
        ->whereIn('section', array_keys(HomePageSections::all()))
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{section}', 'edit')->name('edit');
            Route::put('/{section}', 'update')->name('update');
            Route::delete('/{section}', 'reset')->name('reset');
        });

    Route::patch('manufacturers/{manufacturer}/status', [ManufacturerController::class, 'updateStatus'])
        ->middleware('permission:manufacturer.update')
        ->name('manufacturers.update-status');

    Route::post('manufacturers/{manufacturer}/invite', [ManufacturerController::class, 'invite'])
        ->middleware('permission:manufacturer.update')
        ->name('manufacturers.invite');
    Route::get('manufacturers/{manufacturer}/documents/{document}', [ManufacturerController::class, 'document'])
        ->middleware('permission:manufacturer.view')
        ->name('manufacturers.documents.show');

    Route::controller(ManufacturerImportController::class)
        ->prefix('manufacturer-imports')
        ->name('manufacturer-imports.')
        ->middleware('permission:manufacturer.create')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/{batch}', 'show')->name('show');
            Route::put('/{batch}', 'update')->name('update');
            Route::post('/{batch}/import', 'import')->name('import');
            // Rolling back deletes drafts, so it needs the delete permission as well.
            Route::post('/{batch}/roll-back', 'rollBack')->middleware('permission:manufacturer.delete')->name('rollback');
        });

    Route::post('buyers/{buyer}/invite', [BuyerController::class, 'invite'])
        ->middleware('permission:buyer.update')
        ->name('buyers.invite');
    Route::patch('buyers/{buyer}/status', [BuyerController::class, 'updateStatus'])
        ->middleware('permission:buyer.update')
        ->name('buyers.update-status');

    Route::patch('products/{product}/status', [ProductController::class, 'updateStatus'])
        ->middleware('permission:product.update')
        ->name('products.update-status');

    Route::post('products/{product}', [ProductController::class, 'update'])
        ->middleware('permission:product.update')
        ->name('products.post-update');

    Route::get('categories/{category}/product-attributes', [ProductController::class, 'categoryAttributes'])
        ->middleware('permission:product.view')
        ->name('categories.product-attributes');

    Route::get('categories/{category}/subcategories', [ProductController::class, 'subcategories'])
        ->middleware('permission:product.view')
        ->name('categories.subcategories');

    Route::get('inquiries', [InquiryController::class, 'index'])
        ->middleware('permission:inquiry.view')
        ->name('inquiries.index');
    Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])
        ->middleware('permission:inquiry.view')
        ->name('inquiries.show');
    Route::patch('inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])
        ->middleware('permission:inquiry.update')
        ->name('inquiries.update-status');

    Route::get('contact-messages', [ContactMessageController::class, 'index'])
        ->middleware('permission:contact_message.view')
        ->name('contact-messages.index');
    Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])
        ->middleware('permission:contact_message.view')
        ->name('contact-messages.show');
    Route::patch('contact-messages/{contactMessage}/status', [ContactMessageController::class, 'updateStatus'])
        ->middleware('permission:contact_message.update')
        ->name('contact-messages.update-status');

    Route::get('return-requests', [ReturnRequestController::class, 'index'])
        ->middleware('permission:return_request.view')
        ->name('return-requests.index');
    Route::get('return-requests/{returnRequest}', [ReturnRequestController::class, 'show'])
        ->middleware('permission:return_request.view')
        ->name('return-requests.show');
    Route::patch('return-requests/{returnRequest}/status', [ReturnRequestController::class, 'updateStatus'])
        ->middleware('permission:return_request.update')
        ->name('return-requests.update-status');

    Route::get('return-requests/{returnRequest}/evidence/{attachment}', [ReturnRequestController::class, 'evidence'])
        ->middleware('permission:return_request.view')
        ->name('return-requests.evidence');

    // The controller checks the update permission of the queue in question.
    Route::patch('cases/{type}/{case}', [CaseWorkflowController::class, 'update'])
        ->whereIn('type', array_keys(CaseWorkflowController::TYPES))
        ->name('cases.update');
    Route::delete('cases/{type}/{case}', [CaseWorkflowController::class, 'destroy'])
        ->whereIn('type', array_keys(CaseWorkflowController::TYPES))
        ->name('cases.archive');

    Route::get('sample-requests', [SampleRequestController::class, 'index'])
        ->middleware('permission:sample_request.view')
        ->name('sample-requests.index');
    Route::get('sample-requests/{sampleRequest}', [SampleRequestController::class, 'show'])
        ->middleware('permission:sample_request.view')
        ->name('sample-requests.show');
    Route::patch('sample-requests/{sampleRequest}/status', [SampleRequestController::class, 'updateStatus'])
        ->middleware('permission:sample_request.update')
        ->name('sample-requests.update-status');
});
