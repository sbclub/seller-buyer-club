@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
    <x-admin.page-header title="Products" description="Manage marketplace listings, pricing, media, and inventory.">
        <x-slot:actions>
            @can('create', \App\Models\Product::class)
                <a class="btn btn-primary" href="{{ route('admin.products.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Add Product
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.filter-bar searchPlaceholder="Search name, SKU, brand...">
        <x-slot:filters>
            <div class="col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="manufacturer_id" class="form-select form-select-sm">
                    <option value="">All Manufacturers</option>
                    @foreach($manufacturers as $manufacturer)
                        <option value="{{ $manufacturer->id }}" @selected(($filters['manufacturer_id'] ?? '') === $manufacturer->id)>{{ $manufacturer->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" min="0" name="min_price" class="form-control form-control-sm" placeholder="Min price" value="{{ $filters['min_price'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" min="0" name="max_price" class="form-control form-control-sm" placeholder="Max price" value="{{ $filters['max_price'] ?? '' }}">
            </div>
            <div class="col-md-1">
                <select name="sort_dir" class="form-select form-select-sm">
                    <option value="desc" @selected(($filters['sort_dir'] ?? 'desc') === 'desc')>Desc</option>
                    <option value="asc" @selected(($filters['sort_dir'] ?? '') === 'asc')>Asc</option>
                </select>
            </div>
        </x-slot>
    </x-admin.filter-bar>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Manufacturer</th>
                        <th>Price / MOQ</th>
                        <th>Inventory</th>
                        <th>Media</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="small text-muted">SKU: {{ $product->sku }}</div>
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td>{{ $product->manufacturer?->company_name ?? '—' }}</td>
                            <td>{{ $product->priceLabel() }}<div class="small text-muted">MOQ {{ $product->moqLabel() }}</div></td>
                            <td>{{ $product->stockStatusLabel() }}@if($product->inventory?->stock_quantity !== null)<div class="small text-muted">{{ number_format($product->inventory->stock_quantity) }} units</div>@endif</td>
                            <td>{{ $product->images_count + ($product->primary_image ? 1 : 0) }}</td>
                            <td>
                                @php $status = $product->status; @endphp
                                <span @class([
                                    'badge',
                                    'text-bg-success' => $status === \App\Enums\ProductStatus::Approved,
                                    'text-bg-danger' => $status === \App\Enums\ProductStatus::Rejected,
                                    'text-bg-warning' => in_array($status, [\App\Enums\ProductStatus::Draft, \App\Enums\ProductStatus::PendingApproval], true),
                                    'text-bg-secondary' => $status === \App\Enums\ProductStatus::Archived,
                                ])>{{ $status instanceof \App\Enums\ProductStatus ? $status->label() : str($status)->headline() }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.products.show', $product) }}">View</a>
                                @can('update', $product)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                @endcan
                                @can('delete', $product)
                                    <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$products" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
