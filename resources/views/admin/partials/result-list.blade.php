{{-- Expects $title, $total, $url, $rows and an optional $empty text. --}}
<div class="card border-0 shadow-sm h-100">
    <div class="card-header bg-white d-flex justify-content-between align-items-center gap-2 py-3">
        <h2 class="h6 mb-0">{{ $title }} <span class="badge text-bg-light border ms-1">{{ number_format($total) }}</span></h2>
        <a class="btn btn-sm btn-outline-primary" href="{{ $url }}">View all</a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse($rows as $row)
            <li class="list-group-item d-flex justify-content-between align-items-center gap-3">
                <div class="text-truncate">
                    <a class="fw-semibold" href="{{ $row['url'] }}">{{ $row['title'] }}</a>
                    <div class="small text-muted text-truncate">{{ $row['detail'] }}</div>
                </div>
                <span class="badge text-bg-light border flex-shrink-0">{{ $row['status'] }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted py-4 text-center">{{ $empty ?? 'Nothing here.' }}</li>
        @endforelse
    </ul>
</div>
