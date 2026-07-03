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
@php
    use App\Enums\BusinessType;
@endphp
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
                    <label class="form-label" for="contact_person_name">Contact Person Name <span class="text-danger">*</span></label>
                    <input class="form-control @error('contact_person_name') is-invalid @enderror" id="contact_person_name" name="contact_person_name" value="{{ old('contact_person_name') }}" required>
                    @error('contact_person_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="email">Business Email <span class="text-danger">*</span></label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone <span class="text-danger">*</span></label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label" for="alternate_phone">Alternate Number <span class="text-danger">*</span></label>
                        <input class="form-control @error('alternate_phone') is-invalid @enderror" id="alternate_phone" name="alternate_phone" value="{{ old('alternate_phone') }}" required>
                        @error('alternate_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="whatsapp_number">WhatsApp Number <span class="text-danger">*</span></label>
                        <input class="form-control @error('whatsapp_number') is-invalid @enderror" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required>
                        @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                </div>

                <button type="button" class="btn btn-sbc-accent w-100 mt-4" @click="step = 2">Continue to Company Profile <i class="bi bi-arrow-right ms-1"></i></button>
            </div>

            <div x-show="step === 2" x-cloak>
                <div class="sbc-auth-section-title"><i class="bi bi-building me-2"></i>Step 2 — Company Profile</div>

                <div class="mb-3">
                    <label class="form-label" for="company_name">Company Name <span class="text-danger">*</span></label>
                    <input class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="brand_name">Brand Name (If applicable) <span class="text-danger">*</span></label>
                        <input class="form-control @error('brand_name') is-invalid @enderror" id="brand_name" name="brand_name" value="{{ old('brand_name') }}" required>
                        @error('brand_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="brand_logo">Upload Brand Logo (If applicable) <span class="text-danger">*</span></label>
                        <input class="form-control @error('brand_logo') is-invalid @enderror" id="brand_logo" name="brand_logo" type="file" accept="image/*" required>
                        @error('brand_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="business_type">Business Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('business_type') is-invalid @enderror" id="business_type" name="business_type" required>
                        <option value="">Select business type</option>
                        @foreach(BusinessType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(old('business_type') === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                    @error('business_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="gst_number">GST Number <span class="text-danger">*</span></label>
                        <input class="form-control @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" value="{{ old('gst_number') }}" placeholder="22AAAAA0000A1Z5" required>
                        @error('gst_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pan_number">PAN Number (Format: ABCDE1234F) <span class="text-danger">*</span></label>
                        <input class="form-control @error('pan_number') is-invalid @enderror" id="pan_number" name="pan_number" value="{{ old('pan_number') }}" placeholder="ABCDE1234F" required>
                        @error('pan_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label" for="aadhar_number">Aadhar Card Number (12 digits) <span class="text-danger">*</span></label>
                        <input class="form-control @error('aadhar_number') is-invalid @enderror" id="aadhar_number" name="aadhar_number" value="{{ old('aadhar_number') }}" maxlength="12" pattern="[0-9]{12}" placeholder="123456789012" required>
                        @error('aadhar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="trademark_certificate_number">Trademark Certificate Number (Optional)</label>
                        <input class="form-control @error('trademark_certificate_number') is-invalid @enderror" id="trademark_certificate_number" name="trademark_certificate_number" value="{{ old('trademark_certificate_number') }}">
                        @error('trademark_certificate_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label" for="msme_registration_number">MSME Registration Number (Optional)</label>
                        <input class="form-control @error('msme_registration_number') is-invalid @enderror" id="msme_registration_number" name="msme_registration_number" value="{{ old('msme_registration_number') }}">
                        @error('msme_registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="employee_count">Employees <span class="text-danger">*</span></label>
                        <input class="form-control @error('employee_count') is-invalid @enderror" id="employee_count" name="employee_count" type="number" value="{{ old('employee_count') }}" min="1" required>
                        @error('employee_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label class="form-label" for="established_year">Established Year <span class="text-danger">*</span></label>
                        <input class="form-control @error('established_year') is-invalid @enderror" id="established_year" name="established_year" type="number" value="{{ old('established_year') }}" min="1800" max="{{ date('Y') }}" required>
                        @error('established_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">Is your Product Customizable? <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input @error('is_product_customizable') is-invalid @enderror" type="radio" name="is_product_customizable" id="customizable_yes" value="1" @checked(old('is_product_customizable') === '1' || old('is_product_customizable') === 1 || old('is_product_customizable') === true) required>
                                <label class="form-check-label" for="customizable_yes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_product_customizable" id="customizable_no" value="0" @checked(old('is_product_customizable') === '0' || old('is_product_customizable') === 0 || old('is_product_customizable') === false) required>
                                <label class="form-check-label" for="customizable_no">No</label>
                            </div>
                        </div>
                        @error('is_product_customizable')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
                    <label class="form-label" for="registered_address_line_1">Registered Address <span class="text-danger">*</span></label>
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
                <input class="form-control mb-3 @error('factory_address.address_line_1') is-invalid @enderror" name="factory_address[address_line_1]" value="{{ old('factory_address.address_line_1') }}" placeholder="Factory address line 1">
                @error('factory_address.address_line_1')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                <input class="form-control mb-3" name="factory_address[address_line_2]" value="{{ old('factory_address.address_line_2') }}" placeholder="Address line 2 (optional)">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input class="form-control @error('factory_address.city') is-invalid @enderror" name="factory_address[city]" value="{{ old('factory_address.city') }}" placeholder="City">
                        @error('factory_address.city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <input class="form-control @error('factory_address.state') is-invalid @enderror" name="factory_address[state]" value="{{ old('factory_address.state') }}" placeholder="State">
                        @error('factory_address.state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="factory_address[country]" value="{{ old('factory_address.country', 'India') }}" placeholder="Country">
                    </div>
                    <div class="col-md-6">
                        <input class="form-control @error('factory_address.postal_code') is-invalid @enderror" name="factory_address[postal_code]" value="{{ old('factory_address.postal_code') }}" placeholder="Postal code">
                        @error('factory_address.postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-briefcase me-2"></i>Business Operations</div>

                <div class="mb-3">
                    <label class="form-label" for="nature_of_products">Nature of Products <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('nature_of_products') is-invalid @enderror" id="nature_of_products" name="nature_of_products" rows="3" required placeholder="e.g. Textiles, Electronics, Furniture...">{{ old('nature_of_products') }}</textarea>
                    @error('nature_of_products')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="manufacturing_location">Manufacturing Location <span class="text-danger">*</span></label>
                    <input class="form-control @error('manufacturing_location') is-invalid @enderror" id="manufacturing_location" name="manufacturing_location" value="{{ old('manufacturing_location') }}" required placeholder="e.g. Pune, Maharashtra">
                    @error('manufacturing_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Are You Selling on Other Platforms? (IndiaMart, Trade India, Amazon, etc.) <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3 mt-2">
                        <div class="form-check">
                            <input class="form-check-input @error('selling_on_other_platforms') is-invalid @enderror" type="radio" name="selling_on_other_platforms" id="selling_yes" value="1" @checked(old('selling_on_other_platforms') === '1' || old('selling_on_other_platforms') === 1 || old('selling_on_other_platforms') === true) required>
                            <label class="form-check-label" for="selling_yes">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="selling_on_other_platforms" id="selling_no" value="0" @checked(old('selling_on_other_platforms') === '0' || old('selling_on_other_platforms') === 0 || old('selling_on_other_platforms') === false) required>
                            <label class="form-check-label" for="selling_no">No</label>
                        </div>
                    </div>
                    @error('selling_on_other_platforms')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-shield-check me-2"></i>Legal Declarations</div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input @error('terms_accepted') is-invalid @enderror" type="checkbox" name="terms_accepted" id="terms_accepted" value="1" @checked(old('terms_accepted')) required>
                        <label class="form-check-label" for="terms_accepted">I accept the Terms & Conditions <span class="text-danger">*</span></label>
                        @error('terms_accepted')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input @error('declaration_accepted') is-invalid @enderror" type="checkbox" name="declaration_accepted" id="declaration_accepted" value="1" @checked(old('declaration_accepted')) required>
                        <label class="form-check-label" for="declaration_accepted">I declare that all the information provided is legitimate and accurate <span class="text-danger">*</span></label>
                        @error('declaration_accepted')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
