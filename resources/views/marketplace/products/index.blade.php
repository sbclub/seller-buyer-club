@extends('marketplace.layouts.app')

@section('title', 'Products')
@section('meta_description', 'Browse wholesale products from verified manufacturers.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/product-detail.css') }}" rel="stylesheet">
@endpush

@section('content')
    <section class="sbc-page-hero">
        <div class="container">
            <h1 data-aos="fade-up">Wholesale Products</h1>
            <p data-aos="fade-up" data-aos-delay="80">{{ $products->total() }} approved products from verified manufacturers</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-3" data-aos="fade-right">
                <div class="sbc-filter-card">
                    <h5 class="mb-3 text-sbc-primary fw-bold">Filters</h5>
                    <form method="GET" action="{{ route('products.index') }}">
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <input type="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, SKU, brand...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">All categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Manufacturer</label>
                            <select name="manufacturer_id" class="form-select">
                                <option value="">All manufacturers</option>
                                @foreach($manufacturers as $manufacturer)
                                    <option value="{{ $manufacturer->id }}" @selected(($filters['manufacturer_id'] ?? '') === $manufacturer->id)>{{ $manufacturer->company_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Min Price</label>
                                <input type="number" name="min_price" class="form-control" value="{{ $filters['min_price'] ?? '' }}" min="0" step="0.01">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Max Price</label>
                                <input type="number" name="max_price" class="form-control" value="{{ $filters['max_price'] ?? '' }}" min="0" step="0.01">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sort By</label>
                            <select name="sort" class="form-select">
                                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: Low to High</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: High to Low</option>
                                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Name (A–Z)</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-sbc-primary">Apply Filters</button>
                            <a href="{{ route('products.index') }}" class="btn btn-sbc-outline btn-sm">Clear</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-9">
                @if($products->isEmpty())
                    <div class="text-center py-5 text-muted" data-aos="fade-up">
                        <i class="bi bi-box-seam display-4 d-block mb-3 opacity-50"></i>
                        <p>No products match your filters.</p>
                    </div>
                @else
                    <div class="row g-4">
                        @foreach($products as $product)
                            <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                                @include('marketplace.components.product-card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                    <x-pagination.footer :paginator="$products" class="mt-4" />
                @endif
            </div>
        </div>
    </div>
@endsection
