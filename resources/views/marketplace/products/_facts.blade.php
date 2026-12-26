{{-- The same price, MOQ, stock and lead time wherever a product is shown. --}}
<div class="text-muted small">
    {{ $product->priceLabel() }}@if($product->priceRange()) per unit @endif · MOQ: {{ $product->moqLabel() }} · {{ $product->stockStatusLabel() }}
    @if($product->inventory?->lead_time_days !== null) · Lead time: {{ $product->inventory->lead_time_days }} {{ Str::plural('day', $product->inventory->lead_time_days) }} @endif
</div>
