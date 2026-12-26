@extends('admin.layouts.app')

@section('title', $category->name)

@section('content')
    <x-admin.breadcrumb>
        @foreach($category->getAncestors() as $ancestor)
            <li class="breadcrumb-item"><a href="{{ route('admin.categories.show', $ancestor) }}">{{ $ancestor->name }}</a></li>
        @endforeach
        <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
    </x-admin.breadcrumb>

    <x-admin.page-header :title="$category->name" :description="$category->getBreadcrumbPath()">
        <x-slot:actions>
            @can('update', $category)
                <a class="btn btn-primary" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
            @endcan
            @can('create', \App\Models\Category::class)
                <a class="btn btn-outline-primary" href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}">Add Child</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Status</div>
                    <div class="fs-5 fw-semibold">{{ $category->is_active ? 'Active' : 'Inactive' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Products on the site</div>
                    <div class="fs-5 fw-semibold">{{ $publicCounts[$category->id] ?? 0 }}</div>
                    <div class="text-muted small">{{ $category->products_count }} saved directly in this category</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Child Categories</div>
                    <div class="fs-5 fw-semibold">{{ $category->children->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Created</div>
                    <div class="fs-5 fw-semibold">{{ $category->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <x-admin.form-card title="Category Information">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Slug</dt>
                    <dd class="col-sm-9"><code>{{ $category->slug }}</code></dd>
                    <dt class="col-sm-3">Parent</dt>
                    <dd class="col-sm-9">
                        @if($category->parent)
                            <a href="{{ route('admin.categories.show', $category->parent) }}">{{ $category->parent->name }}</a>
                        @else
                            Top level
                        @endif
                    </dd>
                    <dt class="col-sm-3">Sort Order</dt>
                    <dd class="col-sm-9">{{ $category->sort_order }}</dd>
                    <dt class="col-sm-3">Description</dt>
                    <dd class="col-sm-9">{{ $category->description ?: '—' }}</dd>
                </dl>
            </x-admin.form-card>

            <x-admin.form-card title="Category Attributes">
                <p class="text-muted">Manage dynamic product fields assigned to this category.</p>
                <a href="{{ route('admin.category-attributes.index', ['category_id' => $category->id]) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-sliders me-1"></i> Manage Attributes
                </a>
                <a href="{{ route('admin.category-attributes.create', ['category_id' => $category->id]) }}" class="btn btn-primary btn-sm ms-2">
                    <i class="bi bi-plus-lg me-1"></i> Add Attribute
                </a>
            </x-admin.form-card>

            <x-admin.form-card title="Child Categories">
                @if($category->children->isEmpty())
                    <p class="text-muted mb-0">No child categories.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>On the site</th>
                                    <th>All products</th>
                                    <th>Children</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->children as $child)
                                    <tr>
                                        <td>{{ $child->name }}</td>
                                        <td><code>{{ $child->slug }}</code></td>
                                        <td>{{ $publicCounts[$child->id] ?? 0 }}</td>
                                        <td>{{ $child->products_count }}</td>
                                        <td>{{ $child->children_count }}</td>
                                        <td>{{ $child->is_active ? 'Active' : 'Inactive' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.categories.show', $child) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.form-card>
        </div>

        <div class="col-lg-4">
            @if($category->icon || $category->banner_image)
                <x-admin.form-card title="Media">
                    @if($category->icon)
                        <div class="mb-3">
                            <div class="small text-muted mb-1">Icon</div>
                            <img src="{{ asset('storage/'.$category->icon) }}" alt="Icon" class="img-thumbnail" style="max-height: 64px;">
                        </div>
                    @endif
                    @if($category->banner_image)
                        <div>
                            <div class="small text-muted mb-1">Banner</div>
                            <img src="{{ asset('storage/'.$category->banner_image) }}" alt="Banner" class="img-fluid rounded border">
                        </div>
                    @endif
                </x-admin.form-card>
            @endif

            <x-admin.form-card title="Activity Log">
                @if($activities->isEmpty())
                    <p class="text-muted mb-0">No activity recorded yet.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($activities as $activity)
                            <li class="list-group-item px-0">
                                <div class="small fw-semibold">{{ $activity->description }}</div>
                                <div class="small text-muted">{{ $activity->created_at->diffForHumans() }} · {{ $activity->causer?->name ?? 'System' }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.form-card>
        </div>
    </div>
@endsection
