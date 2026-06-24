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
@endphp

<x-admin.tab-navigation :tabs="[
    'basic' => 'Basic Info',
    'address' => 'Addresses',
    'business' => 'Tax & Business',
    'documents' => 'Documents',
    'social' => 'Social Links',
    'status' => 'Status',
]">
    <div class="tab-pane fade show active" id="basic" role="tabpanel">
        <x-admin.form-card title="Account & Company" description="Link an existing user and enter company profile details.">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.select name="user_id" label="Linked User Account" required="true" :selected="$manufacturer->user_id">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $manufacturer->user_id) == $user->id)>{{ $user->name }} — {{ $user->email }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-6">
                    <x-admin.input name="company_name" label="Company Name" :value="$manufacturer->company_name" required="true" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="company_slug" label="Company Slug" :value="$manufacturer->company_slug" help="Leave blank to auto-generate." />
                </div>
                <div class="col-md-6">
                    <x-admin.file-upload name="company_logo" label="Company Logo" accept="image/*" help="PNG, JPG or WEBP (max 2MB)" />
                    @if($manufacturer->logoUrl())
                        <div class="mt-2">
                            <img src="{{ $manufacturer->logoUrl() }}" alt="Current logo" class="img-thumbnail" style="max-height:100px">
                            <div class="small text-muted mt-1">Current logo</div>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <x-admin.input name="contact_person_name" label="Contact Person Name" :value="$manufacturer->contact_person_name" required="true" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="contact_person_designation" label="Designation" :value="$manufacturer->contact_person_designation" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="email" label="Business Email" type="email" :value="$manufacturer->email" required="true" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="alternate_email" label="Alternate Email" type="email" :value="$manufacturer->alternate_email" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="phone" label="Phone Number" :value="$manufacturer->phone" required="true" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="alternate_phone" label="Alternate Phone" :value="$manufacturer->alternate_phone" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="website" label="Website" type="url" :value="$manufacturer->website" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="business_type" label="Business Type" :value="$manufacturer->business_type" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="business_description" label="Business Description" :value="$manufacturer->business_description" rows="4" />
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

        <x-admin.form-card title="Factory Address" description="Manufacturing or production facility location.">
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
        <x-admin.form-card title="Tax & Business Details">
            <div class="row g-3">
                <div class="col-md-6"><x-admin.input name="gst_number" label="GST Number" :value="$manufacturer->gst_number" help="15-character GSTIN" /></div>
                <div class="col-md-6"><x-admin.input name="pan_number" label="PAN Number" :value="$manufacturer->pan_number" help="10-character PAN" /></div>
                <div class="col-md-4"><x-admin.input name="established_year" label="Established Year" type="number" :value="$manufacturer->established_year" /></div>
                <div class="col-md-4"><x-admin.input name="employee_count" label="Employee Count" type="number" :value="$manufacturer->employee_count" /></div>
                <div class="col-md-4"><x-admin.input name="annual_turnover" label="Annual Turnover" type="number" :value="$manufacturer->annual_turnover" /></div>
            </div>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="documents" role="tabpanel">
        <x-admin.form-card title="KYC Documents" description="Upload verification documents. Existing files are kept unless replaced.">
            <div class="row g-3">
                <div class="col-md-6"><x-admin.file-upload name="documents[gst_certificate]" label="GST Certificate" accept=".pdf,.jpg,.jpeg,.png,.webp" help="PDF or image, max 5MB" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[pan_card]" label="PAN Card" accept=".pdf,.jpg,.jpeg,.png,.webp" help="PDF or image, max 5MB" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[business_registration]" label="Business Registration" accept=".pdf,.jpg,.jpeg,.png,.webp" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[cancelled_cheque]" label="Cancelled Cheque" accept=".pdf,.jpg,.jpeg,.png,.webp" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[address_proof]" label="Address Proof" accept=".pdf,.jpg,.jpeg,.png,.webp" /></div>
                <div class="col-md-6"><x-admin.file-upload name="documents[factory_image]" label="Factory Images" accept="image/*" :multiple="true" help="Upload one or more factory images" /></div>
            </div>
            @if($manufacturer->exists && $manufacturer->documents->isNotEmpty())
                <hr>
                <h6 class="fw-semibold mb-3">Uploaded Documents</h6>
                <ul class="list-group list-group-flush">
                    @foreach($manufacturer->documents as $document)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>{{ str($document->document_type)->replace('_', ' ')->headline() }} — {{ $document->original_file_name }}</span>
                            <a href="{{ storage_public_url($document->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="social" role="tabpanel" x-data="{ links: {{ Js::from($socialLinks) }} }">
        <x-admin.form-card title="Social Links">
            <template x-for="(link, index) in links" :key="index">
                <div class="row g-2 mb-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Platform</label>
                        <input class="form-control" type="text" :name="`social_links[${index}][platform]`" x-model="link.platform" placeholder="LinkedIn, Facebook, etc.">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">URL</label>
                        <input class="form-control" type="url" :name="`social_links[${index}][url]`" x-model="link.url" placeholder="https://">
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
        <x-admin.form-card title="Approval Status">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.select name="approval_status" label="Status" :selected="old('approval_status', $manufacturer->approval_status?->value ?? 'pending')">
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-6">
                    <x-admin.textarea name="status_remarks" label="Status Remarks" :value="old('status_remarks')" rows="2" help="Recorded in status history when status changes." />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="rejection_reason" label="Rejection Reason" :value="$manufacturer->rejection_reason" rows="3" />
                </div>
            </div>
        </x-admin.form-card>
    </div>
</x-admin.tab-navigation>
