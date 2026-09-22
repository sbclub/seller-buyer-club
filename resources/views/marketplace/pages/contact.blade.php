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
        <p class="lead">Ready to revolutionize your sports goods business? Our expert team is here to guide you through every step of your B2B journey with Seller Buyer Club.</p>
    </div>
</section>

<section class="sbc-page-body">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="sbc-contact-card">
                    <div class="sbc-contact-icon"><i class="bi bi-telephone"></i></div>
                    <h3>Phone Support</h3>
                    <p>Speak with our B2B experts</p>
                    <p><a href="tel:+919068999721">+91 9068999721</a></p>
                    <p>Mon–Fri, 9 AM – 7 PM IST</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="sbc-contact-card">
                    <div class="sbc-contact-icon"><i class="bi bi-envelope"></i></div>
                    <h3>Email Us</h3>
                    <p>Get detailed responses</p>
                    <p><a href="mailto:sellerbuyerclub@gmail.com">sellerbuyerclub@gmail.com</a></p>
                    <p>Response within 24 hours</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="sbc-contact-card">
                    <div class="sbc-contact-icon"><i class="bi bi-handshake"></i></div>
                    <h3>Partnership</h3>
                    <p>Become a verified partner</p>
                    <p><a href="mailto:buyer.sellerbuyerclub@gmail.com">buyer.sellerbuyerclub@gmail.com</a></p>
                    <p>Strategic collaborations</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="sbc-contact-card">
                    <div class="sbc-contact-icon"><i class="bi bi-chat-dots"></i></div>
                    <h3>Live Chat</h3>
                    <p>Instant assistance</p>
                    <p>Available 24/7</p>
                    <p>Quick query resolution</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="sbc-page-card">
                    <h2 class="h4 fw-bold text-primary mb-2" style="color: var(--sbc-primary) !important;">Let’s Start a Conversation</h2>
                    <p class="text-muted mb-4">Whether you’re a manufacturer looking to expand your reach or a buyer seeking quality sports goods, we’re here to connect you with the right opportunities.</p>

                    @if(session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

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
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="email">Business Email *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="phone">Phone Number *</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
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
                    <h2>Global B2B Network</h2>
                    <p>Join thousands of manufacturers and buyers who trust SBC for their sports goods business. Our platform facilitates seamless B2B transactions across the globe.</p>
                    <ul>
                        <li><strong>Email Response:</strong> Within 24 hours</li>
                        <li><strong>Phone Support:</strong> Mon–Fri, 9 AM – 7 PM IST</li>
                        <li><strong>Dedicated Support:</strong> Personal account manager</li>
                    </ul>
                    <h3>Why Choose SBC?</h3>
                    <ul>
                        <li>Verified manufacturers and buyers</li>
                        <li>Secure payment processing</li>
                        <li>Quality assurance guarantee</li>
                        <li>Global shipping solutions</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
