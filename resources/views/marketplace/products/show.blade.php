@extends('marketplace.layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit($product->short_description ?: $product->description, 160))

@push('styles')
    <link href="{{ asset('assets/marketplace/css/product-detail.css') }}" rel="stylesheet">
    <style>[x-cloak] { display: none !important; }</style>
@endpush

@section('content')
@php
    $manufacturer = $product->manufacturer;
    $priceRange = $product->priceRange();
    $address = $manufacturer->registeredAddress ?? $manufacturer->addresses->first();
    $location = $address ? collect([$address->city, $address->state, $address->country])->filter()->join(', ') : 'India';
    $manufacturerInitials = collect(explode(' ', $manufacturer->company_name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $yearsInBusiness = $manufacturer->established_year ? (date('Y') - (int) $manufacturer->established_year) : null;

    $galleryImages = collect();
    if ($product->primary_image) {
        $galleryImages->push(['url' => storage_public_url($product->primary_image), 'alt' => $product->name, 'type' => 'image']);
    }
    foreach ($product->images as $image) {
        $path = $image->image_path;
        if ($path && $path !== $product->primary_image) {
            $galleryImages->push(['url' => storage_public_url($path), 'alt' => $product->name, 'type' => 'image']);
        }
    }
    if ($galleryImages->isEmpty()) {
        $galleryImages->push(['url' => null, 'alt' => $product->name, 'type' => 'image']);
    }

    $firstGalleryImage = $galleryImages->first();

    $videos = $product->videos->map(fn ($video) => [
        'url' => str_starts_with((string) $video->video_url, 'http') ? $video->video_url : storage_public_url($video->video_url),
        'title' => $video->title ?: $product->name,
        'type' => 'video',
    ])->values();

    $breadcrumb = collect([
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Products', 'url' => route('products.index')],
    ]);
    if ($product->category?->parent) {
        $breadcrumb->push(['label' => $product->category->parent->name, 'url' => route('products.index', ['category_id' => $product->category->parent->id])]);
    }
    if ($product->category) {
        $breadcrumb->push(['label' => $product->category->name, 'url' => route('products.index', ['category_id' => $product->category->id])]);
    }

    $contactName = old('contact_name', auth()->user()?->name);
    $contactEmail = old('contact_email', auth()->user()?->email);
    $contactPhone = old('contact_phone', auth()->user()?->buyer?->primaryContact?->phone ?? '');
@endphp

<div class="container sbc-pdp" x-data="productDetail(@js([
    'images' => $galleryImages->values()->all(),
    'videos' => $videos->all(),
    'initials' => strtoupper(substr($product->name, 0, 2)),
]))">
    <nav class="sbc-pdp-breadcrumb" aria-label="Breadcrumb">
        @foreach($breadcrumb as $crumb)
            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a><span class="sep">/</span>
        @endforeach
        <span class="text-sbc-primary fw-semibold">{{ Str::limit($product->name, 60) }}</span>
    </nav>

    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 g-xl-5 align-items-start sbc-pdp-top">
        {{-- Left: Media gallery --}}
        <div class="col-lg-5 sbc-pdp-gallery-col">
            <div class="sbc-pdp-gallery">
                @if($galleryImages->count() > 1)
                    <div class="sbc-pdp-thumbs-col" x-show="mediaMode === 'photos'">
                        @foreach($galleryImages as $index => $img)
                            <button
                                type="button"
                                class="sbc-pdp-thumb-btn"
                                :class="{ active: activeIndex === {{ $index }} }"
                                @click="setActive({{ $index }})"
                            >
                                @if($img['url'])
                                    <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}">
                                @else
                                    <div class="sbc-pdp-main-placeholder" style="font-size:1rem">{{ strtoupper(substr($product->name, 0, 2)) }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="sbc-pdp-main-wrap">
                    <div class="sbc-pdp-main-image" @click="zoomed = true" x-show="mediaMode === 'photos'">
                        @foreach($galleryImages as $index => $img)
                            @if($img['url'])
                                <img
                                    src="{{ $img['url'] }}"
                                    alt="{{ $img['alt'] }}"
                                    class="sbc-pdp-main-photo"
                                    x-show="activeIndex === {{ $index }}"
                                    @if($index === 0) style="display:block" @endif
                                >
                            @endif
                        @endforeach
                        @if(empty($firstGalleryImage['url']))
                            <div class="sbc-pdp-main-placeholder">{{ strtoupper(substr($product->name, 0, 2)) }}</div>
                        @endif
                        @if($galleryImages->count() > 1)
                            <button type="button" class="sbc-pdp-nav-btn prev" @click.stop="prev()"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="sbc-pdp-nav-btn next" @click.stop="next()"><i class="bi bi-chevron-right"></i></button>
                        @endif
                    </div>

                    <template x-if="mediaMode === 'video' && videos.length">
                        <div class="sbc-pdp-video-embed">
                            <template x-if="activeVideo?.url && isYoutube(activeVideo.url)">
                                <iframe :src="youtubeEmbed(activeVideo.url)" style="width:100%;height:100%;border:0;border-radius:var(--sbc-radius)" allowfullscreen></iframe>
                            </template>
                            <template x-if="activeVideo?.url && !isYoutube(activeVideo.url)">
                                <video :src="activeVideo.url" controls style="width:100%;height:100%;object-fit:contain"></video>
                            </template>
                        </div>
                    </template>
                    <template x-if="mediaMode === 'video' && !videos.length">
                        <div class="sbc-pdp-video-embed">
                            <div class="text-center"><i class="bi bi-camera-video-off fs-1 mb-2 d-block"></i>No product video available</div>
                        </div>
                    </template>

                    <div class="sbc-pdp-media-tabs">
                        <button type="button" class="sbc-pdp-media-tab" :class="{ active: mediaMode === 'photos' }" @click="mediaMode = 'photos'">
                            <i class="bi bi-images me-1"></i> Photos
                        </button>
                        @if($videos->isNotEmpty())
                            <button type="button" class="sbc-pdp-media-tab" :class="{ active: mediaMode === 'video' }" @click="mediaMode = 'video'">
                                <i class="bi bi-play-circle me-1"></i> Video
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="sbc-pdp-gallery-meta">
                @if($product->attributeValues->isNotEmpty())
                    <div class="sbc-pdp-section-label">Key Specifications</div>
                    <div class="sbc-pdp-attr-grid">
                        @foreach($product->attributeValues as $value)
                            @php
                                $decoded = json_decode($value->value, true);
                                $display = is_array($decoded) ? implode(', ', $decoded) : $value->value;
                            @endphp
                            <span class="sbc-pdp-attr-chip">
                                <i class="bi bi-check2-circle"></i>
                                <span>{{ $value->attribute->name }}: <strong>{{ $display }}</strong></span>
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="sbc-pdp-section-label {{ $product->attributeValues->isNotEmpty() ? 'mt-3' : '' }}">Availability & Fulfilment</div>
                <div class="sbc-pdp-attr-grid mb-0">
                    <span class="sbc-pdp-attr-chip"><i class="bi bi-box-seam"></i> {{ $product->stockStatusLabel() }}</span>
                    @if($product->inventory?->stock_quantity)
                        <span class="sbc-pdp-attr-chip"><i class="bi bi-stack"></i> {{ number_format($product->inventory->stock_quantity) }} units</span>
                    @endif
                    @if($product->inventory?->lead_time_days)
                        <span class="sbc-pdp-attr-chip"><i class="bi bi-truck"></i> {{ $product->inventory->lead_time_days }} day lead time</span>
                    @endif
                    @if($product->inventory?->manufacturing_time_days)
                        <span class="sbc-pdp-attr-chip"><i class="bi bi-gear"></i> {{ $product->inventory->manufacturing_time_days }} day production</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right: Product info & sidebar --}}
        <div class="col-lg-7">
            <div class="row g-4 align-items-start">
                {{-- Product information --}}
                <div class="col-md-7 col-lg-7">
            <div class="d-flex flex-wrap gap-2 mb-2">
                @if($product->category)
                    <span class="sbc-badge">{{ $product->category->name }}</span>
                @endif
                <span class="sbc-badge sbc-badge-verified"><i class="bi bi-patch-check"></i> Verified Listing</span>
            </div>

            <h1 class="sbc-pdp-title">{{ $product->name }}</h1>

            <div class="sbc-pdp-meta-row">
                <span class="sbc-pdp-rating">
                    <span class="stars">★★★★★</span>
                    <span>Verified Product</span>
                </span>
                <span><i class="bi bi-upc-scan me-1"></i>SKU: <strong>{{ $product->sku }}</strong></span>
                @if($product->brand)
                    <span><i class="bi bi-tag me-1"></i>{{ $product->brand }}</span>
                @endif
            </div>

            @if($relatedProducts->isNotEmpty())
                <div class="sbc-pdp-popularity mb-3">
                    <i class="bi bi-trophy"></i>
                    Popular in {{ $product->category?->name ?? 'this category' }}
                </div>
            @endif

            <div class="sbc-pdp-price-block">
                @if($priceRange['min'] !== $priceRange['max'])
                    <div class="sbc-pdp-price">₹{{ number_format($priceRange['min'], 2) }} – ₹{{ number_format($priceRange['max'], 2) }}</div>
                @else
                    <div class="sbc-pdp-price">₹{{ number_format($priceRange['min'], 2) }}</div>
                @endif
                <div class="sbc-pdp-price-note">
                    Wholesale price per unit · <span class="sbc-pdp-moq">MOQ: {{ $product->moq ?: 1 }} {{ Str::plural('piece', $product->moq ?: 1) }}</span>
                </div>
            </div>

            @if($product->special_offer)
                <div class="sbc-pdp-offer">
                    <i class="bi bi-gift"></i>
                    <div><strong>Special Offer:</strong> {{ $product->special_offer }}</div>
                </div>
            @endif

            @if($product->short_description)
                <p class="text-muted mb-3" style="line-height:1.7">{{ $product->short_description }}</p>
            @endif

            @if($product->pricingTiers->isNotEmpty())
                <div class="sbc-pdp-section-label">Volume Pricing</div>
                <div class="table-responsive mb-3">
                    <table class="sbc-pdp-tier-table">
                        <thead>
                            <tr>
                                <th>Quantity</th>
                                <th class="text-end">Unit Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->pricingTiers as $tier)
                                <tr>
                                    <td>
                                        {{ number_format($tier->min_quantity) }}
                                        @if($tier->max_quantity)
                                            – {{ number_format($tier->max_quantity) }} pcs
                                        @else
                                            + pcs
                                        @endif
                                    </td>
                                    <td class="text-end price-cell">₹{{ number_format((float) $tier->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
                </div>

                {{-- Sticky order sidebar --}}
                <div class="col-md-5 col-lg-5">
            <div class="sbc-pdp-sidebar">
                <div class="sbc-pdp-sidebar-card">
                    <h4><i class="bi bi-truck me-2"></i>Shipping & Delivery</h4>
                    <div class="sbc-pdp-shipping-item">
                        <i class="bi bi-geo-alt"></i>
                        <span>Ships from <strong>{{ $location }}</strong>. Delivery timelines and freight are negotiated with the manufacturer based on order volume.</span>
                    </div>
                    @if($product->inventory?->lead_time_days)
                        <div class="sbc-pdp-shipping-item">
                            <i class="bi bi-clock"></i>
                            <span>Estimated lead time: <strong>{{ $product->inventory->lead_time_days }} business days</strong> after order confirmation.</span>
                        </div>
                    @endif
                </div>

                <div class="sbc-pdp-sidebar-card">
                    <h4><i class="bi bi-shield-check me-2"></i>Seller Buyer Club Protection</h4>
                    <ul class="sbc-pdp-protection-list">
                        <li><i class="bi bi-check-circle-fill"></i> Document-verified manufacturer</li>
                        <li><i class="bi bi-check-circle-fill"></i> Admin-approved product listing</li>
                        <li><i class="bi bi-check-circle-fill"></i> Transparent MOQ-based pricing</li>
                        <li><i class="bi bi-check-circle-fill"></i> Secure B2B inquiry channel</li>
                    </ul>

                    <button type="button" class="btn btn-sbc-accent sbc-pdp-cta-primary" data-bs-toggle="modal" data-bs-target="#inquiryModal">
                        <i class="bi bi-send me-2"></i>Send Inquiry
                    </button>
                    <button type="button" class="btn btn-sbc-outline sbc-pdp-cta-secondary" data-bs-toggle="modal" data-bs-target="#sampleModal">
                        <i class="bi bi-box-seam me-2"></i>Order Sample
                    </button>
                    <a href="{{ route('manufacturers.show', $manufacturer) }}" class="btn btn-link btn-sm text-muted">
                        <i class="bi bi-building me-1"></i>View manufacturer profile
                    </a>

                    <p class="sbc-pdp-trust-note">
                        <i class="bi bi-lock me-1"></i> Trade with verified suppliers on India's trusted B2B marketplace.
                    </p>
                </div>

                <div class="sbc-pdp-sidebar-card d-lg-none">
                    <div class="d-flex align-items-center gap-3">
                        @if($manufacturer->logoUrl())
                            <img src="{{ $manufacturer->logoUrl() }}" alt="{{ $manufacturer->company_name }}" class="sbc-pdp-supplier-logo">
                        @else
                            <div class="sbc-pdp-supplier-logo-placeholder">{{ $manufacturerInitials }}</div>
                        @endif
                        <div>
                            <div class="fw-bold">{{ $manufacturer->company_name }}</div>
                            <span class="sbc-badge sbc-badge-verified"><i class="bi bi-patch-check"></i> Verified</span>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    </div>

    {{-- Supplier strip — full width --}}
    <div class="sbc-pdp-supplier" data-aos="fade-up">
        @if($manufacturer->logoUrl())
            <img src="{{ $manufacturer->logoUrl() }}" alt="{{ $manufacturer->company_name }}" class="sbc-pdp-supplier-logo">
        @else
            <div class="sbc-pdp-supplier-logo-placeholder">{{ $manufacturerInitials }}</div>
        @endif
        <div class="sbc-pdp-supplier-info">
            <h3>
                <a href="{{ route('manufacturers.show', $manufacturer) }}">{{ $manufacturer->company_name }}</a>
                <span class="sbc-badge sbc-badge-verified ms-2"><i class="bi bi-patch-check"></i> Verified</span>
            </h3>
            <div class="sbc-pdp-supplier-meta">
                <i class="bi bi-geo-alt me-1"></i>{{ $location }}
                @if($yearsInBusiness)
                    · <i class="bi bi-calendar3 me-1"></i>{{ $yearsInBusiness }}+ yrs in business
                @endif
                @if($manufacturer->business_type)
                    · {{ $manufacturer->business_type }}
                @endif
            </div>
            <p class="sbc-card-meta mb-0">{{ Str::limit($manufacturer->business_description, 180) }}</p>
        </div>
        <div class="sbc-pdp-supplier-stats">
            <div class="sbc-pdp-supplier-stat">
                <strong>4.8/5</strong>
                <span>Trust Score</span>
            </div>
            <div class="sbc-pdp-supplier-stat">
                <strong>{{ $manufacturer->products_count ?? 0 }}</strong>
                <span>Products</span>
            </div>
            @if($product->inventory?->lead_time_days)
                <div class="sbc-pdp-supplier-stat">
                    <strong>≤{{ $product->inventory->lead_time_days }}d</strong>
                    <span>Lead Time</span>
                </div>
            @endif
            <div class="sbc-pdp-supplier-stat">
                <strong>100%</strong>
                <span>Verified</span>
            </div>
        </div>
        <a href="{{ route('manufacturers.show', $manufacturer) }}" class="btn btn-sbc-primary">View Supplier Profile</a>
    </div>

    {{-- Detail tabs --}}
    <div class="sbc-pdp-tabs-wrap" x-data="{ tab: 'description' }">
        <div class="sbc-pdp-tabs">
            <button type="button" class="sbc-pdp-tab" :class="{ active: tab === 'description' }" @click="tab = 'description'">Product Description</button>
            <button type="button" class="sbc-pdp-tab" :class="{ active: tab === 'specs' }" @click="tab = 'specs'">Specifications</button>
            <button type="button" class="sbc-pdp-tab" :class="{ active: tab === 'shipping' }" @click="tab = 'shipping'">Shipping & Returns</button>
            <button type="button" class="sbc-pdp-tab" :class="{ active: tab === 'supplier' }" @click="tab = 'supplier'">Supplier Capabilities</button>
        </div>

        <div class="sbc-pdp-tab-panel" x-show="tab === 'description'" x-cloak>
            @if($product->description)
                <div class="sbc-pdp-description">{!! nl2br(e($product->description)) !!}</div>
            @else
                <p class="text-muted">No detailed description provided for this product.</p>
            @endif
        </div>

        <div class="sbc-pdp-tab-panel" x-show="tab === 'specs'" x-cloak>
            @if($product->attributeValues->isNotEmpty())
                <dl class="sbc-pdp-specs-grid">
                    @foreach($product->attributeValues as $value)
                        @php
                            $decoded = json_decode($value->value, true);
                            $display = is_array($decoded) ? implode(', ', $decoded) : $value->value;
                        @endphp
                        <div class="sbc-pdp-spec-row">
                            <dt>{{ $value->attribute->name }}</dt>
                            <dd>{{ $display }}</dd>
                        </div>
                    @endforeach
                    <div class="sbc-pdp-spec-row">
                        <dt>SKU</dt>
                        <dd>{{ $product->sku }}</dd>
                    </div>
                    @if($product->brand)
                        <div class="sbc-pdp-spec-row">
                            <dt>Brand</dt>
                            <dd>{{ $product->brand }}</dd>
                        </div>
                    @endif
                    <div class="sbc-pdp-spec-row">
                        <dt>Category</dt>
                        <dd>{{ $product->category?->getBreadcrumbPath() ?? '—' }}</dd>
                    </div>
                </dl>
            @else
                <p class="text-muted">No category-specific specifications listed for this product.</p>
            @endif
        </div>

        <div class="sbc-pdp-tab-panel" x-show="tab === 'shipping'" x-cloak>
            <div class="row g-4">
                <div class="col-md-6">
                    <h4 class="fw-bold fs-6 text-sbc-primary mb-3">Shipping Information</h4>
                    <ul class="text-muted" style="line-height:1.8">
                        <li>Shipping terms (FOB, CIF, EXW) are negotiated directly with the manufacturer.</li>
                        <li>Bulk orders may qualify for consolidated freight and palletized dispatch.</li>
                        <li>Lead time starts after order confirmation and payment terms are agreed.</li>
                        @if($product->inventory?->manufacturing_time_days)
                            <li>Manufacturing time: approximately {{ $product->inventory->manufacturing_time_days }} days for custom/bulk orders.</li>
                        @endif
                    </ul>
                </div>
                <div class="col-md-6">
                    <h4 class="fw-bold fs-6 text-sbc-primary mb-3">Returns & Quality</h4>
                    <ul class="text-muted" style="line-height:1.8">
                        <li>All manufacturers on SBC pass document verification (GST, PAN, business registration).</li>
                        <li>Product quality disputes are mediated through Seller Buyer Club support.</li>
                        <li>Sample orders may be available — contact the manufacturer to request.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="sbc-pdp-tab-panel" x-show="tab === 'supplier'" x-cloak>
            <div class="row g-4">
                <div class="col-md-8">
                    <h4 class="fw-bold fs-6 text-sbc-primary mb-2">{{ $manufacturer->company_name }}</h4>
                    <p class="text-muted mb-3">{{ $manufacturer->business_description }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        @if($manufacturer->gst_number)
                            <span class="sbc-pdp-attr-chip"><i class="bi bi-file-earmark-check"></i> GST Verified</span>
                        @endif
                        @if($manufacturer->pan_number)
                            <span class="sbc-pdp-attr-chip"><i class="bi bi-file-earmark-check"></i> PAN Verified</span>
                        @endif
                        @if($manufacturer->employee_count)
                            <span class="sbc-pdp-attr-chip"><i class="bi bi-people"></i> {{ number_format($manufacturer->employee_count) }} employees</span>
                        @endif
                        @if($manufacturer->annual_turnover)
                            <span class="sbc-pdp-attr-chip"><i class="bi bi-graph-up"></i> ₹{{ number_format((float) $manufacturer->annual_turnover / 100000, 1) }}L+ turnover</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('manufacturers.show', $manufacturer) }}" class="btn btn-sbc-accent w-100 mb-2">View Full Profile</a>
                    <a href="{{ route('products.index', ['manufacturer_id' => $manufacturer->id]) }}" class="btn btn-sbc-outline w-100">More from this Supplier</a>
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <section class="mt-5 pt-4 border-top">
            <h2 class="section-title mb-4">Related Products</h2>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                    <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                        @include('marketplace.components.product-card', ['product' => $related])
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <template x-teleport="body">
        <div x-show="zoomed" x-cloak class="sbc-zoom-overlay" @click="zoomed = false" x-transition>
            <img :src="activeImage?.url" :alt="activeImage?.alt" x-show="activeImage?.url" src="{{ $firstGalleryImage['url'] ?? '' }}" alt="{{ $product->name }}">
        </div>
    </template>

    @include('marketplace.products._engagement-modals')
</div>
@endsection

@push('scripts')
<script>
function productDetail(config) {
    return {
        images: config.images || [],
        videos: config.videos || [],
        initials: config.initials || 'PR',
        activeIndex: 0,
        zoomed: false,
        mediaMode: 'photos',
        get activeImage() {
            return this.images[this.activeIndex] || this.images[0];
        },
        get activeVideo() {
            return this.videos[0];
        },
        setActive(index) {
            this.activeIndex = index;
        },
        prev() {
            if (!this.images.length) return;
            this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
        },
        next() {
            if (!this.images.length) return;
            this.activeIndex = (this.activeIndex + 1) % this.images.length;
        },
        isYoutube(url) {
            return /youtube\.com|youtu\.be/.test(url || '');
        },
        youtubeEmbed(url) {
            const id = (url.match(/(?:youtu\.be\/|v=)([^&?]+)/) || [])[1];
            return id ? `https://www.youtube.com/embed/${id}` : url;
        },
    };
}
</script>
@endpush
