@extends('auth.layout')

@section('title', 'Application Under Review')

@section('aside')
    <h2>Your application is in good hands</h2>
    <p>Our verification team reviews every manufacturer profile to maintain trust on Seller Buyer Club. You'll be notified once your account is approved.</p>
    <ul class="sbc-auth-benefits">
        <li><i class="bi bi-clock-history"></i> Typical review time: 1–3 business days</li>
        <li><i class="bi bi-file-earmark-check"></i> GST, PAN & business documents verified</li>
        <li><i class="bi bi-envelope-check"></i> You'll receive email updates on status</li>
    </ul>
@endsection

@section('content')
    <div class="sbc-auth-card text-center">
        <div class="sbc-auth-pending-icon mx-auto"><i class="bi bi-hourglass-split"></i></div>
        <h1 class="h3 fw-bold text-sbc-primary mb-2">Application Submitted</h1>
        <p class="text-muted mb-4">Thank you, <strong>{{ $manufacturer->contact_person_name }}</strong>. Your manufacturer profile for <strong>{{ $manufacturer->company_name }}</strong> is pending admin approval.</p>

        <div class="text-start bg-light rounded-3 p-3 mb-4">
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Status</span>
                <span class="badge bg-warning text-dark">{{ ucfirst(str_replace('_', ' ', $manufacturer->approval_status->value)) }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Company</span>
                <span class="fw-semibold">{{ $manufacturer->company_name }}</span>
            </div>
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Submitted</span>
                <span>{{ $manufacturer->created_at->format('M d, Y') }}</span>
            </div>
        </div>

        <div class="d-flex flex-column gap-2">
            <a href="{{ route('home') }}" class="btn btn-sbc-accent">Browse Marketplace</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sbc-outline w-100">Sign Out</button>
            </form>
        </div>
    </div>
@endsection
