@extends('marketplace.layouts.app')

@section('title', 'Manufacturers')
@section('meta_description', 'Browse verified manufacturers on Seller Buyer Club.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
@endpush

@section('content')
    <section class="sbc-page-hero sbc-page-hero--compact">
        <div class="container">
            <h1 data-aos="fade-up">Verified Manufacturers</h1>
            <p data-aos="fade-up" data-aos-delay="80">{{ number_format($manufacturers->total()) }} document-verified {{ Str::plural('supplier', $manufacturers->total()) }}</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-3" data-aos="fade-right">
                <button class="btn btn-sbc-outline w-100 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#supplierFilters" aria-controls="supplierFilters" aria-expanded="false">
                    <i class="bi bi-sliders me-2" aria-hidden="true"></i>Filters
                </button>
                <div class="collapse d-lg-block" id="supplierFilters"><div class="sbc-filter-card">
                    <h2 class="h5 mb-3 text-sbc-primary fw-bold">Filters</h2>
                    <form method="GET" action="{{ route('manufacturers.index') }}">
                        <div class="mb-3">
                            <label class="form-label" for="supplier-search">Search</label>
                            <input type="search" id="supplier-search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Company name...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="supplier-business_type">Business Type</label>
                            <select id="supplier-business_type" name="business_type" class="form-select">
                                <option value="">All types</option>
                                @foreach($businessTypes as $type)
                                    <option value="{{ $type }}" @selected(($filters['business_type'] ?? '') === $type)>{{ \App\Enums\BusinessType::display($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="supplier-category_id">Category</label>
                            <select id="supplier-category_id" name="category_id" class="form-select">
                                <option value="">All categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="supplier-location">Location</label>
                            <input type="text" id="supplier-location" name="location" class="form-control" value="{{ $filters['location'] ?? '' }}" placeholder="City or state">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="supplier-sort">Sort By</label>
                            <select id="supplier-sort" name="sort" class="form-select">
                                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest</option>
                                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Name (A–Z)</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-sbc-primary">Apply Filters</button>
                            <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-outline btn-sm">Clear</a>
                        </div>
                    </form>
                </div></div>
            </div>
            <div class="col-lg-9">
                @if($manufacturers->isEmpty())
                    <div class="sbc-info-block">
                        <h2 class="h5 fw-bold">No manufacturers match</h2>
                        <p class="text-muted">Clear the filters, or let the SBC team look for a supplier.</p>
                        <x-marketplace.sourcing-request :context="['search' => $filters['search'] ?? null, 'category_id' => $filters['category_id'] ?? null]" />
                    </div>
                @else
                    <div class="row g-4">
                        @foreach($manufacturers as $manufacturer)
                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                                @include('marketplace.components.manufacturer-card', ['manufacturer' => $manufacturer])
                            </div>
                        @endforeach
                    </div>
                    <x-pagination.footer :paginator="$manufacturers" class="mt-4" />
                @endif
            </div>
        </div>
    </div>
@endsection
