@props(['title', 'description' => null])

<div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
    <div>
        <h2 class="h4 mb-1 text-dark fw-bold">{{ $title }}</h2>
        @if($description)
            <p class="text-muted mb-0 small">{{ $description }}</p>
        @endif
    </div>
    <div class="d-flex gap-2">
        {{ $actions ?? '' }}
    </div>
</div>
