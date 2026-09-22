@extends('admin.layouts.app')

@section('title', 'Contact Messages')

@section('content')
    <x-admin.page-header title="Contact Messages" description="Messages submitted from the Contact Us page." />

    <x-admin.filter-bar searchPlaceholder="Search ref #, name, email, subject...">
        <x-slot:filters>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Any Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="inquiry_type" class="form-select form-select-sm">
                    <option value="">Any Type</option>
                    @foreach($inquiryTypes as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['inquiry_type'] ?? '') === $value)>{{ $label }}</option>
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
                        <th>Reference</th>
                        <th>Contact</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contactMessages as $contactMessage)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $contactMessage->reference_number }}</div>
                            </td>
                            <td>
                                <div>{{ $contactMessage->name }}</div>
                                <div class="text-muted small">{{ $contactMessage->email }}</div>
                                <div class="text-muted small">{{ $contactMessage->phone }}</div>
                            </td>
                            <td class="small">{{ $contactMessage->inquiryTypeLabel() }}</td>
                            <td>
                                <div class="text-truncate" style="max-width:220px">{{ $contactMessage->subject }}</div>
                            </td>
                            <td>
                                @php $status = $contactMessage->status; @endphp
                                <span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
                            </td>
                            <td class="text-muted small">{{ $contactMessage->created_at->format('M d, Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.contact-messages.show', $contactMessage) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">No contact messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($contactMessages->hasPages())
            <x-pagination.footer :paginator="$contactMessages" class="card-footer bg-white border-top px-3 py-3" />
        @endif
    </div>
@endsection
