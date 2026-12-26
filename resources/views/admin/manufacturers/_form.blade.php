@php
    $registered = old('registered_address', $manufacturer->registeredAddress?->only([
        'address_line_1', 'address_line_2', 'city', 'state', 'country', 'postal_code',
    ]) ?? []);
    $factory = old('factory_address', $manufacturer->factoryAddress?->only([
        'address_line_1', 'address_line_2', 'city', 'state', 'country', 'postal_code',
    ]) ?? []);
    $socialLinks = old('social_links', $manufacturer->socialLinks->map(fn ($link) => $link->only(['platform', 'url']))->values()->all());
    if (empty($socialLinks)) {
        $socialLinks = [['platform' => '', 'url' => '']];
    }
    $socialLinkErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'social_links.'))
        ->map(fn ($messages) => $messages[0])
        ->all();

    // Client-side format checks; the server applies the same rules (see ManufacturerValidation).
    $phonePattern = \App\Rules\PhoneNumber::HTML_PATTERN;
    $phoneHint = \App\Rules\PhoneNumber::HINT.' A number made of zeroes cannot be used.';
    $operating = old('operating_address', $manufacturer->operatingAddress?->only([
        'address_line_1', 'address_line_2', 'city', 'state', 'country', 'postal_code',
    ]) ?? []);
    // A private draft has no login yet; the supplier sets a password through the invitation.
    $isDraft = $manufacturer->exists && $manufacturer->isDraft();
    $hasLogin = ! $manufacturer->exists || $manufacturer->user_id !== null;
    $statusOptions = collect($statuses)->reject(fn ($status) => $status === \App\Enums\ManufacturerApprovalStatus::Draft);
@endphp

