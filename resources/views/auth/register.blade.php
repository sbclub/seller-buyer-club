@extends('auth.layout')

@section('title', 'Manufacturer Registration')

@section('aside')
    <h2>Join Seller Buyer Club as a verified manufacturer</h2>
    <p>List your products, reach wholesale buyers across India, and grow your B2B business on a trusted marketplace.</p>
    <ul class="sbc-auth-benefits">
        <li><i class="bi bi-building-check"></i> Free manufacturer profile with document verification</li>
        <li><i class="bi bi-tags-fill"></i> Show products with minimum quantities and volume pricing</li>
        <li><i class="bi bi-people-fill"></i> SBC brings you checked bulk requests</li>
        <li><i class="bi bi-graph-up-arrow"></i> Admin-approved listings for quality assurance</li>
    </ul>
@endsection

@section('content')
@php
    use App\Enums\BusinessType;

    $steps = [
        1 => 'Account',
        2 => 'Company',
        3 => 'Address & Terms',
    ];

    // Which step each field lives on, so a failed submit reopens the first step with an error.
    $stepFields = [
        1 => ['contact_person_name', 'email', 'phone', 'alternate_phone', 'whatsapp_number', 'password'],
        2 => ['company_name', 'brand_name', 'is_unbranded', 'brand_logo', 'business_type', 'gst_number', 'pan_number', 'aadhar_number', 'trademark_certificate_number', 'msme_registration_number', 'employee_count', 'established_year', 'is_product_customizable'],
        3 => ['registered_address.*', 'factory_address.*', 'nature_of_products', 'manufacturing_location', 'selling_on_other_platforms', 'terms_accepted', 'declaration_accepted'],
    ];
    $initialStep = collect($stepFields)
        ->filter(fn ($fields) => collect($fields)->contains(fn ($field) => $errors->has($field)))
        ->keys()
        ->first() ?? 1;

    $phonePattern = \App\Rules\PhoneNumber::HTML_PATTERN;
    $phoneHint = \App\Rules\PhoneNumber::HINT;
    $termsAlreadyAccepted = (bool) old('terms_accepted');
@endphp

