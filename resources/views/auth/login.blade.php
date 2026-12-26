@extends('auth.layout')

@section('title', 'Sign In')

@section('aside')
    <h2>Welcome back to Seller Buyer Club</h2>
    <p>Sign in to see your requests, your supplier profile or the admin panel.</p>
    <ul class="sbc-auth-benefits">
        <li><i class="bi bi-patch-check-fill"></i> Suppliers checked by the SBC team</li>
        <li><i class="bi bi-box-seam-fill"></i> Wholesale sports goods with volume pricing</li>
        <li><i class="bi bi-shield-lock-fill"></i> One SBC contact for every request</li>
    </ul>
@endsection

@section('content')
    <div class="sbc-auth-header">
        <h1>Sign In</h1>
        <p>Enter your credentials to access your account.</p>
    </div>

    <div class="sbc-auth-card">
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" placeholder="Enter your password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <label class="form-check-label small">
                    <input class="form-check-input me-1" type="checkbox" name="remember"> Remember me
                </label>
                <a href="{{ route('password.request') }}" class="small fw-semibold text-decoration-none">Forgot password?</a>
            </div>

            <button class="btn btn-sbc-accent w-100 btn-lg" type="submit">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <div class="sbc-auth-divider">New manufacturer?</div>

        <a href="{{ route('register.manufacturer') }}" class="btn btn-sbc-outline w-100">
            <i class="bi bi-building me-2"></i>Register as Manufacturer
        </a>

        <p class="small text-center text-muted mt-3 mb-0">Want to buy? <a href="{{ route('quote.create') }}">Request a Quote</a>. You do not need an account.</p>
    </div>

    <div class="sbc-auth-footer-link">
        <a href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i> Back to marketplace</a>
    </div>
@endsection
