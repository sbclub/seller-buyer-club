@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
    <x-admin.page-header title="Categories" description="Manage the unlimited product category hierarchy.">
        <x-slot:actions>
            @can('create', \App\Models\Category::class)
                <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Add Category
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.filter-bar searchPlaceholder="Search name, slug, description...">
        <x-slot:filters>
            <div class="col-md-2">
                <select name="parent_id" class="form-select form-select-sm">
                    <option value="">All Parents</option>
                    <option value="root" @selected(($filters['parent_id'] ?? '') === 'root')>Top Level Only</option>
                    @foreach($parentOptions as $option)
                        <option value="{{ $option['id'] }}" @selected(($filters['parent_id'] ?? '') === $option['id'])>
                            {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="is_active" class="form-select form-select-sm">
                    <option value="">Any Status</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Active</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="created_from" class="form-control form-control-sm" value="{{ $filters['created_from'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="created_to" class="form-control form-control-sm" value="{{ $filters['created_to'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <select name="sort_by" class="form-select form-select-sm">
                    <option value="sort_order" @selected(($filters['sort_by'] ?? 'sort_order') === 'sort_order')>Sort: Order</option>
                    <option value="name" @selected(($filters['sort_by'] ?? '') === 'name')>Sort: Name</option>
                    <option value="created_at" @selected(($filters['sort_by'] ?? '') === 'created_at')>Sort: Created</option>
                    <option value="is_active" @selected(($filters['sort_by'] ?? '') === 'is_active')>Sort: Status</option>
                </select>
            </div>
            <div class="col-md-1">
                <select name="sort_dir" class="form-select form-select-sm">
                    <option value="asc" @selected(($filters['sort_dir'] ?? 'asc') === 'asc')>Asc</option>
                    <option value="desc" @selected(($filters['sort_dir'] ?? '') === 'desc')>Desc</option>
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
                        <th>Parent</th>
                        <th>Children</th>
                        <th title="Approved products guests can open, subcategories included">On the site</th>
                        <th title="Every product saved in this category, whatever its status">All products</th>
                        <th>Order</th>
                        <th>Created</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ $category->parent?->name ?: 'Top level' }}</td>
                            <td>{{ $category->children_count }}</td>
                            <td>{{ $publicCounts[$category->id] ?? 0 }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>{{ $category->created_at->format('M d, Y') }}</td>
                            <td>
                                <span @class([
                                    'badge',
                                    'text-bg-success' => $category->is_active,
                                    'text-bg-secondary' => ! $category->is_active,
                                ])>{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.categories.show', $category) }}">View</a>
                                @can('update', $category)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                @endcan
                                @can('delete', $category)
                                    <form class="d-inline" method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$categories" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
