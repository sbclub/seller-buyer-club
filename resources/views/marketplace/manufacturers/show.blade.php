@extends('marketplace.layouts.app')

@section('title', $manufacturer->company_name)
@section('meta_description', Str::limit($manufacturer->business_description, 160))

@push('styles')
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/product-detail.css') }}" rel="stylesheet">
    <style>
        .mfg-profile-banner {
            position: relative;
            height: clamp(220px, 35vw, 380px);
            overflow: hidden;
            margin-bottom: 0;
        }
        .mfg-profile-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .mfg-profile-banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8,26,46,0.35) 0%, rgba(8,26,46,0.75) 100%);
        }
        .mfg-profile-banner-content {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            color: #fff;
            padding: 2rem 0;
        }
        .mfg-factory-gallery img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
        }
    </style>
@endpush

@section('content')
@php
    $initials = collect(explode(' ', $manufacturer->company_name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $address = $manufacturer->registeredAddress ?? $manufacturer->addresses->first();
    $factoryAddress = $manufacturer->factoryAddress;
    $logoUrl = $manufacturer->logoUrl();
    $coverUrl = $manufacturer->bannerUrl() ?: $manufacturer->defaultBannerUrl();
    $factoryImages = $manufacturer->factoryImageUrls();
@endphp

<section class="mfg-profile-banner">
    <img src="{{ $coverUrl }}" alt="{{ $manufacturer->company_name }} facility">
    <div class="mfg-profile-banner-overlay"></div>
    <div class="mfg-profile-banner-content">
        <div class="container">
            <nav class="sbc-breadcrumb py-2 mb-3">
                <a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a>
                <span class="text-white-50"> / </span>
                <a href="{{ route('manufacturers.index') }}" class="text-white-50 text-decoration-none">Manufacturers</a>
                <span class="text-white-50"> / </span>
                <span class="text-white">{{ $manufacturer->company_name }}</span>
            </nav>
            <div class="d-flex flex-wrap gap-4 align-items-end" data-aos="fade-up">
                <div style="width:100px;height:100px;border-radius:16px;border:3px solid rgba(255,255,255,0.4);overflow:hidden;background:#fff;flex-shrink:0;box-shadow:0 8px 24px rgba(0,0,0,0.2);">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $manufacturer->company_name }} logo" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 fw-bold fs-3 text-sbc-primary">{{ $initials }}</div>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <span class="sbc-badge sbc-badge-verified mb-2"><i class="bi bi-patch-check"></i> Verified Manufacturer</span>
                    <h1 class="fw-bold mb-2" style="font-size:clamp(1.5rem,3vw,2.25rem)">{{ $manufacturer->company_name }}</h1>
                    @if($manufacturer->business_type)
                        <span class="badge bg-light text-dark">{{ $manufacturer->business_type }}</span>
                    @endif
                </div>
                <div class="text-end">
                    <div class="fs-2 fw-bold">{{ $manufacturer->products_count }}</div>
                    <div class="text-white-50 small">Approved Products</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container pb-5 pt-4">
    @if(count($factoryImages) > 1)
        <div class="mb-4" data-aos="fade-up">
            <h3 class="section-title fs-5 mb-3"><i class="bi bi-images me-2"></i>Factory & Facility</h3>
            <div class="row g-3 mfg-factory-gallery">
                @foreach($factoryImages as $imageUrl)
                    <div class="col-md-4">
                        <img src="{{ $imageUrl }}" alt="{{ $manufacturer->company_name }} facility" loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="sbc-info-block mb-4" data-aos="fade-up">
        @if($address)
            <div class="sbc-card-meta mb-3">
                <i class="bi bi-geo-alt me-1"></i>
                {{ collect([$address->address_line_1, $address->city, $address->state, $address->postal_code])->filter()->join(', ') }}
            </div>
        @endif
        <p class="mb-0">{{ $manufacturer->business_description ?: 'Verified manufacturer on Seller Buyer Club.' }}</p>
        @if($manufacturer->socialLinks->isNotEmpty())
            <div class="mt-3 pt-3 border-top">
                @foreach($manufacturer->socialLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" rel="noopener" class="btn btn-sm btn-sbc-outline me-2">
                        <i class="bi bi-link-45deg"></i> {{ ucfirst($link->platform) }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if($factoryAddress)
        <div class="sbc-info-block mb-4" data-aos="fade-up">
            <h3 class="section-title fs-5"><i class="bi bi-factory me-2"></i>Factory Location</h3>
            <p class="mb-0 text-muted">{{ collect([$factoryAddress->address_line_1, $factoryAddress->city, $factoryAddress->state, $factoryAddress->postal_code])->filter()->join(', ') }}</p>
        </div>
    @endif

    <h2 class="section-title mb-4" data-aos="fade-up">Products from {{ $manufacturer->company_name }}</h2>

    @if($products->isEmpty())
        <p class="text-muted">No approved products listed yet.</p>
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
@endsection
