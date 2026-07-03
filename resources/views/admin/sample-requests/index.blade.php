@extends('admin.layouts.app')

@section('title', 'Sample Requests')

@section('content')
    <x-admin.page-header title="Sample Requests" description="Sample product orders submitted from product detail pages." />

    <x-admin.filter-bar searchPlaceholder="Search request #, contact, product...">
        <x-slot:filters>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Any Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort_dir" class="form-select form-select-sm">
                    <option value="desc" @selected(($filters['sort_dir'] ?? 'desc') === 'desc')>Newest first</option>
                    <option value="asc" @selected(($filters['sort_dir'] ?? '') === 'asc')>Oldest first</option>
                </select>
            </div>
        </x-slot>
    </x-admin.filter-bar>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Request</th>
                        <th>Product</th>
                        <th>Contact</th>
                        <th>Qty</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sampleRequests as $sampleRequest)
                        <tr>
                            <td class="fw-semibold">{{ $sampleRequest->request_number }}</td>
                            <td>
                                <div class="fw-medium">{{ $sampleRequest->product?->name }}</div>
                                <div class="text-muted small">{{ $sampleRequest->manufacturer?->company_name }}</div>
                            </td>
                            <td>
                                <div>{{ $sampleRequest->contact_name }}</div>
                                <div class="text-muted small">{{ $sampleRequest->contact_email }}</div>
                            </td>
                            <td>{{ $sampleRequest->quantity }}</td>
                            <td>
                                @php $status = $sampleRequest->status; @endphp
                                <span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
                            </td>
                            <td class="text-muted small">{{ $sampleRequest->created_at->format('M d, Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.sample-requests.show', $sampleRequest) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">No sample requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sampleRequests->hasPages())
            <x-pagination.footer :paginator="$sampleRequests" class="card-footer bg-white border-top px-3 py-3" />
        @endif
    </div>
@endsection
