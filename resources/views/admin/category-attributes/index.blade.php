@extends('admin.layouts.app')

@section('title', 'Category Attributes')

@section('content')
    <x-admin.page-header title="Category Attributes" description="Define dynamic product fields and selectable values by category.">
        <x-slot:actions>
            @can('create', \App\Models\CategoryAttribute::class)
                <a class="btn btn-primary" href="{{ route('admin.category-attributes.create', $category ? ['category_id' => $category->id] : []) }}">
                    <i class="bi bi-plus-lg me-1"></i> Add Attribute
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    @if($category)
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <span>Showing attributes for category: <strong>{{ $category->name }}</strong></span>
            <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-outline-primary">View Category</a>
        </div>
    @endif

    <x-admin.filter-bar searchPlaceholder="Search attribute name or slug...">
        <x-slot:filters>
            <div class="col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categoryOptions as $option)
                        <option value="{{ $option['id'] }}" @selected(($filters['category_id'] ?? '') === $option['id'])>
                            {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="input_type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    @foreach($inputTypes as $type)
                        <option value="{{ $type->value }}" @selected(($filters['input_type'] ?? '') === $type->value)>{{ $type->label() }}</option>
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
                <select name="is_required" class="form-select form-select-sm">
                    <option value="">Required?</option>
                    <option value="1" @selected(($filters['is_required'] ?? '') === '1')>Required</option>
                    <option value="0" @selected(($filters['is_required'] ?? '') === '0')>Optional</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort_by" class="form-select form-select-sm">
                    <option value="sort_order" @selected(($filters['sort_by'] ?? 'sort_order') === 'sort_order')>Sort: Order</option>
                    <option value="name" @selected(($filters['sort_by'] ?? '') === 'name')>Sort: Name</option>
                    <option value="created_at" @selected(($filters['sort_by'] ?? '') === 'created_at')>Sort: Created</option>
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
                        <th>Category</th>
                        <th>Input Type</th>
                        <th>Options</th>
                        <th>Order</th>
                        <th>Flags</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attributes as $attribute)
                        <tr>
                            <td>
                                <strong>{{ $attribute->name }}</strong>@if($attribute->unit) <span class="text-muted">({{ $attribute->unit }})</span>@endif

                                <div class="small text-muted"><code>{{ $attribute->slug }}</code></div>
                            </td>
                            <td>
                                <a href="{{ route('admin.categories.show', $attribute->category) }}">{{ $attribute->category->name }}</a>
                            </td>
                            <td>{{ $attribute->input_type instanceof \App\Enums\AttributeInputType ? $attribute->input_type->label() : str($attribute->input_type)->headline() }}</td>
                            <td>{{ $attribute->options_count }}</td>
                            <td>{{ $attribute->sort_order }}</td>
                            <td>
                                @if($attribute->is_required)<span class="badge text-bg-danger">Required</span>@endif
                                @if($attribute->is_filterable)<span class="badge text-bg-info">Filter</span>@endif
                                @if($attribute->is_variant)<span class="badge text-bg-warning">Variant</span>@endif
                                @if(! $attribute->category->parent_id && $attribute->applies_to_children)<span class="badge text-bg-light border">Subcategories</span>@endif
                            </td>
                            <td>
                                <span @class(['badge', 'text-bg-success' => $attribute->is_active, 'text-bg-secondary' => ! $attribute->is_active])>
                                    {{ $attribute->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.category-attributes.show', $attribute) }}">View</a>
                                @can('update', $attribute)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.category-attributes.edit', $attribute) }}">Edit</a>
                                @endcan
                                @can('delete', $attribute)
                                    <form class="d-inline" method="POST" action="{{ route('admin.category-attributes.destroy', $attribute) }}" onsubmit="return confirm('Delete this attribute?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No attributes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$attributes" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
