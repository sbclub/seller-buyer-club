@extends('admin.layouts.app')

@section('title', 'Manufacturers')

@section('content')
    <x-admin.page-header title="Manufacturers" description="Manage supplier profiles, documents, and approval status.">
        <x-slot:actions>
            @can('create', \App\Models\Manufacturer::class)
                <a class="btn btn-primary" href="{{ route('admin.manufacturers.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Add Manufacturer
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.filter-bar searchPlaceholder="Search company, contact, email, GST, PAN...">
        <x-slot:filters>
            <div class="col-md-2">
                <input type="text" name="company_name" class="form-control form-control-sm" placeholder="Company name" value="{{ $filters['company_name'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <select name="approval_status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['approval_status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="created_from" class="form-control form-control-sm" value="{{ $filters['created_from'] ?? '' }}" title="Created from">
            </div>
            <div class="col-md-2">
                <input type="date" name="created_to" class="form-control form-control-sm" value="{{ $filters['created_to'] ?? '' }}" title="Created to">
            </div>
            <div class="col-md-2">
                <select name="sort_by" class="form-select form-select-sm">
                    <option value="created_at" @selected(($filters['sort_by'] ?? 'created_at') === 'created_at')>Sort: Created</option>
                    <option value="company_name" @selected(($filters['sort_by'] ?? '') === 'company_name')>Sort: Company</option>
                    <option value="contact_person_name" @selected(($filters['sort_by'] ?? '') === 'contact_person_name')>Sort: Contact</option>
                    <option value="approval_status" @selected(($filters['sort_by'] ?? '') === 'approval_status')>Sort: Status</option>
                </select>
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
                        <th>Company</th>
                        <th>Contact</th>
                        <th>Business</th>
                        <th>GST / PAN</th>
                        <th>Products</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($manufacturers as $manufacturer)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($manufacturer->logoUrl())
                                        <img src="{{ $manufacturer->logoUrl() }}" alt="" class="rounded border" style="width:40px;height:40px;object-fit:cover">
                                    @else
                                        <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted fw-bold" style="width:40px;height:40px;font-size:0.75rem">
                                            {{ strtoupper(substr($manufacturer->company_name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $manufacturer->company_name }}</strong>
                                        <div class="small text-muted">{{ $manufacturer->company_slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ $manufacturer->contact_person_name }}
                                <div class="small text-muted">{{ $manufacturer->email }} · {{ $manufacturer->phone }}</div>
                            </td>
                            <td>{{ $manufacturer->business_type ?: '—' }}</td>
                            <td class="small">
                                <div>{{ $manufacturer->gst_number ?: '—' }}</div>
                                <div class="text-muted">{{ $manufacturer->pan_number ?: '—' }}</div>
                            </td>
                            <td>{{ $manufacturer->products_count }}</td>
                            <td>{{ $manufacturer->created_at->format('M d, Y') }}</td>
                            <td>
                                @php $status = $manufacturer->approval_status; @endphp
                                <span @class([
                                    'badge',
                                    'text-bg-success' => $status === \App\Enums\ManufacturerApprovalStatus::Approved,
                                    'text-bg-danger' => $status === \App\Enums\ManufacturerApprovalStatus::Rejected,
                                    'text-bg-warning' => in_array($status, [\App\Enums\ManufacturerApprovalStatus::Pending, \App\Enums\ManufacturerApprovalStatus::UnderReview], true),
                                    'text-bg-secondary' => $status === \App\Enums\ManufacturerApprovalStatus::Suspended,
                                ])>{{ $status instanceof \App\Enums\ManufacturerApprovalStatus ? $status->label() : str($status)->headline() }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.manufacturers.show', $manufacturer) }}">View</a>
                                @can('update', $manufacturer)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.manufacturers.edit', $manufacturer) }}">Edit</a>
                                @endcan
                                @can('delete', $manufacturer)
                                    <form class="d-inline" method="POST" action="{{ route('admin.manufacturers.destroy', $manufacturer) }}" onsubmit="return confirm('Delete this manufacturer?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No manufacturers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$manufacturers" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
