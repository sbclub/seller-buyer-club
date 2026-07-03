@extends('admin.layouts.app')

@section('title', 'Buyers')

@section('content')
    <x-admin.page-header title="Buyers" description="Manage buyer accounts, activity, and profiles.">
        <x-slot:actions>
            @can('create', \App\Models\Buyer::class)
                <a class="btn btn-primary" href="{{ route('admin.buyers.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Add Buyer
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-admin.stat-card title="Total Buyers" :value="number_format($stats['total'])" icon="people" color="primary" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-admin.stat-card title="Active Buyers" :value="number_format($stats['active'])" icon="person-check" color="success" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-admin.stat-card title="New This Month" :value="number_format($stats['new_this_month'])" icon="person-plus" color="info" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-admin.stat-card title="Suspended" :value="number_format($stats['suspended'])" icon="person-slash" color="danger" />
        </div>
    </div>

    <x-admin.filter-bar searchPlaceholder="Search company, contact, GST, PAN, user...">
        <x-slot:filters>
            <div class="col-md-2">
                <input type="text" name="company_name" class="form-control form-control-sm" placeholder="Company name" value="{{ $filters['company_name'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Any Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="location" class="form-control form-control-sm" placeholder="City or state" value="{{ $filters['location'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="created_from" class="form-control form-control-sm" value="{{ $filters['created_from'] ?? '' }}" title="Created from">
            </div>
            <div class="col-md-2">
                <input type="date" name="created_to" class="form-control form-control-sm" value="{{ $filters['created_to'] ?? '' }}" title="Created to">
            </div>
            <div class="col-md-1">
                <select name="sort_by" class="form-select form-select-sm">
                    <option value="created_at" @selected(($filters['sort_by'] ?? 'created_at') === 'created_at')>Created</option>
                    <option value="company_name" @selected(($filters['sort_by'] ?? '') === 'company_name')>Company</option>
                    <option value="status" @selected(($filters['sort_by'] ?? '') === 'status')>Status</option>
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
                        <th>Buyer</th>
                        <th>Company</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buyers as $buyer)
                        @php
                            $contact = $buyer->primaryContact ?? $buyer->contacts->first();
                            $address = $buyer->billingAddress ?? $buyer->addresses->first();
                            $initials = collect(explode(' ', $contact?->name ?: $buyer->user->name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                        {{ $initials ?: 'B' }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.buyers.show', $buyer) }}" class="fw-semibold text-decoration-none">{{ $contact?->name ?? $buyer->user->name }}</a>
                                        <div class="small text-muted">{{ $buyer->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium">{{ $buyer->company_name }}</td>
                            <td class="small">
                                @if($contact)
                                    <div>{{ $contact->phone }}</div>
                                    <div class="text-muted">{{ $contact->email ?: '—' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($address)
                                    {{ collect([$address->city, $address->state])->filter()->join(', ') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $buyer->created_at->format('M d, Y') }}</td>
                            <td>
                                @php $status = $buyer->status; @endphp
                                <span @class([
                                    'badge',
                                    'text-bg-success' => $status === \App\Enums\BuyerStatus::Active,
                                    'text-bg-secondary' => $status === \App\Enums\BuyerStatus::Inactive,
                                    'text-bg-danger' => $status === \App\Enums\BuyerStatus::Suspended,
                                ])>{{ $status instanceof \App\Enums\BuyerStatus ? $status->label() : str($status)->headline() }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.buyers.show', $buyer) }}">View</a>
                                @can('update', $buyer)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.buyers.edit', $buyer) }}">Edit</a>
                                @endcan
                                @can('delete', $buyer)
                                    <form class="d-inline" method="POST" action="{{ route('admin.buyers.destroy', $buyer) }}" onsubmit="return confirm('Delete this buyer?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No buyers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination.footer :paginator="$buyers" class="card-footer bg-white border-top px-3 py-3" />
    </div>
@endsection