<x-admin.tab-navigation :validate="true" :tabs="[
    'basic' => 'Basic Info',
    'address' => 'Addresses',
    'business' => 'Tax & Business',
    'documents' => 'Documents',
    'social' => 'Social Links',
    'status' => 'Status',
]">
    <div class="tab-pane fade show active" id="basic" role="tabpanel">
        @if($manufacturer->user_id)
            <input type="hidden" name="user_id" value="{{ $manufacturer->user_id }}">
        @endif
        @if($hasLogin)
            <input type="hidden" name="manage_user_account" value="1">
        @endif

        <x-admin.form-card title="Contact & Login" :description="! $hasLogin ? 'This supplier has no login yet. Send an activation invitation from the supplier page when they are ready.' : ($manufacturer->exists ? 'Update the manufacturer login details or set a new password.' : 'These details create the login account. For a private draft no account is created and the password can stay empty.')">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.input name="owner_name" label="Owner Name (optional)" :value="$manufacturer->owner_name" help="Fill this in only when the owner is a different person from the contact." />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="contact_person_name" label="Contact Person Name" :value="$manufacturer->contact_person_name" required="true" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="email" label="Business Email / Login Email" type="email" :value="$manufacturer->email" required="true" data-label="Business Email" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="phone" label="Phone Number" type="tel" :value="$manufacturer->phone" required="true" :pattern="$phonePattern" data-msg-pattern="Enter a valid phone number: {{ $phoneHint }}" help="Primary contact number. Also used to identify the login account." />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="alternate_phone" label="Alternate Number (optional)" type="tel" :value="$manufacturer->alternate_phone" :pattern="$phonePattern" data-msg-pattern="Enter a valid alternate number: {{ $phoneHint }}" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="whatsapp_number" label="WhatsApp Number (optional)" type="tel" :value="$manufacturer->whatsapp_number" :pattern="$phonePattern" data-msg-pattern="Enter a valid WhatsApp number: {{ $phoneHint }}" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="contact_person_designation" label="Designation (optional)" :value="$manufacturer->contact_person_designation" />
                </div>
                @if($hasLogin)
                <div class="col-md-6">
                    <x-admin.input name="password" label="{{ $manufacturer->exists ? 'New Password (optional)' : 'Password' }}" type="password" :required="!$manufacturer->exists" help="Minimum 8 characters. On edit, leave blank to keep the existing password." />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="password_confirmation" label="Confirm Password" type="password" :required="!$manufacturer->exists" data-match="password" data-msg-match="The password and confirm password fields do not match." />
                </div>
                @endif
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Company Profile" description="The same company and brand information collected during frontend registration.">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.input name="company_name" label="Company Name" :value="$manufacturer->company_name" required="true" data-required-for-draft="" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="company_slug" label="Company Slug" :value="$manufacturer->company_slug" help="Leave blank to auto-generate." />
                </div>
                <div class="col-md-6" x-data="{ unbranded: @js((bool) old('is_unbranded', $manufacturer->is_unbranded)) }">
                    <div class="form-group mb-3">
                        <label for="brand_name" class="form-label fw-medium text-dark">Brand Name @unless($manufacturer->exists)<span class="text-danger" x-show="!unbranded">*</span>@endunless</label>
                        <input type="text" id="brand_name" name="brand_name" @class(['form-control', 'is-invalid' => $errors->has('brand_name')]) value="{{ old('brand_name', $manufacturer->brand_name) }}" maxlength="255" :disabled="unbranded" @unless($manufacturer->exists) :required="!unbranded" @endunless>
                        @error('brand_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="is_unbranded" name="is_unbranded" value="1" x-model="unbranded">
                            <label class="form-check-label" for="is_unbranded">Unbranded – products are sold without a brand name</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <x-admin.select name="business_type" label="Business Type" :selected="$manufacturer->business_type" :required="!$manufacturer->exists">
                        @foreach(\App\Enums\BusinessType::cases() as $type)
                            <option value="{{ $type->value }}" @selected((string) old('business_type', $manufacturer->business_type) === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-6">
                    <x-admin.file-upload name="brand_logo" label="Brand Logo (optional)" accept=".jpg,.jpeg,.png,.webp" :max-size="2 * 1024 * 1024" :existing-images="$manufacturer->brandLogoUrl() ? [$manufacturer->brandLogoUrl()] : []" help="PNG, JPG or WEBP (max 2MB). If no logo is uploaded, the default SBC logo is shown." />
                </div>
                <div class="col-md-6">
                    <x-admin.file-upload name="company_logo" label="Company Logo (optional)" accept=".jpg,.jpeg,.png,.webp" :max-size="2 * 1024 * 1024" :existing-images="$manufacturer->companyLogoUrl() ? [$manufacturer->companyLogoUrl()] : []" help="PNG, JPG or WEBP (max 2MB)" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="alternate_email" label="Alternate Email (optional)" type="email" :value="$manufacturer->alternate_email" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="website" label="Website (optional)" type="url" :value="$manufacturer->website" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="business_description" label="Business Description (optional)" :value="$manufacturer->business_description" rows="4" />
                </div>
            </div>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="address" role="tabpanel">
        <x-admin.form-card title="Registered Address" description="Primary business address for correspondence.">
            <div class="row g-3">
                <div class="col-12"><x-admin.input name="registered_address[address_line_1]" label="Address Line 1" :value="$registered['address_line_1'] ?? ''" required="true" /></div>
                <div class="col-12"><x-admin.input name="registered_address[address_line_2]" label="Address Line 2" :value="$registered['address_line_2'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="registered_address[city]" label="City" :value="$registered['city'] ?? ''" required="true" /></div>
                <div class="col-md-4"><x-admin.input name="registered_address[state]" label="State" :value="$registered['state'] ?? ''" required="true" /></div>
                <div class="col-md-4"><x-admin.input name="registered_address[postal_code]" label="Postal Code" :value="$registered['postal_code'] ?? ''" required="true" /></div>
                <div class="col-md-6"><x-admin.input name="registered_address[country]" label="Country" :value="$registered['country'] ?? 'India'" required="true" /></div>
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Operating Address (optional)" description="Office or showroom, when it differs from the registered address.">
            <div class="row g-3">
                <div class="col-12"><x-admin.input name="operating_address[address_line_1]" label="Address Line 1" :value="$operating['address_line_1'] ?? ''" /></div>
                <div class="col-12"><x-admin.input name="operating_address[address_line_2]" label="Address Line 2" :value="$operating['address_line_2'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="operating_address[city]" label="City" :value="$operating['city'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="operating_address[state]" label="State" :value="$operating['state'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="operating_address[postal_code]" label="Postal Code" :value="$operating['postal_code'] ?? ''" /></div>
                <div class="col-md-6"><x-admin.input name="operating_address[country]" label="Country" :value="$operating['country'] ?? ''" /></div>
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Factory Address (optional)" description="Manufacturing or production facility location.">
            <div class="row g-3">
                <div class="col-12"><x-admin.input name="factory_address[address_line_1]" label="Address Line 1" :value="$factory['address_line_1'] ?? ''" /></div>
                <div class="col-12"><x-admin.input name="factory_address[address_line_2]" label="Address Line 2" :value="$factory['address_line_2'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="factory_address[city]" label="City" :value="$factory['city'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="factory_address[state]" label="State" :value="$factory['state'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="factory_address[postal_code]" label="Postal Code" :value="$factory['postal_code'] ?? ''" /></div>
                <div class="col-md-6"><x-admin.input name="factory_address[country]" label="Country" :value="$factory['country'] ?? 'India'" /></div>
            </div>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="business" role="tabpanel">
        <x-admin.form-card title="Tax, Identity & Business Details" description="Registration identifiers and operating details from the manufacturer application.">
            <div class="row g-3">
                <div class="col-md-6"><x-admin.input name="gst_number" label="GST Number" :value="$manufacturer->gst_number" :required="!$manufacturer->exists" help="15-character GSTIN, e.g. 22AAAAA0000A1Z5" maxlength="15" style="text-transform:uppercase" pattern="[0-9]{2}[A-Za-z]{5}[0-9]{4}[A-Za-z][1-9A-Za-z][Zz][0-9A-Za-z]" data-msg-pattern="Enter a valid GST number, e.g. 22AAAAA0000A1Z5." /></div>
                <div class="col-md-6"><x-admin.input name="pan_number" label="PAN Number" :value="$manufacturer->pan_number" :required="!$manufacturer->exists" help="10-character PAN, e.g. ABCDE1234F" maxlength="10" style="text-transform:uppercase" pattern="[A-Za-z]{5}[0-9]{4}[A-Za-z]" data-msg-pattern="Enter a valid PAN in the format ABCDE1234F." /></div>
                <div class="col-md-6"><x-admin.input name="aadhar_number" label="Aadhar Card Number" :value="$manufacturer->aadhar_number" :required="!$manufacturer->exists" help="12 digits" inputmode="numeric" pattern="[0-9]{4}[\s\-]?[0-9]{4}[\s\-]?[0-9]{4}" data-msg-pattern="Aadhar number must be exactly 12 digits." /></div>
                <div class="col-md-6"><x-admin.input name="trademark_certificate_number" label="Trademark Certificate Number (optional)" :value="$manufacturer->trademark_certificate_number" /></div>
                <div class="col-md-6"><x-admin.input name="msme_registration_number" label="MSME Registration Number (optional)" :value="$manufacturer->msme_registration_number" /></div>
                <div class="col-md-3"><x-admin.input name="established_year" label="Established Year" type="number" :value="$manufacturer->established_year" :required="!$manufacturer->exists" min="1800" :max="date('Y')" data-msg-min="Established year must be 1800 or later." data-msg-max="Established year cannot be in the future." /></div>
                <div class="col-md-3"><x-admin.input name="employee_count" label="Employee Count" type="number" :value="$manufacturer->employee_count" :required="!$manufacturer->exists" min="1" data-msg-min="Number of employees must be at least 1." /></div>
                <div class="col-md-4"><x-admin.input name="annual_turnover" label="Annual Turnover (optional)" type="number" :value="$manufacturer->annual_turnover" min="0" step="0.01" /></div>
                <div class="col-md-8"><x-admin.input name="manufacturing_location" label="Manufacturing Location" :value="$manufacturer->manufacturing_location" :required="!$manufacturer->exists" placeholder="e.g. Pune, Maharashtra" /></div>
                <div class="col-12"><x-admin.textarea name="nature_of_products" label="Nature of Products" :value="$manufacturer->nature_of_products" rows="3" :required="!$manufacturer->exists" placeholder="e.g. Textiles, Electronics, Furniture..." /></div>

                <div class="col-md-6" data-field-group>
                    <label class="form-label fw-medium text-dark d-block">Is the Product Customizable? @unless($manufacturer->exists)<span class="text-danger">*</span>@endunless</label>
                    @php $customizable = old('is_product_customizable', $manufacturer->is_product_customizable === null ? null : (int) $manufacturer->is_product_customizable); @endphp
                    <div class="d-flex gap-4 pt-2">
                        <label class="form-check"><input @class(['form-check-input', 'is-invalid' => $errors->has('is_product_customizable')]) type="radio" name="is_product_customizable" value="1" @checked((string) $customizable === '1') @required(!$manufacturer->exists) data-msg-required="Please choose whether the products are customizable."> Yes</label>
                        <label class="form-check"><input @class(['form-check-input', 'is-invalid' => $errors->has('is_product_customizable')]) type="radio" name="is_product_customizable" value="0" @checked((string) $customizable === '0') @required(!$manufacturer->exists)> No</label>
                    </div>
                    @error('is_product_customizable')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6" data-field-group>
                    <label class="form-label fw-medium text-dark d-block">Selling on Other Platforms? @unless($manufacturer->exists)<span class="text-danger">*</span>@endunless</label>
                    @php $sellingElsewhere = old('selling_on_other_platforms', $manufacturer->selling_on_other_platforms === null ? null : (int) $manufacturer->selling_on_other_platforms); @endphp
                    <div class="d-flex gap-4 pt-2">
                        <label class="form-check"><input @class(['form-check-input', 'is-invalid' => $errors->has('selling_on_other_platforms')]) type="radio" name="selling_on_other_platforms" value="1" @checked((string) $sellingElsewhere === '1') @required(!$manufacturer->exists) data-msg-required="Please choose whether the manufacturer sells on other platforms."> Yes</label>
                        <label class="form-check"><input @class(['form-check-input', 'is-invalid' => $errors->has('selling_on_other_platforms')]) type="radio" name="selling_on_other_platforms" value="0" @checked((string) $sellingElsewhere === '0') @required(!$manufacturer->exists)> No</label>
                    </div>
                    @error('selling_on_other_platforms')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="documents" role="tabpanel">
        <x-admin.form-card title="KYC Documents" description="Upload verification documents. Existing files are kept unless replaced.">
            <div class="row g-3">
                <div class="col-md-6"><x-admin.file-upload name="documents[gst_certificate]" :max-size="5 * 1024 * 1024" label="GST Certificate" accept=".pdf,.jpg,.jpeg,.png,.webp" help="PDF or image, max 5MB" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[pan_card]" :max-size="5 * 1024 * 1024" label="PAN Card" accept=".pdf,.jpg,.jpeg,.png,.webp" help="PDF or image, max 5MB" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[business_registration]" :max-size="5 * 1024 * 1024" label="Business Registration" accept=".pdf,.jpg,.jpeg,.png,.webp" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[cancelled_cheque]" :max-size="5 * 1024 * 1024" label="Cancelled Cheque" accept=".pdf,.jpg,.jpeg,.png,.webp" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[address_proof]" :max-size="5 * 1024 * 1024" label="Address Proof" accept=".pdf,.jpg,.jpeg,.png,.webp" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[factory_image]" label="Factory Images" accept=".jpg,.jpeg,.png,.webp" :multiple="true" :max-size="5 * 1024 * 1024" help="Upload one or more factory images (max 5MB each)" /></div>
            </div>
            @if($manufacturer->exists && $manufacturer->documents->isNotEmpty())
                <hr>
                <h6 class="fw-semibold mb-3">Uploaded Documents</h6>
                <ul class="list-group list-group-flush">
                    @foreach($manufacturer->documents as $document)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>{{ str($document->document_type)->replace('_', ' ')->headline() }} — {{ $document->original_file_name }}</span>
                            <a href="{{ $document->viewUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">View</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="social" role="tabpanel" x-data="{ links: {{ Js::from($socialLinks) }}, errors: {{ Js::from($socialLinkErrors) }} }">
        <x-admin.form-card title="Social Links (optional)" description="Add any links you have. Rows without both a platform and a URL are ignored, and https:// is added automatically if missing.">
            <template x-for="(link, index) in links" :key="index">
                <div class="row g-2 mb-2 align-items-end">
                    <div class="col-md-4" data-field-group>
                        <label class="form-label">Platform</label>
                        <input class="form-control" :class="{ 'is-invalid': errors[`social_links.${index}.platform`] }" type="text" :name="`social_links[${index}][platform]`" x-model="link.platform" placeholder="LinkedIn, Facebook, etc." maxlength="50" data-label="Platform">
                        <template x-if="errors[`social_links.${index}.platform`]">
                            <div class="invalid-feedback d-block" x-text="errors[`social_links.${index}.platform`]"></div>
                        </template>
                    </div>
                    <div class="col-md-7" data-field-group>
                        <label class="form-label">URL</label>
                        <input class="form-control" :class="{ 'is-invalid': errors[`social_links.${index}.url`] }" type="text" inputmode="url" :name="`social_links[${index}][url]`" x-model="link.url" placeholder="e.g. linkedin.com/company/your-brand" maxlength="255" data-label="URL">
                        <template x-if="errors[`social_links.${index}.url`]">
                            <div class="invalid-feedback d-block" x-text="errors[`social_links.${index}.url`]"></div>
                        </template>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100" @click="links.splice(index, 1)" x-show="links.length > 1"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            </template>
            <button type="button" class="btn btn-sm btn-outline-primary" @click="links.push({platform:'',url:''})"><i class="bi bi-plus-lg me-1"></i> Add Link</button>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="status" role="tabpanel">
        <x-admin.form-card title="Approval Status" :description="$isDraft || ! $manufacturer->exists ? 'Used by the main save button. “Save as private draft” ignores this choice and keeps the supplier private.' : null">
            <div class="row g-3">
                @php $currentStatus = old('approval_status', $isDraft || ! $manufacturer->exists ? 'pending' : $manufacturer->approval_status->value); @endphp
                <div class="col-md-6">
                    <x-admin.select name="approval_status" label="Status" :selected="$currentStatus" :placeholder="null">
                        @foreach($statusOptions as $status)
                            <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-6">
                    <x-admin.textarea name="status_remarks" label="Status Remarks" :value="old('status_remarks')" rows="2" help="Recorded in status history when status changes." />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="rejection_reason" label="Rejection Reason" :value="$manufacturer->rejection_reason" rows="3" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="intake_notes" label="Intake Notes (staff only)" :value="$manufacturer->intake_notes" rows="3" help="Open questions from the intake sheet. Never shown to the supplier or on the marketplace." />
                </div>
            </div>
        </x-admin.form-card>
    </div>
</x-admin.tab-navigation>
