@extends('admin.layouts.app')

@section('title', $product->name)

@section('content')
    <x-admin.page-header :title="$product->name" :description="'SKU: ' . $product->sku">
        <x-slot:actions>
            @if($product->isPubliclyVisible())
                <a class="btn btn-light border" href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener">View on website</a>
            @endif
            @can('update', $product)
                @if($product->status === \App\Enums\ProductStatus::Approved)
                    <form method="POST" action="{{ route('admin.products.update-status', $product) }}" onsubmit="return confirm('Take this product off the marketplace?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="draft">
                        <button class="btn btn-outline-danger">Unpublish</button>
                    </form>
                @endif
                <a class="btn btn-primary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    @if($product->isPubliclyVisible())
        <div class="alert alert-success">Visible on the marketplace.</div>
    @else
        <div class="alert alert-info">
            Private: guests cannot see this product.
            @if($publicationIssues !== [])
                <div class="mt-2 fw-semibold">Before it can be published:</div>
                <ul class="mb-0">@foreach($publicationIssues as $issue)<li>{{ $issue }}</li>@endforeach</ul>
            @endif
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Status</div><div class="fw-semibold">{{ $product->status->label() }}</div></div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Price</div><div class="fw-semibold">{{ $product->priceLabel() }}</div></div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">MOQ</div><div class="fw-semibold">{{ $product->moqLabel() }}</div></div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Stock</div><div class="fw-semibold">{{ $product->stockStatusLabel() }}</div></div></div>
        </div>
    </div>

    @can('update', $product)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white"><h5 class="mb-0">Update Status</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.products.update-status', $product) }}" class="row g-3 align-items-end">
                    @csrf @method('PATCH')
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}" @selected($product->status === $status)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Remarks</label>
                        <input type="text" name="remarks" class="form-control" placeholder="Required when rejecting">
                    </div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Update</button></div>
                </form>
            </div>
        </div>
    @endcan

    <div class="row g-4">
        <div class="col-lg-8">
            <x-admin.form-card title="Product Information">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Category</dt><dd class="col-sm-9">@if($product->category)<a href="{{ route('admin.categories.show', $product->category) }}">{{ $product->category->getBreadcrumbPath() }}</a>@else — @endif</dd>
                    <dt class="col-sm-3">Supplier</dt><dd class="col-sm-9">@if($product->manufacturer)<a href="{{ route('admin.manufacturers.show', $product->manufacturer) }}">{{ $product->manufacturer->company_name }}</a> <span class="text-muted">({{ $product->manufacturer->approval_status->label() }})</span>@else — @endif</dd>
                    <dt class="col-sm-3">Brand</dt><dd class="col-sm-9">{{ $product->brand ?: '—' }}</dd>
                    <dt class="col-sm-3">Short Description</dt><dd class="col-sm-9">{{ $product->short_description ?: '—' }}</dd>
                    <dt class="col-sm-3">Description</dt><dd class="col-sm-9">{{ $product->description ?: '—' }}</dd>
                    @if($product->special_offer)
                        <dt class="col-sm-3">Special Offer</dt><dd class="col-sm-9">{{ $product->special_offer }}</dd>
                    @endif
                </dl>
            </x-admin.form-card>

            <x-admin.form-card title="Volume pricing">
                @if($product->pricingTiers->isEmpty())
                    <p class="text-muted mb-0">No volume prices. The base price applies to every quantity.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Quantity</th><th>Price (₹)</th></tr></thead>
                            <tbody>
                                @foreach($product->pricingTiers as $tier)
                                    <tr>
                                        <td>{{ $tier->min_quantity }}@if($tier->max_quantity) – {{ $tier->max_quantity }}@else+@endif</td>
                                        <td>₹{{ number_format((float) $tier->price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.form-card>

            <x-admin.form-card title="Specifications">
                @if($product->attributeValues->isEmpty())
                    <p class="text-muted mb-0">No specifications saved yet.</p>
                @else
                    <dl class="row mb-0">
                        @foreach($product->attributeValues as $attributeValue)
                            <dt class="col-sm-4">{{ $attributeValue->attribute?->name ?? 'Removed attribute' }}</dt>
                            <dd class="col-sm-8">{{ $attributeValue->displayValue() }}</dd>
                        @endforeach
                    </dl>
                @endif
            </x-admin.form-card>

            @if($relatedProducts->isNotEmpty())
                <x-admin.form-card title="Related Products">
                    <div class="row g-3">
                        @foreach($relatedProducts as $related)
                            <div class="col-md-4">
                                <div class="border rounded p-2 h-100">
                                    <div class="fw-semibold"><a href="{{ route('admin.products.show', $related) }}">{{ $related->name }}</a></div>
                                    <div class="small text-muted">{{ $related->manufacturer?->company_name }}</div>
                                    <div class="small">{{ $related->priceLabel() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-admin.form-card>
            @endif
        </div>

        <div class="col-lg-4">
            <x-admin.form-card title="Media">
                @if($product->primary_image)
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Primary Image</div>
                        <img src="{{ storage_public_url($product->primary_image) }}" class="img-fluid rounded border" alt="{{ $product->name }}">
                    </div>
                @endif
                @if($product->images->isNotEmpty())
                    <div class="small text-muted mb-1">Gallery</div>
                    <div class="row g-2">
                        @foreach($product->images as $image)
                            <div class="col-4">
                                <img src="{{ storage_public_url($image->thumbnail_path ?: $image->image_path) }}" class="img-fluid rounded border" alt="Gallery">
                            </div>
                        @endforeach
                    </div>
                @endif
                @if($product->videos->isNotEmpty())
                    <hr>
                    <div class="small text-muted mb-1">Videos</div>
                    <ul class="list-unstyled mb-0">
                        @foreach($product->videos as $video)
                            <li class="mb-1"><a href="{{ str_starts_with($video->video_url, 'http') ? $video->video_url : asset('storage/'.$video->video_url) }}" target="_blank">{{ $video->title ?: 'View video' }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.form-card>

            <x-admin.form-card title="Inventory">
                <p class="mb-1">Quantity: <strong>{{ $product->inventory?->stock_quantity ?? 'Not confirmed' }}</strong></p>
                <p class="mb-1">Status: <strong>{{ $product->stockStatusLabel() }}</strong></p>
                <p class="mb-1">Lead Time: <strong>{{ $product->inventory?->lead_time_days === null ? 'Not confirmed' : $product->inventory->lead_time_days.' days' }}</strong></p>
                <p class="mb-0">Manufacturing: <strong>{{ $product->inventory?->manufacturing_time_days === null ? 'Not confirmed' : $product->inventory->manufacturing_time_days.' days' }}</strong></p>
            </x-admin.form-card>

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