<div x-data="manufacturerRegistration({ step: {{ $initialStep }}, termsRead: {{ $termsAlreadyAccepted ? 'true' : 'false' }} })">
    <div class="sbc-auth-header">
        <h1>Register as Manufacturer</h1>
        <p>Complete your profile to apply for verification on our B2B marketplace.</p>
    </div>

    @error('registration')
        <div class="alert alert-danger d-flex gap-2" role="alert">
            <i class="bi bi-exclamation-octagon-fill mt-1"></i>
            <div>{{ $message }}</div>
        </div>
    @enderror

    {{-- x-show needs a wrapper without Bootstrap's d-flex, whose !important would keep it visible. --}}
    <div class="alert alert-danger" role="alert" x-show="totalErrors > 0" x-cloak>
        <div class="d-flex gap-2">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div>
                <strong x-text="`Please fix ${totalErrors} ${totalErrors === 1 ? 'field' : 'fields'} marked in red.`"></strong>
                <span x-text="stepsWithErrorsText()"></span>
                @if($errors->any())
                    <span x-show="hadServerErrors">For your security, the password and brand logo are not kept after a failed submit — please enter them again.</span>
                @endif
            </div>
        </div>
    </div>

    <div class="sbc-auth-steps" role="tablist" aria-label="Registration steps">
        @foreach($steps as $number => $title)
            <button type="button"
                    class="sbc-auth-step-btn"
                    :class="{ 'active': step >= {{ $number }}, 'current': step === {{ $number }}, 'has-errors': errorCounts[{{ $number }}] > 0 }"
                    @click="goTo({{ $number }})"
                    :aria-current="step === {{ $number }} ? 'step' : null">
                <span class="sbc-auth-step"></span>
                <span class="sbc-auth-step-label">
                    {{ $number }}. {{ $title }}
                    <span class="badge rounded-pill bg-danger" x-show="errorCounts[{{ $number }}] > 0" x-text="errorCounts[{{ $number }}]" x-cloak></span>
                </span>
            </button>
        @endforeach
    </div>

    <div class="sbc-auth-card">
        <form method="POST" action="{{ route('register.manufacturer.store') }}" enctype="multipart/form-data" novalidate x-ref="form" @submit="submit($event)">
            @csrf

            {{-- ── Step 1 ───────────────────────────────────────────── --}}
            <div x-show="step === 1" x-cloak data-step="1">
                <div class="sbc-auth-section-title"><i class="bi bi-person-badge me-2"></i>Step 1 — Account Details</div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="contact_person_name">Contact Person Name <span class="text-danger">*</span></label>
                    <input class="form-control @error('contact_person_name') is-invalid @enderror" id="contact_person_name" name="contact_person_name" value="{{ old('contact_person_name') }}" maxlength="255" autocomplete="name" required>
                    @error('contact_person_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="email">Business Email <span class="text-danger">*</span></label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" pattern="{{ $phonePattern }}" data-msg-pattern="Enter a valid phone number: {{ $phoneHint }}" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="alternate_phone">Alternate Number <span class="text-muted small">(Optional)</span></label>
                        <input class="form-control @error('alternate_phone') is-invalid @enderror" id="alternate_phone" name="alternate_phone" type="tel" value="{{ old('alternate_phone') }}" pattern="{{ $phonePattern }}" data-msg-pattern="Enter a valid alternate number: {{ $phoneHint }}">
                        @error('alternate_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="whatsapp_number">WhatsApp Number <span class="text-muted small">(Optional)</span></label>
                        <input class="form-control @error('whatsapp_number') is-invalid @enderror" id="whatsapp_number" name="whatsapp_number" type="tel" value="{{ old('whatsapp_number') }}" pattern="{{ $phonePattern }}" data-msg-pattern="Enter a valid WhatsApp number: {{ $phoneHint }}">
                        @error('whatsapp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">At least 8 characters.</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required data-match="password" data-msg-match="The password and confirm password fields do not match.">
                    </div>
                </div>

                <button type="button" class="btn btn-sbc-accent w-100 mt-4" @click="next()">Continue to Company Profile <i class="bi bi-arrow-right ms-1"></i></button>
            </div>

            {{-- ── Step 2 ───────────────────────────────────────────── --}}
            <div x-show="step === 2" x-cloak data-step="2">
                <div class="sbc-auth-section-title"><i class="bi bi-building me-2"></i>Step 2 — Company Profile</div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="company_name">Company Name <span class="text-danger">*</span></label>
                    <input class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" maxlength="255" autocomplete="organization" required>
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6" data-field-group x-data="{ unbranded: @js((bool) old('is_unbranded')) }">
                        <label class="form-label" for="brand_name">Brand Name <span class="text-danger" x-show="!unbranded">*</span></label>
                        <input class="form-control @error('brand_name') is-invalid @enderror" id="brand_name" name="brand_name" value="{{ old('brand_name') }}" maxlength="255" :required="!unbranded" :disabled="unbranded">
                        @error('brand_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="is_unbranded" name="is_unbranded" value="1" x-model="unbranded">
                            <label class="form-check-label" for="is_unbranded">Unbranded – we sell without a brand name</label>
                        </div>
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="brand_logo">Brand Logo <span class="text-muted small">(Optional)</span></label>
                        <input class="form-control @error('brand_logo') is-invalid @enderror" id="brand_logo" name="brand_logo" type="file" accept=".jpg,.jpeg,.png,.webp" data-max-size="{{ 2 * 1024 * 1024 }}" data-msg-max-size="Brand logo must not be larger than 2 MB.">
                        @error('brand_logo')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">JPG, PNG or WEBP, max 2 MB. If you skip this, the default SBC logo is shown.</div>@enderror
                    </div>
                </div>

                <div class="mb-3 mt-3" data-field-group>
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
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="gst_number">GST Number <span class="text-danger">*</span></label>
                        <input class="form-control text-uppercase @error('gst_number') is-invalid @enderror" id="gst_number" name="gst_number" value="{{ old('gst_number') }}" placeholder="22AAAAA0000A1Z5" maxlength="15" pattern="[0-9]{2}[A-Za-z]{5}[0-9]{4}[A-Za-z][1-9A-Za-z][Zz][0-9A-Za-z]" data-msg-pattern="Enter a valid GST number, e.g. 22AAAAA0000A1Z5." required>
                        @error('gst_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="pan_number">PAN Number (Format: ABCDE1234F) <span class="text-danger">*</span></label>
                        <input class="form-control text-uppercase @error('pan_number') is-invalid @enderror" id="pan_number" name="pan_number" value="{{ old('pan_number') }}" placeholder="ABCDE1234F" maxlength="10" pattern="[A-Za-z]{5}[0-9]{4}[A-Za-z]" data-label="PAN Number" data-msg-pattern="Enter a valid PAN in the format ABCDE1234F." required>
                        @error('pan_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="aadhar_number">Aadhar Card Number (12 digits) <span class="text-danger">*</span></label>
                        <input class="form-control @error('aadhar_number') is-invalid @enderror" id="aadhar_number" name="aadhar_number" value="{{ old('aadhar_number') }}" inputmode="numeric" maxlength="14" pattern="[0-9]{4}[\s\-]?[0-9]{4}[\s\-]?[0-9]{4}" placeholder="123456789012" data-label="Aadhar Card Number" data-msg-pattern="Aadhar number must be exactly 12 digits." required>
                        @error('aadhar_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="trademark_certificate_number">Trademark Certificate Number <span class="text-muted small">(Optional)</span></label>
                        <input class="form-control @error('trademark_certificate_number') is-invalid @enderror" id="trademark_certificate_number" name="trademark_certificate_number" value="{{ old('trademark_certificate_number') }}" maxlength="100">
                        @error('trademark_certificate_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="msme_registration_number">MSME Registration Number <span class="text-muted small">(Optional)</span></label>
                        <input class="form-control @error('msme_registration_number') is-invalid @enderror" id="msme_registration_number" name="msme_registration_number" value="{{ old('msme_registration_number') }}" maxlength="100">
                        @error('msme_registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="employee_count">Number of Employees <span class="text-danger">*</span></label>
                        <input class="form-control @error('employee_count') is-invalid @enderror" id="employee_count" name="employee_count" type="number" value="{{ old('employee_count') }}" min="1" step="1" data-msg-min="Number of employees must be at least 1." required>
                        @error('employee_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6" data-field-group>
                        <label class="form-label" for="established_year">Established Year <span class="text-danger">*</span></label>
                        <input class="form-control @error('established_year') is-invalid @enderror" id="established_year" name="established_year" type="number" value="{{ old('established_year') }}" min="1800" max="{{ date('Y') }}" step="1" placeholder="e.g. 2015" data-msg-min="Established year must be 1800 or later." data-msg-max="Established year cannot be in the future." required>
                        @error('established_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6" data-field-group>
                        <label class="form-label d-block">Is your Product Customizable? <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input @error('is_product_customizable') is-invalid @enderror" type="radio" name="is_product_customizable" id="customizable_yes" value="1" @checked((string) old('is_product_customizable') === '1') required data-msg-required="Please choose whether your products are customizable.">
                                <label class="form-check-label" for="customizable_yes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('is_product_customizable') is-invalid @enderror" type="radio" name="is_product_customizable" id="customizable_no" value="0" @checked((string) old('is_product_customizable') === '0') required>
                                <label class="form-check-label" for="customizable_no">No</label>
                            </div>
                        </div>
                        @error('is_product_customizable')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-sbc-outline" @click="goTo(1)"><i class="bi bi-arrow-left me-1"></i> Back</button>
                    <button type="button" class="btn btn-sbc-accent flex-grow-1" @click="next()">Continue to Address &amp; Terms <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </div>

            {{-- ── Step 3 ───────────────────────────────────────────── --}}
            <div x-show="step === 3" x-cloak data-step="3">
                <div class="sbc-auth-section-title"><i class="bi bi-geo-alt me-2"></i>Step 3 — Registered Address</div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="registered_address_line_1">Address Line 1 <span class="text-danger">*</span></label>
                    <input class="form-control @error('registered_address.address_line_1') is-invalid @enderror" id="registered_address_line_1" name="registered_address[address_line_1]" value="{{ old('registered_address.address_line_1') }}" maxlength="255" data-label="Registered address" required>
                    @error('registered_address.address_line_1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="registered_address_line_2">Address Line 2 <span class="text-muted small">(Optional)</span></label>
                    <input class="form-control @error('registered_address.address_line_2') is-invalid @enderror" id="registered_address_line_2" name="registered_address[address_line_2]" value="{{ old('registered_address.address_line_2') }}" maxlength="255">
                    @error('registered_address.address_line_2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    @foreach(['city' => 'City', 'state' => 'State', 'country' => 'Country', 'postal_code' => 'Postal Code'] as $key => $label)
                        <div class="col-md-6" data-field-group>
                            <label class="form-label" for="registered_address_{{ $key }}">{{ $label }} <span class="text-danger">*</span></label>
                            <input class="form-control @error('registered_address.'.$key) is-invalid @enderror" id="registered_address_{{ $key }}" name="registered_address[{{ $key }}]" value="{{ old('registered_address.'.$key, $key === 'country' ? 'India' : '') }}" maxlength="{{ $key === 'postal_code' ? 20 : 100 }}" data-label="Registered address {{ strtolower($label) }}" required>
                            @error('registered_address.'.$key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-buildings me-2"></i>Factory Address <span class="text-muted small fw-normal">(Optional)</span></div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="factory_address_line_1">Address Line 1</label>
                    <input class="form-control @error('factory_address.address_line_1') is-invalid @enderror" id="factory_address_line_1" name="factory_address[address_line_1]" value="{{ old('factory_address.address_line_1') }}" maxlength="255">
                    @error('factory_address.address_line_1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3" data-field-group>
                    <label class="form-label" for="factory_address_line_2">Address Line 2</label>
                    <input class="form-control @error('factory_address.address_line_2') is-invalid @enderror" id="factory_address_line_2" name="factory_address[address_line_2]" value="{{ old('factory_address.address_line_2') }}" maxlength="255">
                    @error('factory_address.address_line_2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3">
                    @foreach(['city' => 'City', 'state' => 'State', 'country' => 'Country', 'postal_code' => 'Postal Code'] as $key => $label)
                        <div class="col-md-6" data-field-group>
                            <label class="form-label" for="factory_address_{{ $key }}">{{ $label }}</label>
                            <input class="form-control @error('factory_address.'.$key) is-invalid @enderror" id="factory_address_{{ $key }}" name="factory_address[{{ $key }}]" value="{{ old('factory_address.'.$key, $key === 'country' ? 'India' : '') }}" maxlength="{{ $key === 'postal_code' ? 20 : 100 }}" data-label="Factory {{ strtolower($label) }}">
                            @error('factory_address.'.$key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-briefcase me-2"></i>Business Operations</div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="nature_of_products">Nature of Products <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('nature_of_products') is-invalid @enderror" id="nature_of_products" name="nature_of_products" rows="3" maxlength="2000" required placeholder="e.g. Textiles, Electronics, Furniture...">{{ old('nature_of_products') }}</textarea>
                    @error('nature_of_products')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3" data-field-group>
                    <label class="form-label" for="manufacturing_location">Manufacturing Location <span class="text-danger">*</span></label>
                    <input class="form-control @error('manufacturing_location') is-invalid @enderror" id="manufacturing_location" name="manufacturing_location" value="{{ old('manufacturing_location') }}" maxlength="255" required placeholder="e.g. Pune, Maharashtra">
                    @error('manufacturing_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3" data-field-group>
                    <label class="form-label d-block">Are You Selling on Other Platforms? (IndiaMart, Trade India, Amazon, etc.) <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3 mt-2">
                        <div class="form-check">
                            <input class="form-check-input @error('selling_on_other_platforms') is-invalid @enderror" type="radio" name="selling_on_other_platforms" id="selling_yes" value="1" @checked((string) old('selling_on_other_platforms') === '1') required data-msg-required="Please choose whether you sell on other platforms.">
                            <label class="form-check-label" for="selling_yes">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input @error('selling_on_other_platforms') is-invalid @enderror" type="radio" name="selling_on_other_platforms" id="selling_no" value="0" @checked((string) old('selling_on_other_platforms') === '0') required>
                            <label class="form-check-label" for="selling_no">No</label>
                        </div>
                    </div>
                    @error('selling_on_other_platforms')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="sbc-auth-section-title mt-4"><i class="bi bi-shield-check me-2"></i>Legal Declarations</div>

                <div class="mb-3" data-field-group>
                    <div class="form-check">
                        <input class="form-check-input @error('terms_accepted') is-invalid @enderror" type="checkbox" name="terms_accepted" id="terms_accepted" value="1" @checked(old('terms_accepted')) required
                               data-msg-required="Please read and accept the Seller Terms & Conditions to continue."
                               x-ref="termsCheckbox" @click="onTermsCheckboxClick($event)">
                        <label class="form-check-label" for="terms_accepted">
                            I have read and accept the
                            <a href="{{ route('pages.seller-panel-terms') }}" @click.prevent="openTerms()">Seller Terms &amp; Conditions</a>
                            <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="form-text" x-show="!termsRead">Open the Terms &amp; Conditions and read them to the end before you can accept them.</div>
                    @error('terms_accepted')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3" data-field-group>
                    <div class="form-check">
                        <input class="form-check-input @error('declaration_accepted') is-invalid @enderror" type="checkbox" name="declaration_accepted" id="declaration_accepted" value="1" @checked(old('declaration_accepted')) required data-msg-required="Please confirm that the information you provided is accurate.">
                        <label class="form-check-label" for="declaration_accepted">I declare that all the information provided is legitimate and accurate <span class="text-danger">*</span></label>
                    </div>
                    @error('declaration_accepted')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-sbc-outline" @click="goTo(2)"><i class="bi bi-arrow-left me-1"></i> Back</button>
                    <button type="submit" class="btn btn-sbc-accent flex-grow-1" :disabled="submitting">
                        <span x-show="!submitting"><i class="bi bi-send-check me-2"></i>Submit Application</span>
                        <span x-show="submitting" x-cloak><span class="spinner-border spinner-border-sm me-2" role="status"></span>Submitting…</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="sbc-auth-footer-link">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>

    {{-- ── Terms & Conditions popup ─────────────────────────────── --}}
    <div class="modal fade" id="sellerTermsModal" tabindex="-1" aria-labelledby="sellerTermsModalTitle" aria-hidden="true" x-ref="termsModal">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h2 class="modal-title fs-5" id="sellerTermsModalTitle">Seller Panel Terms &amp; Conditions</h2>
                        <small class="text-muted">Please read the full terms before accepting.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body sbc-page-content sbc-terms-modal-body" x-ref="termsBody" @scroll.passive="checkTermsScrolled()">
                    @include('marketplace.pages.partials.seller-panel-terms-content')
                    <p class="small text-muted mt-4 mb-0">
                        These terms apply together with our
                        <a href="{{ route('pages.terms') }}" target="_blank" rel="noopener">Terms of Use</a> and
                        <a href="{{ route('pages.privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <small class="text-muted">
                        <span x-show="!termsScrolled"><i class="bi bi-arrow-down-circle me-1"></i>Scroll to the end to accept.</span>
                        <span x-show="termsScrolled" x-cloak class="text-success"><i class="bi bi-check-circle me-1"></i>You have reached the end.</span>
                    </small>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sbc-outline" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-sbc-accent" :disabled="!termsScrolled" @click="acceptTerms()">I have read and agree</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
<style>[x-cloak]{display:none!important}</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/js/form-validation.js') }}"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('manufacturerRegistration', (options) => ({
            step: options.step,
            totalSteps: 3,
            termsRead: options.termsRead,
            termsScrolled: options.termsRead,
            errorCounts: { 1: 0, 2: 0, 3: 0 },
            totalErrors: 0,
            hadServerErrors: false,
            submitting: false,
            modal: null,

            init() {
                const V = window.SbcFormValidation;
                this.$nextTick(() => {
                    this.refreshErrors();
                    this.hadServerErrors = this.totalErrors > 0;
                    if (this.hadServerErrors) {
                        this.$nextTick(() => this.focusFirstError(this.stepEl(this.step)));
                    }
                });
                V.watch(this.$refs.form, () => this.refreshErrors());

                this.modal = bootstrap.Modal.getOrCreateInstance(this.$refs.termsModal);
                this.$refs.termsModal.addEventListener('shown.bs.modal', () => this.checkTermsScrolled());
            },

            stepEl(number) {
                return this.$refs.form.querySelector(`[data-step="${number}"]`);
            },

            refreshErrors() {
                let total = 0;
                for (let n = 1; n <= this.totalSteps; n++) {
                    this.errorCounts[n] = window.SbcFormValidation.errorCount(this.stepEl(n));
                    total += this.errorCounts[n];
                }
                this.totalErrors = total;
            },

            stepsWithErrorsText() {
                const titles = @js($steps);
                const names = Object.keys(this.errorCounts)
                    .filter((n) => this.errorCounts[n] > 0)
                    .map((n) => `Step ${n} (${titles[n]})`);
                return names.length ? `Check: ${names.join(', ')}.` : '';
            },

            focusFirstError(container) {
                const field = container && container.querySelector('.is-invalid');
                if (field) window.SbcFormValidation.focusField(field);
            },

            goTo(number) {
                this.step = number;
                this.$nextTick(() => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            },

            next() {
                const invalid = window.SbcFormValidation.validate(this.stepEl(this.step));
                this.refreshErrors();
                if (invalid.length) {
                    window.SbcFormValidation.focusField(invalid[0]);
                    return;
                }
                this.goTo(Math.min(this.step + 1, this.totalSteps));
            },

            submit(event) {
                const V = window.SbcFormValidation;
                const invalid = V.validate(this.$refs.form);
                this.hadServerErrors = false;
                this.refreshErrors();

                if (invalid.length) {
                    event.preventDefault();
                    const first = invalid[0];
                    this.step = Number(first.closest('[data-step]').dataset.step);
                    this.$nextTick(() => V.focusField(first));
                    return;
                }

                this.submitting = true;
            },

            // ── Terms & Conditions popup ──
            openTerms() {
                this.modal.show();
            },

            onTermsCheckboxClick(event) {
                if (!this.termsRead) {
                    event.preventDefault();
                    this.openTerms();
                }
            },

            checkTermsScrolled() {
                const body = this.$refs.termsBody;
                if (body.scrollTop + body.clientHeight >= body.scrollHeight - 24) {
                    this.termsScrolled = true;
                }
            },

            acceptTerms() {
                this.termsRead = true;
                const checkbox = this.$refs.termsCheckbox;
                checkbox.checked = true;
                checkbox.dispatchEvent(new Event('change', { bubbles: true }));
                this.modal.hide();
            },
        }));
    });
</script>
@endpush
@endsection
