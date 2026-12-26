@extends('admin.layouts.app')

@section('title', $sampleRequest->request_number)

@section('content')
    <x-admin.page-header :title="$sampleRequest->request_number" description="Sample order request details and fulfilment status.">
        <x-slot:actions>
            <a class="btn btn-light border" href="{{ route('admin.sample-requests.index') }}">Back to Sample Requests</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Sample Request</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small">Product</div>
                            <div class="fw-semibold">{{ $sampleRequest->productLabel() }}@if($sampleRequest->productIsDeleted()) <span class="badge text-bg-secondary">Deleted item</span>@endif</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">Manufacturer</div>
                            <div>{{ $sampleRequest->manufacturer?->company_name }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Quantity</div>
                            <div class="fw-semibold">{{ $sampleRequest->quantity }}</div>
                        </div>
                        <div class="col-md-8">
                            <div class="text-muted small">Shipping Address</div>
                            <div style="white-space:pre-wrap">{{ $sampleRequest->shipping_address }}</div>
                        </div>
                        @if($sampleRequest->message)
                            <div class="col-12">
                                <div class="text-muted small">Notes</div>
                                <div class="text-muted" style="white-space:pre-wrap">{{ $sampleRequest->message }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Contact Information</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9">{{ $sampleRequest->contact_name }}</dd>
                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><a href="mailto:{{ $sampleRequest->contact_email }}">{{ $sampleRequest->contact_email }}</a></dd>
                        <dt class="col-sm-3">Phone</dt>
                        <dd class="col-sm-9">{{ $sampleRequest->contact_phone }}</dd>
                        @if($sampleRequest->buyer)
                            <dt class="col-sm-3">Linked Buyer</dt>
                            <dd class="col-sm-9">
                                <a href="{{ route('admin.buyers.show', $sampleRequest->buyer) }}">{{ $sampleRequest->buyer->company_name }}</a>
                            </dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Status</div>
                <div class="card-body">
                    @php $status = $sampleRequest->status; @endphp
                    <p class="mb-3"><span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span></p>
                    <p class="text-muted small mb-3">Submitted {{ $sampleRequest->created_at->timezone(config('app.display_timezone'))->format('M d, Y H:i') }}</p>

                    @if($sampleRequest->rejection_reason)
                        <div class="alert alert-warning small">{{ $sampleRequest->rejection_reason }}</div>
                    @endif

                    @can('update', $sampleRequest)
                        <form method="POST" action="{{ route('admin.sample-requests.update-status', $sampleRequest) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach($statuses as $option)
                                        <option value="{{ $option->value }}" @selected($sampleRequest->status === $option)>{{ $option->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rejection Reason</label>
                                <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Required when rejecting">{{ old('rejection_reason', $sampleRequest->rejection_reason) }}</textarea>
                            </div>
                            <button class="btn btn-primary w-100">Save Status</button>
                        </form>
                    @endcan
                </div>
            </div>
            @include('admin.partials.case-workflow', ['case' => $sampleRequest, 'type' => 'sample-requests'])
        </div>
    </div>
@endsection
