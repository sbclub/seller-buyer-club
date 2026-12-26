@extends('admin.layouts.app')

@section('title', $buyer->company_name)

@section('content')
    <x-admin.page-header :title="$buyer->company_name" description="Buyer profile, contacts, addresses, and activity.">
        <x-slot:actions>
            @can('update', $buyer)
                @if($buyer->user && $buyer->user->email_verified_at === null)
                    <form method="POST" action="{{ route('admin.buyers.invite', $buyer) }}" onsubmit="return confirm('Email an activation link to {{ e($buyer->user->email) }}?')">
                        @csrf
                        <button class="btn btn-outline-secondary">Send activation invitation</button>
                    </form>
                @endif
                <a class="btn btn-outline-primary" href="{{ route('admin.buyers.edit', $buyer) }}">Edit</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Status</div>
                    @php $status = $buyer->status; @endphp
                    <div class="fs-5 fw-semibold">{{ $status instanceof \App\Enums\BuyerStatus ? $status->label() : str($status)->headline() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Contacts</div>
                    <div class="fs-5 fw-semibold">{{ $buyer->contacts->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Addresses</div>
                    <div class="fs-5 fw-semibold">{{ $buyer->addresses->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Registered</div>
                    <div class="fs-5 fw-semibold">{{ $buyer->created_at->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    @can('update', $buyer)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Update Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.buyers.update-status', $buyer) }}" class="row g-3 align-items-end">
                    @csrf @method('PATCH')
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach($statuses as $statusOption)
                                <option value="{{ $statusOption->value }}" @selected($buyer->status === $statusOption)>{{ $statusOption->label() }}</option>
                            @endforeach
                        </select>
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
            <x-admin.form-card title="Company Profile">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Linked User</dt>
                    <dd class="col-sm-9">{{ $buyer->user ? "{$buyer->user->name} ({$buyer->user->email})" : 'Deleted account' }}</dd>
                    <dt class="col-sm-3">Business Type</dt>
                    <dd class="col-sm-9">{{ $buyer->business_type ?: '—' }}</dd>
                    <dt class="col-sm-3">GST / PAN</dt>
                    <dd class="col-sm-9">{{ $buyer->gst_number ?: '—' }} / {{ $buyer->pan_number ?: '—' }}</dd>
                    <dt class="col-sm-3">Website</dt>
                    <dd class="col-sm-9">
                        @if($buyer->website)
                            <a href="{{ $buyer->website }}" target="_blank" rel="noopener">{{ $buyer->website }}</a>
                        @else
                            —
                        @endif
                    </dd>
                    <dt class="col-sm-3">Description</dt>
                    <dd class="col-sm-9">{{ $buyer->business_description ?: '—' }}</dd>
                </dl>
            </x-admin.form-card>

            <x-admin.form-card title="Contacts" class="mt-4">
                @if($buyer->contacts->isEmpty())
                    <p class="text-muted mb-0">No contacts on file.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Primary</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($buyer->contacts as $contact)
                                    <tr>
                                        <td>{{ $contact->name }}</td>
                                        <td>{{ $contact->designation ?: '—' }}</td>
                                        <td>{{ $contact->phone }}</td>
                                        <td>{{ $contact->email ?: '—' }}</td>
                                        <td>@if($contact->is_primary)<span class="badge text-bg-primary">Primary</span>@endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.form-card>

            <x-admin.form-card title="Addresses" class="mt-4">
                @if($buyer->addresses->isEmpty())
                    <p class="text-muted mb-0">No addresses on file.</p>
                @else
                    @foreach($buyer->addresses as $address)
                        <div class="mb-3 @if(!$loop->last) border-bottom pb-3 @endif">
                            <div class="fw-semibold text-capitalize">{{ $address->type instanceof \App\Enums\BuyerAddressType ? $address->type->label() : $address->type }} Address</div>
                            <div class="text-muted small">
                                {{ collect([$address->address_line_1, $address->address_line_2, $address->city, $address->state, $address->postal_code, $address->country])->filter()->join(', ') }}
                            </div>
                        </div>
                    @endforeach
                @endif
            </x-admin.form-card>
        </div>

        <div class="col-lg-4">
            <x-admin.form-card title="Activity Log">
                @if($activities->isEmpty())
                    <p class="text-muted mb-0">No activity recorded yet.</p>
                @else
                    <ul class="list-unstyled mb-0">
                        @foreach($activities as $activity)
                            <li class="mb-3 pb-3 @if(!$loop->last) border-bottom @endif">
                                <div class="small text-muted">{{ $activity->created_at->format('M d, Y H:i') }}</div>
                                <div class="fw-medium">{{ $activity->description }}</div>
                                <div class="small text-muted">By {{ $activity->causer?->name ?? 'System' }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.form-card>
        </div>
    </div>
@endsection
