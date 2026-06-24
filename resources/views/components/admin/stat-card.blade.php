@props(['title', 'value', 'icon', 'color' => 'primary', 'trend' => null, 'trendValue' => null])

<div class="card h-100 border-0 shadow-sm stat-card-compact">
    <div class="card-body p-3 p-xl-4">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="text-muted small text-uppercase fw-semibold text-truncate pe-2">{{ $title }}</div>
            <div class="bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-{{ $icon }}"></i>
            </div>
        </div>
        <div class="d-flex align-items-end justify-content-between mt-3">
            <h3 class="mb-0 fw-bold text-dark">{{ $value }}</h3>
            @if($trend === 'up')
                <span class="text-success small fw-medium bg-success bg-opacity-10 px-2 py-1 rounded"><i class="bi bi-arrow-up-short"></i> {{ $trendValue }}</span>
            @elseif($trend === 'down')
                <span class="text-danger small fw-medium bg-danger bg-opacity-10 px-2 py-1 rounded"><i class="bi bi-arrow-down-short"></i> {{ $trendValue }}</span>
            @endif
        </div>
    </div>
</div>
