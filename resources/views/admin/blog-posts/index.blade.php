@extends('admin.layouts.app')

@section('title', 'Blog Posts')

@push('styles')
    <link href="{{ asset('assets/admin/css/blog.css') }}" rel="stylesheet">
@endpush

@section('content')
    <x-admin.page-header title="Blog Posts" description="Articles published on the public blog.">
        <x-slot:actions>
            <a class="btn btn-light border" href="{{ route('blog.index') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i> View blog</a>
            @can('create', \App\Models\BlogPost::class)
                <a class="btn btn-primary" href="{{ route('admin.blog-posts.create') }}"><i class="bi bi-plus-lg me-1"></i> Add Post</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.filter-bar searchPlaceholder="Search title, slug, summary...">
        <x-slot:filters>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm" aria-label="Status">
                    <option value="">Any status</option>
                    <option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option>
                    <option value="scheduled" @selected(($filters['status'] ?? '') === 'scheduled')>Scheduled</option>
                    <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="blog_category_id" class="form-select form-select-sm" aria-label="Category">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['blog_category_id'] ?? '') === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="is_featured" class="form-select form-select-sm" aria-label="Featured">
                    <option value="">Featured or not</option>
                    <option value="1" @selected(($filters['is_featured'] ?? '') === '1')>Featured only</option>
                    <option value="0" @selected(($filters['is_featured'] ?? '') === '0')>Not featured</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort_by" class="form-select form-select-sm" aria-label="Sort">
                    <option value="created_at" @selected(($filters['sort_by'] ?? 'created_at') === 'created_at')>Newest first</option>
                    <option value="published_at" @selected(($filters['sort_by'] ?? '') === 'published_at')>Publish date</option>
                    <option value="views_count" @selected(($filters['sort_by'] ?? '') === 'views_count')>Most viewed</option>
                    <option value="title" @selected(($filters['sort_by'] ?? '') === 'title')>Title</option>
                </select>
            </div>
        </x-slot>
    </x-admin.filter-bar>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:72px"></th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Publish date</th>
                        <th class="text-end">Views</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        @php($badge = $post->statusBadge())
                        <tr>
                            <td>
                                @if($post->featuredImageUrl())
                                    <img src="{{ $post->featuredImageUrl() }}" alt="" class="blog-admin-thumb">
                                @else
                                    <span class="blog-admin-thumb blog-admin-thumb--empty"><i class="bi bi-journal-text"></i></span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.blog-posts.edit', $post) }}" class="fw-semibold text-dark text-decoration-none">{{ $post->title }}</a>
                                @if($post->is_featured)<span class="badge text-bg-warning ms-1">Featured</span>@endif
                                <div class="small text-muted"><code>/blog/{{ $post->slug }}</code> · {{ $post->author?->name ?? '—' }}</div>
                            </td>
                            <td>{{ $post->category?->name ?? '—' }}</td>
                            <td><span class="badge text-bg-{{ $badge['color'] }}">{{ $badge['label'] }}</span></td>
                            <td class="small">{{ $post->localPublishedAt()?->format('M d, Y h:i A') ?? '—' }}</td>
                            <td class="text-end">{{ number_format($post->views_count) }}</td>
                            <td class="text-end text-nowrap">
                                @if($post->isLive())
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $post->url() }}" target="_blank" rel="noopener" title="View on website"><i class="bi bi-box-arrow-up-right"></i></a>
                                @endif
                                @can('update', $post)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.blog-posts.edit', $post) }}">Edit</a>
                                @endcan
                                @can('delete', $post)
                                    <form class="d-inline" method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" onsubmit="return confirm('Delete this post? It will be removed from the website.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-plus fs-2 d-block mb-2"></i>
                                No blog posts found.
                                @can('create', \App\Models\BlogPost::class)
                                    <a href="{{ route('admin.blog-posts.create') }}">Write the first one</a>.
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$posts" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
