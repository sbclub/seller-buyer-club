@php
    $initials = collect(explode(' ', $manufacturer->company_name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $address = $manufacturer->registeredAddress ?? $manufacturer->addresses->first();
    $location = $address ? collect([$address->city, $address->state])->filter()->join(', ') : null;
    $logoUrl = $manufacturer->logoUrl();
    $bannerUrl = $manufacturer->bannerUrl() ?: $manufacturer->defaultBannerUrl();
@endphp

<div class="sbc-card mfg-card">
    <div class="mfg-card-banner">
        <img src="{{ $bannerUrl }}" alt="{{ $manufacturer->company_name }}" loading="lazy">
    </div>
    <div class="mfg-card-logo-wrap">
        @if($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $manufacturer->company_name }} logo" loading="lazy">
        @else
            <div class="mfg-card-logo-placeholder">{{ $initials }}</div>
        @endif
    </div>
    <div class="mfg-card-body">
        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
            <h3 class="sbc-card-title mb-0">
                <a href="{{ route('manufacturers.show', $manufacturer) }}">{{ $manufacturer->company_name }}</a>
            </h3>
            <span class="sbc-badge sbc-badge-verified"><i class="bi bi-patch-check"></i> Verified</span>
        </div>
        @if($manufacturer->business_type)
            <span class="sbc-badge mb-2">{{ $manufacturer->business_type }}</span>
        @endif
        @if($location)
            <div class="sbc-card-meta mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $location }}</div>
        @endif
        <p class="sbc-card-meta mb-3 text-truncate-3 flex-grow-1">
            {{ Str::limit($manufacturer->business_description, 120) ?: 'Verified manufacturer on Seller Buyer Club.' }}
        </p>
        <div class="d-flex justify-content-between align-items-center mt-auto">
            <span class="sbc-card-meta">
                <i class="bi bi-box-seam me-1"></i>{{ $manufacturer->products_count ?? 0 }} products
            </span>
            <a href="{{ route('manufacturers.show', $manufacturer) }}" class="btn btn-sm btn-sbc-primary">View Profile</a>
        </div>
    </div>
</div>
