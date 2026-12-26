@extends('admin.layouts.app')

@section('title', $contactMessage->reference_number)

@section('content')
    <x-admin.page-header :title="$contactMessage->reference_number" description="Contact Us message details and status management.">
        <x-slot:actions>
            <a class="btn btn-light border" href="{{ route('admin.contact-messages.index') }}">Back to Contact Messages</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Message Details</div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small">Inquiry Type</div>
                        <div class="fw-semibold">{{ $contactMessage->inquiryTypeLabel() }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Subject</div>
                        <div>{{ $contactMessage->subject }}</div>
                    </div>
                    <div>
                        <div class="text-muted small">Message</div>
                        <div class="text-muted" style="white-space:pre-wrap;line-height:1.7">{{ $contactMessage->message }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Contact Information</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9">{{ $contactMessage->name }}</dd>
                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a></dd>
                        <dt class="col-sm-3">Phone</dt>
                        <dd class="col-sm-9"><a href="tel:{{ $contactMessage->phone }}">{{ $contactMessage->phone }}</a></dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Status</div>
                <div class="card-body">
                    @php $status = $contactMessage->status; @endphp
                    <p class="mb-3"><span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span></p>
                    <p class="text-muted small mb-3">Submitted {{ $contactMessage->created_at->timezone(config('app.display_timezone'))->format('M d, Y H:i') }}</p>

                    @can('update', $contactMessage)
                        <form method="POST" action="{{ route('admin.contact-messages.update-status', $contactMessage) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach($statuses as $option)
                                        <option value="{{ $option->value }}" @selected($contactMessage->status === $option)>{{ $option->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn btn-primary w-100">Save Status</button>
                        </form>
                    @endcan
                </div>
            </div>
            @include('admin.partials.case-workflow', ['case' => $contactMessage, 'type' => 'contact-messages'])
        </div>
    </div>
@endsection
