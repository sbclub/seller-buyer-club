@props(['icon', 'title', 'description'])

<div class="empty-state text-center py-5 my-4">
    <div class="empty-state-icon bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 text-secondary shadow-sm" style="width: 80px; height: 80px;">
        <i class="bi bi-{{ $icon }} fs-2"></i>
    </div>
    <h4 class="h5 fw-bold text-dark mb-2">{{ $title }}</h4>
    <p class="text-muted mb-4 mx-auto small" style="max-width: 400px;">{{ $description }}</p>
    <div>
        {{ $slot }}
    </div>
</div>
