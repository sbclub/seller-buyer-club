@php
    $imageUrl = $product->imageUrl();
    $initials = strtoupper(substr($product->name, 0, 2));
    $showPriceRange = $showPriceRange ?? false;
    $priceRange = $showPriceRange ? $product->priceRange() : null;
@endphp

<div class="sbc-card">
    <a href="{{ route('products.show', $product) }}" class="text-decoration-none sbc-card-img-wrap d-block">
        @if($imageUrl)
            <img src="{{ $imageUrl }}" class="sbc-card-img" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="sbc-card-img-placeholder">{{ $initials }}</div>
        @endif
    </a>
    <div class="sbc-card-body">
        @if($product->category)
            <span class="sbc-badge mb-2">{{ $product->category->name }}</span>
        @endif
        <h3 class="sbc-card-title">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>
        @if($product->manufacturer)
            <div class="sbc-card-meta mb-2">
                <i class="bi bi-building me-1"></i>
                <a href="{{ route('manufacturers.show', $product->manufacturer) }}" class="text-decoration-none text-muted">
                    {{ $product->manufacturer->company_name }}
                </a>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
            @if($showPriceRange)
                @if($priceRange['min'] !== $priceRange['max'])
                    <div class="sbc-price-range">
                        <span class="sbc-price">₹{{ number_format($priceRange['min'], 0) }}</span>
                        <span class="sbc-price-range__sep">–</span>
                        <span class="sbc-price">₹{{ number_format($priceRange['max'], 0) }}</span>
                    </div>
                @else
                    <span class="sbc-price">₹{{ number_format($priceRange['min'], 0) }}</span>
                @endif
            @else
                <span class="sbc-price">₹{{ number_format($product->startingPrice(), 2) }}</span>
            @endif
            @if($product->moq)
                <span class="sbc-card-meta">MOQ: {{ $product->moq }}</span>
            @endif
        </div>
    </div>
</div>
