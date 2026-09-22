@extends('admin.layouts.app')

@section('title', $returnRequest->reference_number)

@section('content')
    <x-admin.page-header :title="$returnRequest->reference_number" description="Return / exchange request details and status management.">
        <x-slot:actions>
            <a class="btn btn-light border" href="{{ route('admin.return-requests.index') }}">Back to Return Requests</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Request Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small">Order ID</div>
                        <div class="fw-semibold">{{ $returnRequest->order_id }}</div>
                    </div>
                    <div>
                        <div class="text-muted small">Reason for Return / Exchange</div>
                        <div class="text-muted" style="white-space:pre-wrap;line-height:1.7">{{ $returnRequest->reason }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Contact Information</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9">{{ $returnRequest->name }}</dd>
                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><a href="mailto:{{ $returnRequest->email }}">{{ $returnRequest->email }}</a></dd>
                        <dt class="col-sm-3">Phone</dt>
                        <dd class="col-sm-9"><a href="tel:{{ $returnRequest->phone }}">{{ $returnRequest->phone }}</a></dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Status</div>
                <div class="card-body">
                    @php $status = $returnRequest->status; @endphp
                    <p class="mb-3"><span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span></p>
                    <p class="text-muted small mb-3">Submitted {{ $returnRequest->created_at->format('M d, Y H:i') }}</p>

                    @can('update', $returnRequest)
                        <form method="POST" action="{{ route('admin.return-requests.update-status', $returnRequest) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach($statuses as $option)
                                        <option value="{{ $option->value }}" @selected($returnRequest->status === $option)>{{ $option->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn btn-primary w-100">Save Status</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
@endsection
