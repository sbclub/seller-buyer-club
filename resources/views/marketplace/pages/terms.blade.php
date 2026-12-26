@extends('marketplace.layouts.app')

@section('title', 'Terms of Service')
@section('meta_description', 'Terms and conditions for using Seller Buyer Club B2B sourcing platform.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">About &amp; Legal</p>
        <h1>Terms &amp; Conditions</h1>
        <p class="lead">Seller Buyer Club (SBC) — Legal Framework for Users</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            <h2>1. Introduction</h2>
            <p>Welcome to Seller Buyer Club (SBC), a comprehensive platform connecting buyers with verified manufacturers of sports goods. By using SBC, you agree to comply with these legally binding terms and conditions under The Consumer Protection Act, 2019, The Contract Act, 1872, and other applicable laws of India.</p>

            <h2>2. User Registration &amp; Eligibility</h2>
            <p>To use SBC services, users must:</p>
            <ul>
                <li><strong>Valid Documentation</strong> — Provide accurate business credentials</li>
                <li><strong>Business Verification</strong> — Complete KYC process</li>
                <li><strong>Payment Setup</strong> — Valid payment methods</li>
                <li><strong>Contact Information</strong> — Verified phone and email</li>
            </ul>
            <p>SBC reserves the right to verify and approve all users before allowing platform access.</p>

            <h2>3. Transaction Terms</h2>
            <h3>Payment Structure</h3>
            <ul>
                <li>Buyers must pay 30% advance at order confirmation.</li>
                <li>Remaining 70% due before dispatch.</li>
                <li>All payments processed through secure, verified gateways.</li>
            </ul>
            <h3>Quality Assurance</h3>
            <p>All products undergo SBC quality verification before dispatch to ensure compliance with specifications.</p>

            <h2>4. Cancellation &amp; Refund Policy</h2>
            <h3>Pre-Production Cancellation</h3>
            <p>Orders can be cancelled before manufacturing begins with full refund of advance payment.</p>
            <h3>Post-Production Cancellation</h3>
            <p>Once manufacturing starts, advance payment is non-refundable as per manufacturing agreements.</p>
            <h3>Return &amp; Exchange Process</h3>
            <ul>
                <li>Report defects within {{ config('sbc.returns.report_window_hours') }} hours of delivery, as set out in the <a href="{{ route('pages.return-exchange') }}">Return &amp; Exchange Policy</a>.</li>
                <li>SBC verification required for all return claims.</li>
                <li>Replacement or refund processed after quality assessment.</li>
            </ul>

            <h2>5. Platform Responsibilities &amp; Limitations</h2>
            <h3>SBC Responsibilities</h3>
            <ul>
                <li>Verify manufacturer credentials and product quality.</li>
                <li>Facilitate secure transactions between parties.</li>
                <li>Provide dispute resolution support.</li>
            </ul>
            <h3>Liability Limitations</h3>
            <ul>
                <li>SBC is not liable for delays caused by external factors.</li>
                <li>Maximum liability limited to transaction value.</li>
                <li>Force majeure events exclude liability.</li>
            </ul>

            <h2>6. Legal Compliance &amp; Jurisdiction</h2>
            <h3>Governing Laws</h3>
            <p>These terms are governed by Indian laws including Consumer Protection Act 2019, Contract Act 1872, and Information Technology Act 2000.</p>
            <h3>Jurisdiction</h3>
            <p>All disputes subject to exclusive jurisdiction of courts in Meerut, Uttar Pradesh, India.</p>
            <h3>Dispute Resolution</h3>
            <p>Mandatory mediation before legal proceedings. SBC provides internal dispute resolution mechanisms.</p>

            <h2>Need Legal Assistance?</h2>
            <p>Our legal team is available to clarify any terms or conditions.</p>
            <ul>
                <li><strong>Legal Email:</strong> <a href="mailto:sellerbuyerclub@gmail.com">sellerbuyerclub@gmail.com</a></li>
                <li><strong>Legal Helpline:</strong> <a href="tel:+919068999721">+91 9068999721</a></li>
                <li><strong>Business Hours:</strong> Mon–Fri, 10 AM – 6 PM</li>
            </ul>

            <div class="sbc-page-note">
                Last Updated: 9/22/2026 | Version 2.1 — These terms constitute a legally binding agreement between you and Seller Buyer Club.
            </div>
        </div>
    </div>
</section>
@endsection
