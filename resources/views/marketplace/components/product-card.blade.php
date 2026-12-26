@php $imageUrl = $product->imageUrl(); @endphp

<div class="sbc-card">
    <a href="{{ route('products.show', $product) }}" class="text-decoration-none sbc-card-img-wrap d-block" tabindex="-1" aria-hidden="true">
        @if($imageUrl)
            <img src="{{ $imageUrl }}" class="sbc-card-img" alt="" loading="lazy">
        @else
            <div class="sbc-card-img-placeholder">{{ strtoupper(substr($product->name, 0, 2)) }}</div>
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
        <div class="sbc-price">{{ $product->priceLabel() }}</div>
        <div class="sbc-card-meta">MOQ: {{ $product->moqLabel() }}</div>
        <div class="sbc-card-meta">
            {{ $product->stockStatusLabel() }}@if($product->inventory?->lead_time_days !== null) · {{ $product->inventory->lead_time_days }} {{ Str::plural('day', $product->inventory->lead_time_days) }} lead time @endif
        </div>
    </div>
</div>
