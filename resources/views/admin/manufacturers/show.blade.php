@extends('admin.layouts.app')

@section('title', $manufacturer->company_name)

@section('content')
    <x-admin.page-header :title="$manufacturer->company_name" description="Manufacturer profile, documents, products, and activity.">
        <x-slot:actions>
            @can('update', $manufacturer)
                <a class="btn btn-outline-primary" href="{{ route('admin.manufacturers.edit', $manufacturer) }}">Edit</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-4 flex-wrap">
            @if($manufacturer->brandLogoUrl())
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $manufacturer->brandLogoUrl() }}" alt="{{ $manufacturer->brand_name }} brand logo" class="rounded border" style="width:80px;height:80px;object-fit:cover">
                    <div><div class="fw-semibold">{{ $manufacturer->brand_name ?: $manufacturer->company_name }}</div><div class="small text-muted">Brand logo</div></div>
                </div>
            @endif
            @if($manufacturer->companyLogoUrl())
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $manufacturer->companyLogoUrl() }}" alt="{{ $manufacturer->company_name }} logo" class="rounded border" style="width:80px;height:80px;object-fit:cover">
                    <div><div class="fw-semibold">{{ $manufacturer->company_name }}</div><div class="small text-muted">Company logo</div></div>
                </div>
            @endif
            @unless($manufacturer->hasCustomLogo())
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ \App\Models\Manufacturer::defaultLogoUrl() }}" alt="Default SBC logo" class="rounded border bg-white" style="width:80px;height:80px;object-fit:contain;padding:8px">
                    <div><div class="fw-semibold">{{ $manufacturer->brand_name ?: $manufacturer->company_name }}</div><div class="small text-muted">No logo uploaded — the default SBC logo is shown on the marketplace.</div></div>
                </div>
            @endunless
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Status</div>
                    @php $status = $manufacturer->approval_status; @endphp
                    <div class="fs-5 fw-semibold">{{ $status instanceof \App\Enums\ManufacturerApprovalStatus ? $status->label() : str($status)->headline() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Products</div>
                    <div class="fs-5 fw-semibold">{{ $manufacturer->products->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Documents</div>
                    <div class="fs-5 fw-semibold">{{ $manufacturer->documents->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Registered</div>
                    <div class="fs-5 fw-semibold">{{ $manufacturer->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    @can('update', $manufacturer)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Update Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.manufacturers.update-status', $manufacturer) }}" class="row g-3 align-items-end">
                    @csrf @method('PATCH')
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="approval_status" class="form-select" required>
                            @foreach($statuses as $statusOption)
                                <option value="{{ $statusOption->value }}" @selected($manufacturer->approval_status === $statusOption)>{{ $statusOption->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Remarks</label>
                        <input type="text" name="remarks" class="form-control" placeholder="Optional remarks for status history">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Update</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan

    <div class="row g-4">
        <div class="col-lg-8">
            <x-admin.form-card title="Profile">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Contact Person</dt>
                    <dd class="col-sm-8">{{ $manufacturer->contact_person_name }} @if($manufacturer->contact_person_designation)<span class="text-muted">({{ $manufacturer->contact_person_designation }})</span>@endif</dd>
                    <dt class="col-sm-4">Linked User</dt>
                    <dd class="col-sm-8">{{ $manufacturer->user?->name }} — {{ $manufacturer->user?->email }}</dd>
                    <dt class="col-sm-4">Email / Phone</dt>
                    <dd class="col-sm-8">{{ $manufacturer->email }} · {{ $manufacturer->phone }}</dd>
                    <dt class="col-sm-4">Alternate / WhatsApp</dt>
                    <dd class="col-sm-8">{{ $manufacturer->alternate_phone ?: '—' }} / {{ $manufacturer->whatsapp_number ?: '—' }}</dd>
                    <dt class="col-sm-4">Brand</dt>
                    <dd class="col-sm-8">{{ $manufacturer->brand_name ?: '—' }}</dd>
                    <dt class="col-sm-4">Website</dt>
                    <dd class="col-sm-8">@if($manufacturer->website)<a href="{{ $manufacturer->website }}" target="_blank">{{ $manufacturer->website }}</a>@else — @endif</dd>
                    <dt class="col-sm-4">Business Type</dt>
                    <dd class="col-sm-8">{{ $manufacturer->business_type ?: '—' }}</dd>
                    <dt class="col-sm-4">GST / PAN</dt>
                    <dd class="col-sm-8">{{ $manufacturer->gst_number ?: '—' }} / {{ $manufacturer->pan_number ?: '—' }}</dd>
                    <dt class="col-sm-4">Aadhar</dt>
                    <dd class="col-sm-8">{{ $manufacturer->aadhar_number ?: '—' }}</dd>
                    <dt class="col-sm-4">Trademark / MSME</dt>
                    <dd class="col-sm-8">{{ $manufacturer->trademark_certificate_number ?: '—' }} / {{ $manufacturer->msme_registration_number ?: '—' }}</dd>
                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8">{{ $manufacturer->business_description ?: '—' }}</dd>
                </dl>
            </x-admin.form-card>

            <x-admin.form-card title="Manufacturing Operations">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nature of Products</dt>
                    <dd class="col-sm-8">{{ $manufacturer->nature_of_products ?: '—' }}</dd>
                    <dt class="col-sm-4">Manufacturing Location</dt>
                    <dd class="col-sm-8">{{ $manufacturer->manufacturing_location ?: '—' }}</dd>
                    <dt class="col-sm-4">Product Customizable</dt>
                    <dd class="col-sm-8">{{ $manufacturer->is_product_customizable ? 'Yes' : 'No' }}</dd>
                    <dt class="col-sm-4">Other Platforms</dt>
                    <dd class="col-sm-8">{{ $manufacturer->selling_on_other_platforms ? 'Yes' : 'No' }}</dd>
                    <dt class="col-sm-4">Established / Employees</dt>
                    <dd class="col-sm-8">{{ $manufacturer->established_year ?: '—' }} / {{ $manufacturer->employee_count ?: '—' }}</dd>
                </dl>
            </x-admin.form-card>

            <x-admin.form-card title="Addresses">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Registered Address</h6>
                        @if($manufacturer->registeredAddress)
                            <p class="mb-0 small">
                                {{ $manufacturer->registeredAddress->address_line_1 }}<br>
                                @if($manufacturer->registeredAddress->address_line_2){{ $manufacturer->registeredAddress->address_line_2 }}<br>@endif
                                {{ $manufacturer->registeredAddress->city }}, {{ $manufacturer->registeredAddress->state }} {{ $manufacturer->registeredAddress->postal_code }}<br>
                                {{ $manufacturer->registeredAddress->country }}
                            </p>
                        @else
                            <p class="text-muted mb-0">Not provided.</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Factory Address</h6>
                        @if($manufacturer->factoryAddress)
                            <p class="mb-0 small">
                                {{ $manufacturer->factoryAddress->address_line_1 }}<br>
                                @if($manufacturer->factoryAddress->address_line_2){{ $manufacturer->factoryAddress->address_line_2 }}<br>@endif
                                {{ $manufacturer->factoryAddress->city }}, {{ $manufacturer->factoryAddress->state }} {{ $manufacturer->factoryAddress->postal_code }}<br>
                                {{ $manufacturer->factoryAddress->country }}
                            </p>
                        @else
                            <p class="text-muted mb-0">Not provided.</p>
                        @endif
                    </div>
                </div>
            </x-admin.form-card>

            <x-admin.form-card title="Documents">
                @if($manufacturer->documents->isEmpty())
                    <p class="text-muted mb-0">No documents uploaded.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Type</th><th>File</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                                @foreach($manufacturer->documents as $document)
                                    <tr>
                                        <td>{{ str($document->document_type)->replace('_', ' ')->headline() }}</td>
                                        <td>{{ $document->original_file_name }}</td>
                                        <td><span class="badge text-bg-light border">{{ str($document->verification_status)->headline() }}</span></td>
                                        <td class="text-end"><a href="{{ storage_public_url($document->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.form-card>

            <x-admin.form-card title="Products">
                @if($manufacturer->products->isEmpty())
                    <p class="text-muted mb-0">No products linked yet.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($manufacturer->products as $product)
                                    <tr>
                                        <td><a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a></td>
                                        <td>{{ $product->sku }}</td>
                                        <td>{{ $product->category?->name }}</td>
                                        <td>{{ $product->status instanceof \App\Enums\ProductStatus ? $product->status->label() : str($product->status)->replace('_', ' ')->headline() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.form-card>
        </div>

        <div class="col-lg-4">
            @if($manufacturer->socialLinks->isNotEmpty())
                <x-admin.form-card title="Social Links">
                    <ul class="list-unstyled mb-0">
                        @foreach($manufacturer->socialLinks as $link)
                            <li class="mb-2"><strong>{{ $link->platform }}:</strong> <a href="{{ $link->url }}" target="_blank">{{ $link->url }}</a></li>
                        @endforeach
                    </ul>
                </x-admin.form-card>
            @endif

            <x-admin.form-card title="Status History">
                @if($manufacturer->verifications->isEmpty())
                    <p class="text-muted mb-0">No status changes recorded.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($manufacturer->verifications as $verification)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold">{{ $verification->actionLabel() }}</div>
                                <div class="small text-muted">{{ $verification->created_at->format('M d, Y H:i') }} · {{ $verification->performer?->name ?? 'System' }}</div>
                                @if($verification->remarks)<div class="small mt-1">{{ $verification->remarks }}</div>@endif
                            </li>
                        @endforeach
                    </ul>
                @endif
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
