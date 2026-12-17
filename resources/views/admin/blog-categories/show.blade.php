@extends('admin.layouts.app')

@section('title', $category->name)

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-categories.index') }}">Categories</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
    </x-admin.breadcrumb>

    <x-admin.page-header :title="$category->name" :description="'/blog/category/'.$category->slug.' · '.$category->posts_count.' '.\Illuminate\Support\Str::plural('post', $category->posts_count)">
        <x-slot:actions>
            @if($category->is_active)
                <a class="btn btn-light border" href="{{ $category->url() }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i> View on website</a>
            @endif
            @can('update', $category)
                <a class="btn btn-primary" href="{{ route('admin.blog-categories.edit', $category) }}">Edit</a>
            @endcan
            @can('create', \App\Models\BlogPost::class)
                <a class="btn btn-outline-primary" href="{{ route('admin.blog-posts.create') }}">Add Post</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    @if($category->description)
        <div class="card border-0 shadow-sm mb-4"><div class="card-body text-muted">{{ $category->description }}</div></div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Posts in this category</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <tbody>
                    @forelse($posts as $post)
                        @php($badge = $post->statusBadge())
                        <tr>
                            <td><a href="{{ route('admin.blog-posts.edit', $post) }}" class="text-dark fw-semibold text-decoration-none">{{ $post->title }}</a></td>
                            <td><span class="badge text-bg-{{ $badge['color'] }}">{{ $badge['label'] }}</span></td>
                            <td class="small text-muted text-end">{{ $post->localPublishedAt()?->format('M d, Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-center py-4 text-muted">No posts in this category yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$posts" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
