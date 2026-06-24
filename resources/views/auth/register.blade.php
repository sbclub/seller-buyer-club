@extends('auth.layout')

@section('title', 'Manufacturer Registration')

@section('aside')
    <h2>Join Seller Buyer Club as a verified manufacturer</h2>
    <p>List your products, reach wholesale buyers across India, and grow your B2B business on a trusted marketplace.</p>
    <ul class="sbc-auth-benefits">
        <li><i class="bi bi-building-check"></i> Free manufacturer profile with document verification</li>
        <li><i class="bi bi-tags-fill"></i> Showcase products with MOQ-based pricing tiers</li>
        <li><i class="bi bi-people-fill"></i> Connect with serious wholesale buyers nationwide</li>
        <li><i class="bi bi-graph-up-arrow"></i> Admin-approved listings for quality assurance</li>
    </ul>
@endsection

@section('content')
<div x-data="{ step: 1, totalSteps: 3 }">
    <div class="sbc-auth-header">
        <h1>Register as Manufacturer</h1>
        <p>Complete your profile to apply for verification on our B2B marketplace.</p>
    </div>

    <div class="sbc-auth-steps">
        <div class="sbc-auth-step" :class="{ 'active': step >= 1 }"></div>
        <div class="sbc-auth-step" :class="{ 'active': step >= 2 }"></div>
        <div class="sbc-auth-step" :class="{ 'active': step >= 3 }"></div>
    </div>

    <div class="sbc-auth-card">
        <form method="POST" action="{{ route('register.manufacturer.store') }}" enctype="multipart/form-data">
            @csrf

            <div x-show="step === 1" x-cloak>
                <div class="sbc-auth-section-title"><i class="bi bi-person-badge me-2"></i>Step 1 — Account Details</div>

                <div class="mb-3">
                    <label class="form-label" for="contact_person_name">Contact Person Name</label>
                    <input class="form-control @error('contact_person_name') is-invalid @enderror" id="contact_person_name" name="contact_person_name" value="{{ old('contact_person_name') }}" required>
                    @error('contact_person_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="contact_person_designation">Designation</label>
                    <input class="form-control" id="contact_person_designation" name="contact_person_designation" value="{{ old('contact_person_designation') }}" placeholder="e.g. Director, Sales Head">
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="email">Business Email</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone</label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm Password</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                </div>

                <button type="button" class="btn btn-sbc-accent w-100 mt-4" @click="step = 2">Continue to Company Profile <i class="bi bi-arrow-right ms-1"></i></button>
            </div>

            <div x-show="step === 2" x-cloak>
                <div class="sbc-auth-section-title"><i class="bi bi-building me-2"></i>Step 2 — Company Profile</div>

                <div class="mb-3">
                    <label class="form-label" for="company_name">Company Name</label>
                    <input class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="business_type">Business Type</label>
                        <input class="form-control @error('business_type') is-invalid @enderror" id="business_type" name="business_type" value="{{ old('business_type') }}" placeholder="e.g. Textile Manufacturer" required>
                        @error('business_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="website">Website (optional)</label>
                        <input class="form-control @error('website') is-invalid @enderror" id="website" name="website" type="url" value="{{ old('website') }}" placeholder="https://yourcompany.com">
                        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label" for="business_description">Business Description</label>
                    <textarea class="form-control @error('business_description') is-invalid @enderror" id="business_description" name="business_description" rows="3" required placeholder="Describe your manufacturing capabilities, products, and target buyers...">{{ old('business_description') }}</textarea>
                    @error('business_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="gst_number">GST Number</label>
                        <input class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" value="{{ old('gst_number') }}" placeholder="22AAAAA0000A1Z5" required>
                        @error('gst_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pan_number">PAN Number</label>
                        <input class="form-control @error('pan_number') is-invalid @enderror" id="pan_number" name="pan_number" value="{{ old('pan_number') }}" placeholder="AAAAA0000A" required>
                        @error('pan_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-4">
                        <label class="form-label" for="established_year">Established Year</label>
                        <input class="form-control" id="established_year" name="established_year" type="number" value="{{ old('established_year') }}" min="1800" max="{{ date('Y') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="employee_count">Employees</label>
                        <input class="form-control" id="employee_count" name="employee_count" type="number" value="{{ old('employee_count') }}" min="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="annual_turnover">Annual Turnover (₹)</label>
                        <input class="form-control" id="annual_turnover" name="annual_turnover" type="number" value="{{ old('annual_turnover') }}" min="0" step="0.01">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-sbc-outline" @click="step = 1"><i class="bi bi-arrow-left me-1"></i> Back</button>
                    <button type="button" class="btn btn-sbc-accent flex-grow-1" @click="step = 3">Continue to Address & Documents <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </div>

            <div x-show="step === 3" x-cloak>
                <div class="sbc-auth-section-title"><i class="bi bi-geo-alt me-2"></i>Step 3 — Address & Documents</div>

                <div class="mb-3">
                    <label class="form-label" for="registered_address_line_1">Registered Address</label>
                    <input class="form-control @error('registered_address.address_line_1') is-invalid @enderror" id="registered_address_line_1" name="registered_address[address_line_1]" value="{{ old('registered_address.address_line_1') }}" required>
                    @error('registered_address.address_line_1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <input class="form-control mb-3" name="registered_address[address_line_2]" value="{{ old('registered_address.address_line_2') }}" placeholder="Address line 2 (optional)">

                <div class="row g-3">
                    <div class="col-md-6">
                        <input class="form-control @error('registered_address.city') is-invalid @enderror" name="registered_address[city]" value="{{ old('registered_address.city') }}" placeholder="City" required>
                        @error('registered_address.city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <input class="form-control @error('registered_address.state') is-invalid @enderror" name="registered_address[state]" value="{{ old('registered_address.state') }}" placeholder="State" required>
                        @error('registered_address.state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="registered_address[country]" value="{{ old('registered_address.country', 'India') }}" placeholder="Country" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control @error('registered_address.postal_code') is-invalid @enderror" name="registered_address[postal_code]" value="{{ old('registered_address.postal_code') }}" placeholder="Postal code" required>
                        @error('registered_address.postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-factory me-2"></i>Factory Address (optional)</div>
                <input class="form-control mb-3" name="factory_address[address_line_1]" value="{{ old('factory_address.address_line_1') }}" placeholder="Factory address line 1">
                <div class="row g-3">
                    <div class="col-md-6"><input class="form-control" name="factory_address[city]" value="{{ old('factory_address.city') }}" placeholder="City"></div>
                    <div class="col-md-6"><input class="form-control" name="factory_address[state]" value="{{ old('factory_address.state') }}" placeholder="State"></div>
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-file-earmark-arrow-up me-2"></i>Uploads</div>

                <div class="mb-3">
                    <label class="form-label" for="company_logo">Company Logo</label>
                    <input class="form-control @error('company_logo') is-invalid @enderror" id="company_logo" name="company_logo" type="file" accept="image/*">
                    @error('company_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="gst_certificate">GST Certificate</label>
                        <input class="form-control" id="gst_certificate" name="documents[gst_certificate]" type="file" accept=".pdf,image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pan_card">PAN Card</label>
                        <input class="form-control" id="pan_card" name="documents[pan_card]" type="file" accept=".pdf,image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="business_registration">Business Registration</label>
                        <input class="form-control" id="business_registration" name="documents[business_registration]" type="file" accept=".pdf,image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="factory_image">Factory / Facility Images</label>
                        <input class="form-control @error('documents.factory_image') is-invalid @enderror" id="factory_image" name="documents[factory_image][]" type="file" accept="image/*" multiple>
                        <small class="text-muted">Used as your profile banner on the marketplace.</small>
                        @error('documents.factory_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-sbc-outline" @click="step = 2"><i class="bi bi-arrow-left me-1"></i> Back</button>
                    <button type="submit" class="btn btn-sbc-accent flex-grow-1">
                        <i class="bi bi-send-check me-2"></i>Submit Application
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="sbc-auth-footer-link">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>
</div>

@push('styles')
<style>[x-cloak]{display:none!important}</style>
@endpush
@endsection
