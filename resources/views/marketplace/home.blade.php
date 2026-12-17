@extends('marketplace.layouts.app')

@section('title', 'Home')
@section('meta_description', 'Discover verified manufacturers and wholesale products on India\'s trusted B2B marketplace.')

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
                    <p class="sbc-home-hero-tagline">CONNECT. TRADE. GROW TOGETHER.</p>
                    <h1>India's Trusted <span class="sbc-text-accent">B2B</span> Marketplace for Manufacturers &amp; Buyers</h1>
                    <p class="sbc-home-hero-lead">Discover quality products, connect with verified manufacturers, and grow your business with confidence.</p>

                    <form action="{{ route('products.index') }}" method="GET" class="sbc-home-search">
                        <div class="sbc-home-search-category">
                            <select name="category_id" class="form-select" aria-label="Category">
                                <option value="">All Categories</option>
                                @foreach($popularCategories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="search" name="search" class="form-control" placeholder="Search products, categories or manufacturers..." value="{{ request('search') }}">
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
                            <span>Competitive Prices</span>
                        </div>
                        <div class="sbc-home-trust-item">
                            <i class="bi bi-award"></i>
                            <span>Quality Assurance</span>
                        </div>
                        <div class="sbc-home-trust-item">
                            <i class="bi bi-headset"></i>
                            <span>Dedicated Support</span>
                        </div>
                    </div>

                    <div class="sbc-home-hero-actions">
                        <a href="{{ route('products.index') }}" class="btn btn-sbc-primary btn-lg sbc-btn-arrow">
                            Explore Products <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-hero-outline btn-lg sbc-btn-arrow">
                            Browse Manufacturers <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Platform stats — Alibaba-inspired trust bar --}}
    <section class="sbc-stats-alibaba" aria-label="Platform statistics">
        <div class="sbc-stats-alibaba__band">
            <div class="container">
                <div class="sbc-stats-alibaba__inner">
                    <div class="sbc-stats-alibaba__item" data-aos="fade-up">
                        <div class="sbc-stats-alibaba__badge sbc-stats-alibaba__badge--verified">
                            <i class="bi bi-patch-check-fill" aria-hidden="true"></i>
                            <span>Verified</span>
                        </div>
                        <div class="sbc-stats-alibaba__metric">
                            <strong class="sbc-stats-alibaba__value" data-count="{{ $platformStats['manufacturers'] }}">{{ number_format($platformStats['manufacturers']) }}</strong>
                            <span class="sbc-stats-alibaba__plus" aria-hidden="true">+</span>
                        </div>
                        <p class="sbc-stats-alibaba__label">Verified Manufacturers</p>
                    </div>

                    <div class="sbc-stats-alibaba__divider" aria-hidden="true"></div>

                    <div class="sbc-stats-alibaba__item" data-aos="fade-up" data-aos-delay="60">
                        <div class="sbc-stats-alibaba__badge">
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                        </div>
                        <div class="sbc-stats-alibaba__metric">
                            <strong class="sbc-stats-alibaba__value" data-count="{{ $platformStats['products'] }}">{{ number_format($platformStats['products']) }}</strong>
                            <span class="sbc-stats-alibaba__plus" aria-hidden="true">+</span>
                        </div>
                        <p class="sbc-stats-alibaba__label">Approved Products</p>
                    </div>

                    <div class="sbc-stats-alibaba__divider" aria-hidden="true"></div>

                    <div class="sbc-stats-alibaba__item" data-aos="fade-up" data-aos-delay="120">
                        <div class="sbc-stats-alibaba__badge">
                            <i class="bi bi-grid" aria-hidden="true"></i>
                        </div>
                        <div class="sbc-stats-alibaba__metric">
                            <strong class="sbc-stats-alibaba__value" data-count="{{ $platformStats['categories'] }}">{{ number_format($platformStats['categories']) }}</strong>
                            <span class="sbc-stats-alibaba__plus" aria-hidden="true">+</span>
                        </div>
                        <p class="sbc-stats-alibaba__label">Product Categories</p>
                    </div>

                    <div class="sbc-stats-alibaba__divider" aria-hidden="true"></div>

                    <div class="sbc-stats-alibaba__item" data-aos="fade-up" data-aos-delay="180">
                        <div class="sbc-stats-alibaba__badge sbc-stats-alibaba__badge--verified">
                            <i class="bi bi-file-earmark-check-fill" aria-hidden="true"></i>
                            <span>Assessed</span>
                        </div>
                        <div class="sbc-stats-alibaba__metric">
                            <strong class="sbc-stats-alibaba__value sbc-stats-alibaba__value--static">100</strong>
                            <span class="sbc-stats-alibaba__percent" aria-hidden="true">%</span>
                        </div>
                        <p class="sbc-stats-alibaba__label">Document Verified</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($popularCategories->isNotEmpty())
        <div class="sbc-marquee-wrap">
            <div class="sbc-marquee-track">
                @foreach($popularCategories->concat($popularCategories) as $category)
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="sbc-category-pill">
                        {{ $category->name }}
                        <span class="count">{{ $category->products_count }}</span>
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
                <p class="section-subtitle">From discovery to deal — a streamlined B2B journey built for manufacturers and wholesale buyers.</p>
            </div>
            <div class="row g-4 sbc-stagger">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="sbc-step-card">
                        <div class="sbc-step-num">1</div>
                        <img src="{{ marketplace_image('step-discover.jpg') }}" alt="Discover and compare B2B products" loading="lazy">
                        <h3>Discover &amp; Compare</h3>
                        <p>Search thousands of products, filter by category, manufacturer, and price. View transparent pricing tiers upfront.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="sbc-step-card">
                        <div class="sbc-step-num">2</div>
                        <img src="{{ marketplace_image('step-verify.jpg') }}" alt="Verify manufacturer credentials" loading="lazy">
                        <h3>Verify &amp; Trust</h3>
                        <p>Every manufacturer passes GST, PAN, and business document verification before they can list on our platform.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="sbc-step-card">
                        <div class="sbc-step-num">3</div>
                        <img src="{{ marketplace_image('step-connect.jpg') }}" alt="Connect with suppliers and grow" loading="lazy">
                        <h3>Connect &amp; Grow</h3>
                        <p>Reach out to verified suppliers directly, negotiate volume deals, and build long-term B2B partnerships.</p>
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
                    <p class="section-subtitle mb-0">Document-verified suppliers ready for wholesale business</p>
                </div>
                <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-outline">View All Manufacturers</a>
            </div>
            @if($featuredManufacturers->isEmpty())
                <p class="text-muted">No manufacturers available yet.</p>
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
                    <p class="section-subtitle mb-0">Wholesale listings with transparent min–max bulk pricing</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-sbc-outline">Explore All Products</a>
            </div>
            @if($latestProducts->isEmpty())
                <p class="text-muted">No products available yet.</p>
            @else
                <div class="row g-4">
                    @foreach($latestProducts as $product)
                        <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                            @include('marketplace.components.product-card', ['product' => $product, 'showPriceRange' => true])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="sbc-section sbc-section-alt" id="about">
        <div class="container">
            <div class="section-header centered" data-aos="fade-up">
                <span class="section-eyebrow">Our Advantages</span>
                <h2 class="section-title">Why Choose Seller Buyer Club?</h2>
                <p class="section-subtitle">Everything you need for secure, scalable B2B trade — built for the Indian wholesale market.</p>
            </div>
            <div class="sbc-why-grid">
                @foreach([
                    ['icon' => 'patch-check', 'title' => 'Verified Manufacturers', 'desc' => 'GST, PAN, business registration & address proof verified before any supplier goes live.', 'img' => 'feature-verified.jpg'],
                    ['icon' => 'tags', 'title' => 'Transparent Pricing', 'desc' => 'See base prices and volume-based MOQ tiers upfront — no hidden costs or surprise quotes.', 'img' => 'feature-pricing.jpg'],
                    ['icon' => 'shield-check', 'title' => 'Secure Platform', 'desc' => 'Enterprise-grade security with role-based access, activity logging, and admin oversight.', 'img' => 'feature-security.jpg'],
                    ['icon' => 'box-seam', 'title' => 'Rich Product Catalog', 'desc' => 'Dynamic category attributes, image galleries, pricing tiers, and inventory visibility.', 'img' => 'feature-catalog.jpg'],
                    ['icon' => 'geo-alt', 'title' => 'Pan-India Network', 'desc' => 'Discover manufacturers across cities and states with location-based search and filters.', 'img' => 'feature-network.jpg'],
                    ['icon' => 'headset', 'title' => 'Dedicated Support', 'desc' => 'Our team helps buyers and manufacturers onboard, verify documents, and resolve issues fast.', 'img' => 'feature-support.jpg'],
                ] as $i => $feature)
                    <div class="sbc-why-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                        <div class="sbc-why-card-img">
                            <img src="{{ marketplace_image($feature['img']) }}" alt="{{ $feature['title'] }}" loading="lazy">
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
                    <img src="{{ marketplace_image('hero-b2b-trade.jpg') }}" alt="Built for serious B2B trade" loading="lazy">
                </div>
                <div class="col-lg-6 sbc-showcase-body d-flex flex-column justify-content-center">
                    <span class="section-eyebrow text-warning">For Buyers &amp; Manufacturers</span>
                    <h2 class="section-title text-white mb-3">Built for Serious B2B Trade</h2>
                    <p class="text-white-50 mb-0">Whether you're a wholesale buyer sourcing at scale or a manufacturer expanding your reach, SBC gives you the tools to trade with confidence.</p>
                    <ul class="sbc-showcase-list">
                        <li><i class="bi bi-check-circle-fill"></i> Document verification workflow for every manufacturer</li>
                        <li><i class="bi bi-check-circle-fill"></i> Category-specific product attributes and pricing tiers</li>
                        <li><i class="bi bi-check-circle-fill"></i> Admin-approved product listings for quality control</li>
                        <li><i class="bi bi-check-circle-fill"></i> Manufacturer profiles with factory addresses &amp; contacts</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="{{ route('register.manufacturer') }}" class="btn btn-sbc-accent">Join as Manufacturer</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Join as Buyer</a>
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
                <p>Join India's trusted B2B marketplace. Connect with verified partners and unlock wholesale opportunities today.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-accent btn-lg"><i class="bi bi-building me-2"></i>Find Manufacturers</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg"><i class="bi bi-box-seam me-2"></i>Browse Products</a>
                </div>
            </div>
        </div>
    </section>
@endsection
