@php
    $initials = collect(explode(' ', $manufacturer->company_name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $address = $manufacturer->registeredAddress ?? $manufacturer->addresses->first();
    $location = $address ? collect([$address->city, $address->state])->filter()->join(', ') : null;
    $logoUrl = $manufacturer->logoUrl();
    $products = $manufacturer->products;
@endphp

<article class="sbc-mfg-featured">
    <div class="sbc-mfg-featured__profile">
        <div class="sbc-mfg-featured__head">
            <div class="sbc-mfg-featured__logo">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $manufacturer->company_name }} logo" loading="lazy">
                @else
                    <span class="sbc-mfg-featured__logo-placeholder">{{ $initials }}</span>
                @endif
            </div>

            <div class="sbc-mfg-featured__identity">
                <h3 class="sbc-mfg-featured__name">
                    <a href="{{ route('manufacturers.show', $manufacturer) }}">{{ $manufacturer->company_name }}</a>
                </h3>
                <div class="sbc-mfg-featured__tags">
                    <span class="sbc-badge sbc-badge-verified"><i class="bi bi-patch-check"></i> Verified</span>
                    @if($manufacturer->business_type)
                        <span class="sbc-mfg-featured__tag">{{ $manufacturer->business_type }}</span>
                    @endif
                </div>
            </div>
        </div>

        <dl class="sbc-mfg-featured__facts">
            @if($location)
                <div><dt>Location</dt><dd><i class="bi bi-geo-alt"></i> {{ $location }}</dd></div>
            @endif
            @if($manufacturer->established_year)
                <div><dt>Established</dt><dd><i class="bi bi-calendar3"></i> {{ $manufacturer->established_year }}</dd></div>
            @endif
            <div><dt>Catalog</dt><dd><i class="bi bi-box-seam"></i> {{ number_format($manufacturer->products_count ?? 0) }} products</dd></div>
            @if($manufacturer->employee_count)
                <div><dt>Team</dt><dd><i class="bi bi-people"></i> {{ number_format($manufacturer->employee_count) }}+ employees</dd></div>
            @endif
        </dl>

        <p class="sbc-mfg-featured__desc">
            {{ Str::limit($manufacturer->business_description, 120) ?: 'Verified B2B manufacturer on Seller Buyer Club, ready for wholesale partnerships.' }}
        </p>

        <a href="{{ route('manufacturers.show', $manufacturer) }}" class="sbc-mfg-featured__cta">
            View Manufacturer Profile <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="sbc-mfg-featured__products">
        <div class="sbc-mfg-featured__products-header">
            <h4>Products</h4>
            @if($products->isNotEmpty())
                <a href="{{ route('products.index', ['manufacturer_id' => $manufacturer->id]) }}" class="sbc-mfg-featured__view-all">View all</a>
            @endif
        </div>

        @if($products->isEmpty())
            <p class="sbc-mfg-featured__empty">No products listed.</p>
        @else
            <ul class="sbc-mfg-product-list">
                @foreach($products as $product)
                    @php
                        $imageUrl = $product->imageUrl();
                        $productInitials = strtoupper(substr($product->name, 0, 2));
                        $priceRange = $product->priceRange();
                        $priceLabel = $priceRange['min'] !== $priceRange['max']
                            ? '₹'.number_format($priceRange['min'], 0).'–'.number_format($priceRange['max'], 0)
                            : '₹'.number_format($product->startingPrice(), 0);
                    @endphp
                    <li>
                        <a href="{{ route('products.show', $product) }}" class="sbc-mfg-product-row">
                            <div class="sbc-mfg-product-row__thumb">
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <span>{{ $productInitials }}</span>
                                @endif
                            </div>

                            <div class="sbc-mfg-product-row__main">
                                <div class="sbc-mfg-product-row__top">
                                    <p class="sbc-mfg-product-row__name">{{ Str::limit($product->name, 36) }}</p>
                                    <strong class="sbc-mfg-product-row__price">{{ $priceLabel }}</strong>
                                </div>
                                <p class="sbc-mfg-product-row__meta">
                                    @if($product->category){{ $product->category->name }}@endif
                                    @if($product->moq) · MOQ {{ $product->moq }}@endif
                                </p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</article>
