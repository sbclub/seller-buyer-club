@extends('admin.layouts.app')

@section('title', 'Return Requests')

@section('content')
    <x-admin.page-header title="Return Requests" description="Return / exchange requests submitted from the Returns & Exchanges page." />

    <x-admin.filter-bar searchPlaceholder="Search ref #, name, email, order ID...">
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
                        <th>Reference</th>
                        <th>Contact</th>
                        <th>Order ID</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Owner</th>
                        <th>Submitted</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returnRequests as $returnRequest)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $returnRequest->reference_number }}</div>
                            </td>
                            <td>
                                <div>{{ $returnRequest->name }}</div>
                                <div class="text-muted small">{{ $returnRequest->email }}</div>
                                <div class="text-muted small">{{ $returnRequest->phone }}</div>
                            </td>
                            <td>{{ $returnRequest->order_id }}</td>
                            <td>
                                <div class="text-truncate" style="max-width:220px">{{ $returnRequest->reason }}</div>
                            </td>
                            <td>
                                @php $status = $returnRequest->status; @endphp
                                <span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
                            </td>
                            <td class="small">{{ $returnRequest->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="text-muted small">{{ $returnRequest->created_at->timezone(config('app.display_timezone'))->format('M d, Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.return-requests.show', $returnRequest) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">No return requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returnRequests->hasPages())
            <x-pagination.footer :paginator="$returnRequests" class="card-footer bg-white border-top px-3 py-3" />
        @endif
    </div>
@endsection
