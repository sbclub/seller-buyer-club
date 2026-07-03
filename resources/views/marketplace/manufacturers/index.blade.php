@extends('marketplace.layouts.app')

@section('title', 'Manufacturers')
@section('meta_description', 'Browse verified manufacturers on Seller Buyer Club.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
@endpush

@section('content')
    <section class="sbc-page-hero">
        <div class="container">
            <h1 data-aos="fade-up">Verified Manufacturers</h1>
            <p data-aos="fade-up" data-aos-delay="80">{{ $manufacturers->total() }} document-verified suppliers ready for wholesale business</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-3" data-aos="fade-right">
                <div class="sbc-filter-card">
                    <h5 class="mb-3 text-sbc-primary fw-bold">Filters</h5>
                    <form method="GET" action="{{ route('manufacturers.index') }}">
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <input type="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Company name...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Business Type</label>
                            <select name="business_type" class="form-select">
                                <option value="">All types</option>
                                @foreach($businessTypes as $type)
                                    <option value="{{ $type }}" @selected(($filters['business_type'] ?? '') === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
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
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ $filters['location'] ?? '' }}" placeholder="City or state">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sort By</label>
                            <select name="sort" class="form-select">
                                <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest</option>
                                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Name (A–Z)</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-sbc-primary">Apply Filters</button>
                            <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-outline btn-sm">Clear</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-9">
                @if($manufacturers->isEmpty())
                    <div class="text-center py-5 text-muted" data-aos="fade-up">
                        <i class="bi bi-building display-4 d-block mb-3 opacity-50"></i>
                        <p>No manufacturers match your filters.</p>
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
