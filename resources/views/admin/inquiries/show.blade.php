@extends('admin.layouts.app')

@section('title', $inquiry->inquiry_number)

@section('content')
    <x-admin.page-header :title="$inquiry->inquiry_number" description="Product inquiry details and status management.">
        <x-slot:actions>
            <a class="btn btn-light border" href="{{ route('admin.inquiries.index') }}">Back to Inquiries</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Inquiry Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small">Product</div>
                        <div class="fw-semibold">{{ $inquiry->productLabel() }}@if($inquiry->productIsDeleted()) <span class="badge text-bg-secondary">Deleted item</span>@endif</div>
                        @if($inquiry->product)<div class="text-muted small">SKU: {{ $inquiry->product->sku }}</div>@endif
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Manufacturer</div>
                        <div>{{ $inquiry->manufacturer?->company_name ?? 'Not chosen yet' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Subject</div>
                        <div>{{ $inquiry->subject }}</div>
                    </div>
                    <div>
                        <div class="text-muted small">Message</div>
                        <div class="text-muted" style="white-space:pre-wrap;line-height:1.7">{{ $inquiry->message }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Contact Information</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        @if($inquiry->company_name)
                            <dt class="col-sm-3">Company</dt>
                            <dd class="col-sm-9">{{ $inquiry->company_name }}</dd>
                        @endif
                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9">{{ $inquiry->contact_name }}</dd>
                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><a href="mailto:{{ $inquiry->contact_email }}">{{ $inquiry->contact_email }}</a></dd>
                        <dt class="col-sm-3">Phone</dt>
                        <dd class="col-sm-9">{{ $inquiry->contact_phone }}</dd>
                        @if($inquiry->buyer)
                            <dt class="col-sm-3">Linked Buyer</dt>
                            <dd class="col-sm-9">
                                <a href="{{ route('admin.buyers.show', $inquiry->buyer) }}">{{ $inquiry->buyer->company_name }}</a>
                            </dd>
                        @endif
                        @if($inquiry->quantity)
                            <dt class="col-sm-3">Quantity</dt>
                            <dd class="col-sm-9">{{ number_format($inquiry->quantity) }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Status</div>
                <div class="card-body">
                    @php $status = $inquiry->status; @endphp
                    <p class="mb-3"><span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span></p>
                    <p class="text-muted small mb-3">Submitted {{ $inquiry->created_at->timezone(config('app.display_timezone'))->format('M d, Y H:i') }}</p>

                    @can('update', $inquiry)
                        <form method="POST" action="{{ route('admin.inquiries.update-status', $inquiry) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach($statuses as $option)
                                        <option value="{{ $option->value }}" @selected($inquiry->status === $option)>{{ $option->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn btn-primary w-100">Save Status</button>
                        </form>
                    @endcan
                </div>
            </div>
            @include('admin.partials.case-workflow', ['case' => $inquiry, 'type' => 'inquiries'])
        </div>
    </div>
@endsection
