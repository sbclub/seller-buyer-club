@extends('admin.layouts.app')

@section('title', 'Blog Categories')

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page">Categories</li>
    </x-admin.breadcrumb>

    <x-admin.page-header title="Blog Categories" description="Group articles by topic. Each visible category gets its own page on the blog.">
        <x-slot:actions>
            @can('create', \App\Models\BlogCategory::class)
                <a class="btn btn-primary" href="{{ route('admin.blog-categories.create') }}"><i class="bi bi-plus-lg me-1"></i> Add Category</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.filter-bar searchPlaceholder="Search name or slug...">
        <x-slot:filters>
            <div class="col-md-2">
                <select name="is_active" class="form-select form-select-sm" aria-label="Visibility">
                    <option value="">Any visibility</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Visible</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Hidden</option>
                </select>
            </div>
        </x-slot>
    </x-admin.filter-bar>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th class="text-end">Posts</th>
                        <th class="text-end">Order</th>
                        <th>Visibility</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><a href="{{ route('admin.blog-categories.show', $category) }}" class="fw-semibold text-dark text-decoration-none">{{ $category->name }}</a></td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td class="text-end">{{ $category->posts_count }}</td>
                            <td class="text-end">{{ $category->sort_order }}</td>
                            <td><span class="badge {{ $category->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $category->is_active ? 'Visible' : 'Hidden' }}</span></td>
                            <td class="text-end text-nowrap">
                                @if($category->is_active)
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ $category->url() }}" target="_blank" rel="noopener" title="View on website"><i class="bi bi-box-arrow-up-right"></i></a>
                                @endif
                                @can('update', $category)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.blog-categories.edit', $category) }}">Edit</a>
                                @endcan
                                @can('delete', $category)
                                    <form class="d-inline" method="POST" action="{{ route('admin.blog-categories.destroy', $category) }}" onsubmit="return confirm('Delete this blog category?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No blog categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$categories" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
