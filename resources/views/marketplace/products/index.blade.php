@extends('marketplace.layouts.app')

@section('title', 'Products')
@section('meta_description', 'Browse wholesale sports goods from verified Indian manufacturers.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/product-detail.css') }}" rel="stylesheet">
@endpush

@php
    $sorts = ['latest' => 'Latest', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'name' => 'Name (A–Z)'];
    $active = array_filter(\Illuminate\Support\Arr::except($filters, ['sort', 'page', 'specs']), filled(...));
    $specs = array_filter($filters['specs'] ?? [], filled(...));
    $allCategories = $categories->flatMap(fn ($sport) => [$sport, ...$sport->children])->keyBy('id');
    $rupees = fn ($value) => '₹'.number_format((float) $value, fmod((float) $value, 1.0) === 0.0 ? 0 : 2);

    $chips = [];
    foreach ($active as $key => $value) {
        $text = match ($key) {
            'search' => '“'.$value.'”',
            'category_id' => $allCategories->get($value)?->name ?? 'Unknown category',
            'manufacturer_id' => $manufacturers->firstWhere('id', $value)?->company_name ?? 'Unknown manufacturer',
            'min_price' => 'From '.$rupees($value),
            'max_price' => 'Up to '.$rupees($value),
        };
        // Specifications belong to a category, so they go with it.
        $drop = $key === 'category_id' ? ['category_id', 'specs', 'page'] : [$key, 'page'];
        $chips[] = ['text' => $text, 'url' => route('products.index', \Illuminate\Support\Arr::except($filters, $drop))];
    }
    foreach ($specs as $id => $value) {
        $attribute = $filterAttributes->firstWhere('id', $id);
        $chips[] = [
            'text' => $attribute ? $attribute->name.': '.($attribute->options->firstWhere('value', $value)?->label ?? $value) : $value,
            'url' => route('products.index', [...\Illuminate\Support\Arr::except($filters, ['page']), 'specs' => \Illuminate\Support\Arr::except($specs, [$id])]),
        ];
    }
    $hasPriceError = $errors->hasAny(['min_price', 'max_price']);
@endphp

@section('content')
    <section class="sbc-page-hero sbc-page-hero--compact">
        <div class="container">
            <h1>Wholesale Products</h1>
            <p class="d-none d-md-block">Approved sports goods from verified manufacturers</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-3">
                <button class="btn btn-sbc-outline w-100 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#productFilters" aria-controls="productFilters" aria-expanded="{{ $hasPriceError ? 'true' : 'false' }}">
                    <i class="bi bi-sliders me-2" aria-hidden="true"></i>Filters{{ count($chips) ? ' ('.count($chips).')' : '' }}
                </button>
                <div class="collapse d-lg-block {{ $hasPriceError ? 'show' : '' }}" id="productFilters">
                    <div class="sbc-filter-card">
                        <h2 class="h5 mb-3 text-sbc-primary fw-bold">Filters</h2>
                        <form method="GET" action="{{ route('products.index') }}" data-price-range>
                            <div class="mb-3">
                                <label class="form-label" for="filter-search">Search</label>
                                <input type="search" id="filter-search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" maxlength="255" placeholder="Search sports goods">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="filter-category">Sport or category</label>
                                <select id="filter-category" name="category_id" class="form-select">
                                    <option value="">All sports</option>
                                    @foreach($categories as $sport)
                                        <option value="{{ $sport->id }}" @selected(($filters['category_id'] ?? '') === $sport->id)>{{ $sport->name }} ({{ $sport->public_products_count }})</option>
                                        @foreach($sport->children as $child)
                                            <option value="{{ $child->id }}" @selected(($filters['category_id'] ?? '') === $child->id)>&nbsp;&nbsp;– {{ $child->name }} ({{ $child->public_products_count }})</option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            @foreach($filterAttributes as $attribute)
                                <div class="mb-3">
                                    <label class="form-label" for="spec-{{ $attribute->id }}">{{ $attribute->name }}{{ $attribute->unit ? ' ('.$attribute->unit.')' : '' }}</label>
                                    <select id="spec-{{ $attribute->id }}" name="specs[{{ $attribute->id }}]" class="form-select">
                                        <option value="">Any</option>
                                        @foreach($attribute->options as $option)
                                            <option value="{{ $option->value }}" @selected(($specs[$attribute->id] ?? '') === $option->value)>{{ $option->label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                            <div class="mb-3">
                                <label class="form-label" for="filter-manufacturer">Manufacturer</label>
                                <select id="filter-manufacturer" name="manufacturer_id" class="form-select">
                                    <option value="">All manufacturers</option>
                                    @foreach($manufacturers as $manufacturer)
                                        <option value="{{ $manufacturer->id }}" @selected(($filters['manufacturer_id'] ?? '') === $manufacturer->id)>{{ $manufacturer->company_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <fieldset class="mb-3">
                                <legend class="form-label mb-1">Price per unit (₹)</legend>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="visually-hidden" for="filter-min">Minimum price</label>
                                        <input type="number" id="filter-min" name="min_price" class="form-control {{ $hasPriceError ? 'is-invalid' : '' }}" value="{{ old('min_price', $filters['min_price'] ?? '') }}" min="0" step="0.01" placeholder="Min" aria-describedby="price-error">
                                    </div>
                                    <div class="col-6">
                                        <label class="visually-hidden" for="filter-max">Maximum price</label>
                                        <input type="number" id="filter-max" name="max_price" class="form-control {{ $hasPriceError ? 'is-invalid' : '' }}" value="{{ old('max_price', $filters['max_price'] ?? '') }}" min="0" step="0.01" placeholder="Max" aria-describedby="price-error">
                                    </div>
                                </div>
                                <div class="small text-danger mt-1" id="price-error" role="alert">{{ $errors->first('min_price') ?: $errors->first('max_price') }}</div>
                            </fieldset>
                            <div class="mb-3">
                                <label class="form-label" for="filter-sort">Sort by</label>
                                <select id="filter-sort" name="sort" class="form-select">
                                    @foreach($sorts as $value => $label)
                                        <option value="{{ $value }}" @selected(($filters['sort'] ?? 'latest') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-sbc-primary">Show products</button>
                                <a href="{{ route('products.index') }}" class="btn btn-sbc-outline btn-sm">Clear all</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <p class="mb-0 me-2 fw-semibold" role="status">{{ number_format($products->total()) }} {{ Str::plural('product', $products->total()) }}</p>
                    @foreach($chips as $chip)
                        <a href="{{ $chip['url'] }}" class="sbc-chip" aria-label="Remove filter {{ $chip['text'] }}">{{ $chip['text'] }} <i class="bi bi-x" aria-hidden="true"></i></a>
                    @endforeach
                </div>
                @if($products->isEmpty())
                    <div class="sbc-info-block">
                        <h2 class="h5 fw-bold">{{ $chips ? 'No products match these filters' : 'No products are listed yet' }}</h2>
                        <p class="text-muted">{{ $chips ? 'Remove a filter above, or let the SBC team look for it.' : 'New listings are being checked. The SBC team can already source for you.' }}</p>
                        <x-marketplace.sourcing-request :context="['search' => $filters['search'] ?? null, 'category_id' => $filters['category_id'] ?? null]" />
                    </div>
                @else
                    <div class="row g-4">
                        @foreach($products as $product)
                            <div class="col-sm-6 col-xl-4">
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
