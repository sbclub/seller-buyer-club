@extends('marketplace.layouts.app')

@section('title', 'Home')
@section('meta_description', 'Source sports goods in bulk from verified Indian manufacturers through the SBC team.')

@push('styles')
    @if(($latestPosts ?? collect())->isNotEmpty())
        <link href="{{ asset('assets/marketplace/css/blog.css') }}" rel="stylesheet">
    @endif
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
@endpush

@section('content')
    {{-- Hero — SBC mockup design --}}
    <section class="sbc-home-hero">
        <div class="sbc-home-hero-visual" aria-hidden="true"></div>
        <div class="sbc-home-hero-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-7 col-xl-6 sbc-home-hero-content" data-aos="fade-up">
                    <h1>Source sports goods in bulk from Indian manufacturers.</h1>
                    <p class="sbc-home-hero-lead">Compare prices and minimum quantities, then send one request. The SBC team deals with the manufacturer, checks the goods and arranges dispatch.</p>

                    <form action="{{ route('products.index') }}" method="GET" class="sbc-home-search">
                        <div class="sbc-home-search-category">
                            <select name="category_id" class="form-select" aria-label="Sport">
                                <option value="">All Sports</option>
                                @foreach($popularCategories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="search" name="search" class="form-control" aria-label="Search sports goods" placeholder="Search sports goods" value="{{ request('search') }}">
                        <button type="submit" class="sbc-home-search-btn" aria-label="Search">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>

                    <div class="sbc-home-trust-row">
                        <div class="sbc-home-trust-item">
                            <i class="bi bi-shield-check"></i>
                            <span>Verified Manufacturers</span>
                        </div>
                        <div class="sbc-home-trust-item">
                            <i class="bi bi-tags"></i>
                            <span>Volume Pricing</span>
                        </div>
                        <div class="sbc-home-trust-item">
                            <i class="bi bi-award"></i>
                            <span>Quality Check Before Dispatch</span>
                        </div>
                        <div class="sbc-home-trust-item">
                            <i class="bi bi-headset"></i>
                            <span>One SBC Contact</span>
                        </div>
                    </div>

                    <div class="sbc-home-hero-actions">
                        <a href="{{ route('products.index') }}" class="btn btn-sbc-primary btn-lg sbc-btn-arrow">
                            Explore Products <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('quote.create') }}" class="btn btn-sbc-hero-outline btn-lg sbc-btn-arrow">
                            Request a Quote <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Live counts of what guests can open. A figure is left out while it is zero. --}}
    @php
        $stats = array_filter([
            ['value' => $platformStats['manufacturers'], 'label' => 'verified '.Str::plural('manufacturer', $platformStats['manufacturers']), 'icon' => 'patch-check-fill', 'url' => route('manufacturers.index')],
            ['value' => $platformStats['products'], 'label' => 'approved '.Str::plural('product', $platformStats['products']), 'icon' => 'box-seam', 'url' => route('products.index')],
            ['value' => $platformStats['categories'], 'label' => Str::plural('sport', $platformStats['categories']).' with products', 'icon' => 'grid', 'url' => route('products.index')],
        ], fn ($stat) => $stat['value'] > 0);
        $listedSports = $popularCategories->where('public_products_count', '>', 0);
    @endphp
    @if($stats)
        <section class="sbc-live-stats" aria-label="What is listed today">
            <div class="container">
                <div class="sbc-live-stats__band">
                    @foreach($stats as $stat)
                        <a href="{{ $stat['url'] }}" class="sbc-live-stats__item">
                            <i class="bi bi-{{ $stat['icon'] }}" aria-hidden="true"></i>
                            <span><strong>{{ number_format($stat['value']) }}</strong> {{ $stat['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($listedSports->isNotEmpty())
        <div class="container pt-4">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @foreach($listedSports as $category)
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="sbc-category-pill">
                        {{ $category->name }}
                        <span class="count">{{ $category->public_products_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- How it works --}}
    <section class="sbc-section">
        <div class="container">
            <div class="section-header centered" data-aos="fade-up">
                <span class="section-eyebrow">Simple Process</span>
                <h2 class="section-title">How Seller Buyer Club Works</h2>
                <p class="section-subtitle">From first search to delivery, with SBC in between.</p>
            </div>
            <div class="row g-4 sbc-stagger">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="sbc-step-card">
                        <div class="sbc-step-num">1</div>
                        <img src="{{ marketplace_image('sports/discover.svg') }}" alt="Discover and compare B2B products" loading="lazy">
                        <h3>Discover &amp; Compare</h3>
                        <p>Filter approved products by sport, manufacturer and price. Volume prices and minimum quantities are shown where the manufacturer has confirmed them.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="sbc-step-card">
                        <div class="sbc-step-num">2</div>
                        <img src="{{ marketplace_image('sports/verify.svg') }}" alt="Verify manufacturer credentials" loading="lazy">
                        <h3>Verify &amp; Trust</h3>
                        <p>SBC checks the GST, PAN and business documents of every manufacturer before its products are published.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="sbc-step-card">
                        <div class="sbc-step-num">3</div>
                        <img src="{{ marketplace_image('sports/connect.svg') }}" alt="A buyer request passing through SBC to a factory" loading="lazy">
                        <h3>Send One Request</h3>
                        <p>The SBC team contacts the manufacturer for you, agrees price and specifications, and stays your contact until delivery.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Manufacturers --}}
    <section class="sbc-section sbc-section-alt">
        <div class="container">
            <div class="section-header d-flex flex-wrap justify-content-between align-items-end gap-3" data-aos="fade-up">
                <div>
                    <span class="section-eyebrow">Trusted Suppliers</span>
                    <h2 class="section-title mb-2">Featured Manufacturers</h2>
                    <p class="section-subtitle mb-0">Document-verified suppliers with approved products</p>
                </div>
                <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-outline">View All Manufacturers</a>
            </div>
            @if($featuredManufacturers->isEmpty())
                <x-marketplace.sourcing-request title="New manufacturers are being verified" text="You do not have to wait. Tell SBC what you need and the team will source it." />
            @else
                <div class="sbc-mfg-featured-grid">
                    @foreach($featuredManufacturers as $manufacturer)
                        <div class="sbc-mfg-featured-grid__item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            @include('marketplace.components.manufacturer-featured-row', ['manufacturer' => $manufacturer])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Explore Products --}}
    <section class="sbc-section">
        <div class="container">
            <div class="section-header d-flex flex-wrap justify-content-between align-items-end gap-3" data-aos="fade-up">
                <div>
                    <span class="section-eyebrow">Browse Catalog</span>
                    <h2 class="section-title mb-2">Explore Products</h2>
                    <p class="section-subtitle mb-0">Prices per unit, from the largest order to the smallest</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-sbc-outline">Explore All Products</a>
            </div>
            @if($latestProducts->isEmpty())
                <x-marketplace.sourcing-request title="Looking for something specific?" text="New listings are being checked. Tell SBC what you need and the team will source it." />
            @else
                <div class="row g-4">
                    @foreach($latestProducts as $product)
                        <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                            @include('marketplace.components.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="sbc-section sbc-section-alt">
        <div class="container">
            <div class="section-header centered" data-aos="fade-up">
                <span class="section-eyebrow">Our Advantages</span>
                <h2 class="section-title">Why Choose Seller Buyer Club?</h2>
                <p class="section-subtitle">What you get when you buy sports goods through SBC.</p>
            </div>
            <div class="sbc-why-grid">
                @foreach([
                    ['icon' => 'patch-check', 'title' => 'Verified Manufacturers', 'desc' => 'GST, PAN and business details are checked before a supplier is approved.', 'img' => 'sports/verify.svg'],
                    ['icon' => 'tags', 'title' => 'Volume Pricing', 'desc' => 'See the unit price for each order size next to the minimum quantity.', 'img' => 'sports/pricing.svg'],
                    ['icon' => 'shield-check', 'title' => 'Protected Details', 'desc' => 'Your phone, email and address are seen by SBC staff only, not by the manufacturer.', 'img' => 'sports/security.svg'],
                    ['icon' => 'box-seam', 'title' => 'Sport by Sport', 'desc' => 'Size, material, grade and stock are listed in the same way for every product of a sport.', 'img' => 'sports/catalog.svg'],
                    ['icon' => 'geo-alt', 'title' => 'Across India', 'desc' => 'Filter manufacturers by city or state to source close to where you need the goods.', 'img' => 'sports/network.svg'],
                    ['icon' => 'headset', 'title' => 'One Contact', 'desc' => 'Every request has a reference number and a named SBC team that answers it.', 'img' => 'sports/support.svg'],
                ] as $i => $feature)
                    <div class="sbc-why-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                        <div class="sbc-why-card-img">
                            <img src="{{ marketplace_image($feature['img']) }}" alt="" loading="lazy">
                        </div>
                        <div class="sbc-why-card-body">
                            <h3><i class="bi bi-{{ $feature['icon'] }}"></i> {{ $feature['title'] }}</h3>
                            <p>{{ $feature['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Showcase split --}}
    <section class="sbc-section">
        <div class="container" data-aos="fade-up">
            <div class="sbc-showcase row g-0">
                <div class="col-lg-6 sbc-showcase-img">
                    <img src="{{ marketplace_image('sports/workshop.svg') }}" alt="Illustration of a sports goods workshop" loading="lazy">
                </div>
                <div class="col-lg-6 sbc-showcase-body d-flex flex-column justify-content-center">
                    <span class="section-eyebrow text-warning">For Buyers &amp; Manufacturers</span>
                    <h2 class="section-title text-white mb-3">Built for Serious B2B Trade</h2>
                    <p class="text-white-50 mb-0">Buyers send one request. Manufacturers receive checked bulk orders. SBC manages everything in between.</p>
                    <ul class="sbc-showcase-list">
                        <li><i class="bi bi-check-circle-fill"></i> Document verification workflow for every manufacturer</li>
                        <li><i class="bi bi-check-circle-fill"></i> Category-specific product attributes and pricing tiers</li>
                        <li><i class="bi bi-check-circle-fill"></i> Every product listing approved by SBC staff</li>
                        <li><i class="bi bi-check-circle-fill"></i> Contact and payment handled by SBC, not between strangers</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="{{ route('register.manufacturer') }}" class="btn btn-sbc-accent">Join as Manufacturer</a>
                        <a href="{{ route('quote.create') }}" class="btn btn-outline-light">Request a Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Latest from the blog (only once articles are published) --}}
    @if(($latestPosts ?? collect())->isNotEmpty())
        <section class="sbc-section sbc-section-alt sbc-home-blog">
            <div class="container">
                <div class="section-header d-flex flex-wrap justify-content-between align-items-end gap-3" data-aos="fade-up">
                    <div>
                        <span class="section-eyebrow">SBC Insights</span>
                        <h2 class="section-title mb-2">Latest from the Blog</h2>
                        <p class="section-subtitle mb-0">Sourcing guides, market updates and tips for wholesale trade</p>
                    </div>
                    <a href="{{ route('blog.index') }}" class="btn btn-sbc-outline">Read the Blog</a>
                </div>
                <div class="row g-4">
                    @foreach($latestPosts as $latestPost)
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <x-marketplace.blog-card :post="$latestPost" class="h-100" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="sbc-section pb-5">
        <div class="container" data-aos="zoom-in">
            <div class="sbc-cta">
                <h2>Ready to Grow Your Business?</h2>
                <p>Tell SBC which sports goods you need, how many and by when.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('quote.create') }}" class="btn btn-sbc-accent btn-lg"><i class="bi bi-send me-2"></i>Request a Quote</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg"><i class="bi bi-box-seam me-2"></i>Browse Products</a>
                </div>
            </div>
        </div>
    </section>
@endsection
