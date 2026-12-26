@extends('admin.layouts.app')

@section('title', 'Product Inquiries')

@section('content')
    <x-admin.page-header title="Product Inquiries" description="Buyer and guest inquiries submitted from product detail pages." />

    <x-admin.filter-bar searchPlaceholder="Search inquiry #, contact, product...">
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
                <select name="owner" class="form-select form-select-sm" aria-label="Owner">
                    <option value="">Any Owner</option>
                    <option value="none" @selected(($filters['owner'] ?? '') === 'none')>Unassigned</option>
                    <option value="me" @selected(($filters['owner'] ?? '') === 'me')>Assigned to me</option>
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
                        <th>Inquiry</th>
                        <th>Product</th>
                        <th>Contact</th>
                        <th>Manufacturer</th>
                        <th>Status</th>
                        <th>Owner</th>
                        <th>Submitted</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $inquiry->inquiry_number }}</div>
                                <div class="text-muted small text-truncate" style="max-width:220px">{{ $inquiry->subject }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $inquiry->productLabel() }}@if($inquiry->productIsDeleted()) <span class="badge text-bg-secondary">Deleted item</span>@endif</div>
                                <div class="text-muted small">{{ $inquiry->product?->sku }}</div>
                            </td>
                            <td>
                                <div>{{ $inquiry->contact_name }}</div>
                                <div class="text-muted small">{{ $inquiry->contact_email }}</div>
                                <div class="text-muted small">{{ $inquiry->contact_phone }}</div>
                            </td>
                            <td>{{ $inquiry->manufacturer?->company_name ?? '—' }}</td>
                            <td>
                                @php $status = $inquiry->status; @endphp
                                <span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
                            </td>
                            <td class="small">{{ $inquiry->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="text-muted small">{{ $inquiry->created_at->timezone(config('app.display_timezone'))->format('M d, Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">No inquiries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inquiries->hasPages())
            <x-pagination.footer :paginator="$inquiries" class="card-footer bg-white border-top px-3 py-3" />
        @endif
    </div>
@endsection
