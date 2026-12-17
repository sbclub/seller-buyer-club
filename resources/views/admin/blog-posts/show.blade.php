@extends('admin.layouts.app')

@section('title', $post->title)

@push('styles')
    <link href="{{ asset('assets/admin/css/blog.css') }}" rel="stylesheet">
@endpush

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($post->title, 60) }}</li>
    </x-admin.breadcrumb>

    @php($badge = $post->statusBadge())
    <x-admin.page-header :title="$post->title" :description="'/blog/'.$post->slug">
        <x-slot:actions>
            @if($post->isLive())
                <a class="btn btn-light border" href="{{ $post->url() }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i> View on website</a>
            @endif
            @can('update', $post)
                <a class="btn btn-primary" href="{{ route('admin.blog-posts.edit', $post) }}"><i class="bi bi-pencil me-1"></i> Edit</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4 mb-4">
        @foreach([
            ['Status', $badge['label']],
            ['Publish date', $post->localPublishedAt()?->format('M d, Y h:i A') ?? 'Not set'],
            ['Views', number_format($post->views_count)],
            ['Reading time', $post->reading_time.' min'],
        ] as [$label, $value])
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-5 fw-semibold">{{ $value }}</div>
                </div></div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                @if($post->featuredImageUrl())
                    <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->featured_image_alt }}" class="card-img-top blog-admin-cover">
                @endif
                <div class="card-body p-4">
                    @if($post->excerpt)<p class="lead text-muted">{{ $post->excerpt }}</p>@endif
                    <div class="blog-admin-content">{!! $post->content !!}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <dl class="mb-0 small">
                        <dt class="text-muted fw-normal">Category</dt>
                        <dd>{{ $post->category?->name ?? 'Uncategorised' }}</dd>
                        <dt class="text-muted fw-normal">Author</dt>
                        <dd>{{ $post->author?->name ?? '—' }}</dd>
                        <dt class="text-muted fw-normal">Tags</dt>
                        <dd>
                            @forelse($post->tags as $tag)
                                <span class="badge text-bg-light border">{{ $tag->name }}</span>
                            @empty
                                —
                            @endforelse
                        </dd>
                        <dt class="text-muted fw-normal">Featured</dt>
                        <dd>{{ $post->is_featured ? 'Yes' : 'No' }}</dd>
                        <dt class="text-muted fw-normal">Related articles</dt>
                        <dd class="mb-0">
                            @forelse($post->relatedPosts as $related)
                                <div><a href="{{ route('admin.blog-posts.show', $related) }}">{{ $related->title }}</a></div>
                            @empty
                                Chosen automatically
                            @endforelse
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Activity</div>
                <ul class="list-group list-group-flush small">
                    @forelse($activities as $activity)
                        <li class="list-group-item">
                            <strong>{{ ucfirst($activity->description) }}</strong> by {{ $activity->causer?->name ?? 'System' }}
                            <div class="text-muted">{{ $activity->created_at->diffForHumans() }}</div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No activity yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
