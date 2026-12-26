@extends('marketplace.layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with Seller Buyer Club for B2B sports goods sourcing support.')

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="sbc-page-hero">
    <div class="container">
        <p class="sbc-page-kicker">Customer Service</p>
        <h1>Get in Touch</h1>
        <p class="lead">Call, email or send the form. Every message gets a reference number and goes to one SBC queue.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-4">
                <div class="sbc-contact-card">
                    <div class="sbc-contact-icon"><i class="bi bi-telephone" aria-hidden="true"></i></div>
                    <h2 class="h5">Call general &amp; sales</h2>
                    <p><a href="tel:{{ config('sbc.support.phone_link') }}">{{ config('sbc.support.phone') }}</a></p>
                    <p>{{ config('sbc.support.teams.general.hours') }}</p>
                </div>
            </div>
            @foreach(\Illuminate\Support\Arr::only(config('sbc.support.teams'), ['general', 'returns']) as $team)
                <div class="col-md-6 col-lg-4">
                    <div class="sbc-contact-card">
                        <div class="sbc-contact-icon"><i class="bi bi-envelope" aria-hidden="true"></i></div>
                        <h2 class="h5">Email {{ lcfirst($team['label']) }}</h2>
                        <p><a href="mailto:{{ $team['email'] }}">{{ $team['email'] }}</a></p>
                        <p>{{ $team['hours'] }}</p>
                        @if($team['response'])<p>{{ $team['response'] }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="sbc-page-card">
                    <h2 class="h4 fw-bold text-primary mb-2" style="color: var(--sbc-primary) !important;">Let’s Start a Conversation</h2>
                    <p class="text-muted mb-4">Need prices for a bulk order? <a href="{{ route('quote.create') }}">Request a Quote</a> is quicker. For anything else, write to us here.</p>

                    @include('marketplace.partials.submission-receipt')

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pages.contact.store') }}" method="POST">
                        @csrf
                        <x-marketplace.submission-token />
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="inquiry_type">I am a *</label>
                            <select class="form-select @error('inquiry_type') is-invalid @enderror" id="inquiry_type" name="inquiry_type" required>
                                <option value="">Select an option</option>
                                @foreach(\App\Models\ContactMessage::inquiryTypeOptions() as $value => $label)
                                    <option value="{{ $value }}" @selected(old('inquiry_type') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('inquiry_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="name">Full Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="email">Business Email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="phone">Phone Number *</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" autocomplete="tel" pattern="{{ \App\Rules\PhoneNumber::HTML_PATTERN }}" title="{{ \App\Rules\PhoneNumber::HINT }}" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="subject">Subject *</label>
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="message">Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sbc-primary mt-3">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sbc-page-card sbc-page-content h-100">
                    <h2>Which team answers</h2>
                    <ul>
                        @foreach(config('sbc.support.teams') as $team)
                            <li><strong>{{ $team['label'] }}:</strong> {{ $team['hours'] }}</li>
                        @endforeach
                    </ul>
                    <h3>Strategic partnerships</h3>
                    <p>Write to <a href="mailto:buyer.sellerbuyerclub@gmail.com">buyer.sellerbuyerclub@gmail.com</a>.</p>
                    <h3>Returning goods?</h3>
                    <p>Use the <a href="{{ route('pages.return-exchange') }}#return-form">return form</a> within {{ config('sbc.returns.report_window_hours') }} hours of delivery, so your photos and delivery time are recorded with the case.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
