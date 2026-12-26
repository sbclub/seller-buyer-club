@extends('marketplace.layouts.app')

@section('title', 'My Account')

@section('content')
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Hello, {{ $user->name }}</h1>
                <p class="text-muted mb-0">
                    @if($user->manufacturer)
                        Supplier account · {{ $user->manufacturer->company_name }}
                    @elseif($user->buyer)
                        Buyer account · {{ $user->buyer->company_name }}
                    @else
                        {{ $user->email }}
                    @endif
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sbc-accent" href="{{ route('quote.create') }}">Request a Quote</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sbc-outline">Sign out</button></form>
            </div>
        </div>

        @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif

        @if($user->manufacturer)
            <section class="card mb-4">
                <div class="card-body">
                    <h2 class="h5">Your supplier profile</h2>
                    <p>Status: <span class="badge text-bg-light border">{{ $user->manufacturer->approval_status->label() }}</span></p>
                    @if($supplierProducts->isEmpty())
                        <p class="text-muted mb-0">No products are linked to your company yet. The SBC team adds and approves listings.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead>
                                <tbody>
                                    @foreach($supplierProducts as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->priceLabel() }}</td>
                                            <td>{{ $product->stockStatusLabel() }}</td>
                                            <td>{{ $product->status->label() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @php $shownCases = collect($cases)->filter(fn ($group) => $group['rows']->isNotEmpty()); @endphp
        @forelse($shownCases as $group)
            <section class="card mb-4">
                <div class="card-body">
                    <h2 class="h5">{{ $group['title'] }}</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Reference</th><th>About</th><th>Sent</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach($group['rows'] as $case)
                                    <tr>
                                        <td class="fw-semibold text-nowrap">{{ $case->{$group['reference']} }}</td>
                                        <td>{{ method_exists($case, 'productLabel') ? $case->productLabel() : ($case->subject ?? 'Order '.$case->order_id) }}</td>
                                        <td class="text-nowrap">{{ $case->created_at->timezone(config('app.display_timezone'))->format('d M Y') }}</td>
                                        <td><span class="badge {{ $case->status->badgeClass() }}">{{ $case->status->label() }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @empty
            <section class="card mb-4">
                <div class="card-body">
                    <h2 class="h5">Your requests</h2>
                    <p class="text-muted mb-0">Quotes, samples, returns and messages you send while signed in are listed here with their reference and status.</p>
                </div>
            </section>
        @endforelse

        @include('account._profile-forms')
    </div>
@endsection
