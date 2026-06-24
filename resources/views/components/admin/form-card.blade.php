@props(['title', 'description' => null])

<div class="card border-0 shadow-sm mb-4 form-section-card">
    <div class="card-header bg-white border-bottom px-4 py-3">
        <h5 class="mb-1 fw-bold text-dark">{{ $title }}</h5>
        @if($description)
            <p class="text-muted small mb-0">{{ $description }}</p>
        @endif
    </div>
    <div class="card-body p-4">
        {{ $slot }}
    </div>
</div>
