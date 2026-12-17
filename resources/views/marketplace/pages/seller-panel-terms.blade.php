@extends('marketplace.layouts.app')

@section('title', 'Seller Panel Terms & Conditions')
@section('meta_description', 'Seller Panel Terms & Conditions for manufacturers using Seller Buyer Club (SBC).')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">About &amp; Legal</p>
        <h1>Seller Panel Terms &amp; Conditions</h1>
        <p class="lead">Seller Buyer Club (SBC) — a brand and B2B sourcing platform operated by SBC Trade Solutions LLP. India’s Trusted Sourcing Club.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="sbc-page-card sbc-page-content">
            @include('marketplace.pages.partials.seller-panel-terms-content')
        </div>
    </div>
</section>
@endsection
