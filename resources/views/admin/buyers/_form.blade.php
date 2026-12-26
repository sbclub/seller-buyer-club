@php
    $billing = old('billing_address', $buyer->billingAddress?->only([
        'address_line_1', 'address_line_2', 'city', 'state', 'country', 'postal_code',
    ]) ?? []);
    $shipping = old('shipping_address', $buyer->shippingAddress?->only([
        'address_line_1', 'address_line_2', 'city', 'state', 'country', 'postal_code',
    ]) ?? []);
    $warehouse = old('warehouse_address', $buyer->addresses->firstWhere('type', 'warehouse')?->only([
        'address_line_1', 'address_line_2', 'city', 'state', 'country', 'postal_code',
    ]) ?? []);
    $contacts = old('contacts', $buyer->contacts->map(fn ($contact) => [
        'name' => $contact->name,
        'designation' => $contact->designation,
        'phone' => $contact->phone,
        'email' => $contact->email,
        'is_primary' => $contact->is_primary,
    ])->values()->all());
    if (empty($contacts)) {
        $contacts = [['name' => '', 'designation' => '', 'phone' => '', 'email' => '', 'is_primary' => true]];
    }
    while (count($contacts) < 3) {
        $contacts[] = ['name' => '', 'designation' => '', 'phone' => '', 'email' => '', 'is_primary' => false];
    }
@endphp

<x-admin.tab-navigation :validate="true" :tabs="[
    'basic' => 'Basic Info',
    'addresses' => 'Addresses',
    'contacts' => 'Contacts',
    'status' => 'Status',
]">
    <div class="tab-pane fade show active" id="basic" role="tabpanel">
        <x-admin.form-card title="Buyer Account" description="Staff and supplier accounts are not listed and cannot be used as a buyer.">
            <div x-data="{ mode: @js(old('account_mode', $buyer->exists ? 'existing' : 'invite')) }">
                @unless($buyer->exists)
                    <div class="d-flex flex-wrap gap-4 mb-3" role="radiogroup" aria-label="Buyer account">
                        <label class="form-check"><input class="form-check-input" type="radio" name="account_mode" value="invite" x-model="mode"> Invite by email</label>
                        <label class="form-check"><input class="form-check-input" type="radio" name="account_mode" value="existing" x-model="mode"> Use an existing account</label>
                    </div>
                    <div class="row g-3" x-show="mode === 'invite'">
                        <div class="col-md-6"><x-admin.input name="account_name" label="Person’s Name" x-bind:required="mode === 'invite'" x-bind:disabled="mode !== 'invite'" /></div>
                        <div class="col-md-6"><x-admin.input name="account_email" label="Email" type="email" x-bind:required="mode === 'invite'" x-bind:disabled="mode !== 'invite'" help="They receive a link to confirm the address and choose their own password." /></div>
                    </div>
                @endunless
                <div class="row g-3" x-show="mode === 'existing'">
                    <div class="col-md-6">
                        <x-admin.select name="user_id" label="Eligible Account" :selected="$buyer->user_id" x-bind:required="mode === 'existing'" x-bind:disabled="mode !== 'existing'" :help="$users->isEmpty() ? 'There are no eligible accounts. Invite the buyer by email instead.' : null">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id', $buyer->user_id) == $user->id)>{{ $user->name }} — {{ $user->email }}</option>
                            @endforeach
                        </x-admin.select>
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Company">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.input name="company_name" label="Company Name" :value="$buyer->company_name" required="true" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="business_type" label="Business Type" :value="$buyer->business_type" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="website" label="Website" type="url" :value="$buyer->website" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="gst_number" label="GST Number" :value="$buyer->gst_number" />
                </div>
                <div class="col-md-6">
                    <x-admin.input name="pan_number" label="PAN Number" :value="$buyer->pan_number" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="business_description" label="Business Description" :value="$buyer->business_description" rows="4" />
                </div>
            </div>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="addresses" role="tabpanel">
        <x-admin.form-card title="Billing Address" description="Primary billing address for invoices.">
            <div class="row g-3">
                <div class="col-12"><x-admin.input name="billing_address[address_line_1]" label="Address Line 1" :value="$billing['address_line_1'] ?? ''" required="true" /></div>
                <div class="col-12"><x-admin.input name="billing_address[address_line_2]" label="Address Line 2" :value="$billing['address_line_2'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="billing_address[city]" label="City" :value="$billing['city'] ?? ''" required="true" /></div>
                <div class="col-md-4"><x-admin.input name="billing_address[state]" label="State" :value="$billing['state'] ?? ''" required="true" /></div>
                <div class="col-md-4"><x-admin.input name="billing_address[postal_code]" label="Postal Code" :value="$billing['postal_code'] ?? ''" required="true" /></div>
                <div class="col-md-6"><x-admin.input name="billing_address[country]" label="Country" :value="$billing['country'] ?? 'India'" required="true" /></div>
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Shipping Address" description="Optional delivery address.">
            <div class="row g-3">
                <div class="col-12"><x-admin.input name="shipping_address[address_line_1]" label="Address Line 1" :value="$shipping['address_line_1'] ?? ''" /></div>
                <div class="col-12"><x-admin.input name="shipping_address[address_line_2]" label="Address Line 2" :value="$shipping['address_line_2'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="shipping_address[city]" label="City" :value="$shipping['city'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="shipping_address[state]" label="State" :value="$shipping['state'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="shipping_address[postal_code]" label="Postal Code" :value="$shipping['postal_code'] ?? ''" /></div>
                <div class="col-md-6"><x-admin.input name="shipping_address[country]" label="Country" :value="$shipping['country'] ?? ''" /></div>
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Warehouse Address" description="Optional warehouse or storage location.">
            <div class="row g-3">
                <div class="col-12"><x-admin.input name="warehouse_address[address_line_1]" label="Address Line 1" :value="$warehouse['address_line_1'] ?? ''" /></div>
                <div class="col-12"><x-admin.input name="warehouse_address[address_line_2]" label="Address Line 2" :value="$warehouse['address_line_2'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="warehouse_address[city]" label="City" :value="$warehouse['city'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="warehouse_address[state]" label="State" :value="$warehouse['state'] ?? ''" /></div>
                <div class="col-md-4"><x-admin.input name="warehouse_address[postal_code]" label="Postal Code" :value="$warehouse['postal_code'] ?? ''" /></div>
                <div class="col-md-6"><x-admin.input name="warehouse_address[country]" label="Country" :value="$warehouse['country'] ?? ''" /></div>
            </div>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="contacts" role="tabpanel">
        <x-admin.form-card title="Contact Persons" description="Add one or more contacts for this buyer account.">
            @foreach($contacts as $index => $contact)
                <div class="border rounded p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <x-admin.input name="contacts[{{ $index }}][name]" label="Name" :value="$contact['name'] ?? ''" :required="$index === 0 ? 'true' : null" />
                        </div>
                        <div class="col-md-6">
                            <x-admin.input name="contacts[{{ $index }}][designation]" label="Designation" :value="$contact['designation'] ?? ''" />
                        </div>
                        <div class="col-md-6">
                            <x-admin.input name="contacts[{{ $index }}][phone]" label="Phone" type="tel" :value="$contact['phone'] ?? ''" :required="$index === 0 ? 'true' : null" :pattern="\App\Rules\PhoneNumber::HTML_PATTERN" :data-msg-pattern="'Enter a valid phone number: '.\App\Rules\PhoneNumber::HINT" />
                        </div>
                        <div class="col-md-6">
                            <x-admin.input name="contacts[{{ $index }}][email]" label="Email" type="email" :value="$contact['email'] ?? ''" />
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="contacts[{{ $index }}][is_primary]" value="1" id="contact-primary-{{ $index }}" @checked($contact['is_primary'] ?? false)>
                                <label class="form-check-label" for="contact-primary-{{ $index }}">Primary contact</label>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <p class="small text-muted mb-0">Leave extra contact rows blank if not needed.</p>
        </x-admin.form-card>
    </div>

    <div class="tab-pane fade" id="status" role="tabpanel">
        <x-admin.form-card title="Account Status">
            <div class="col-md-6">
                <x-admin.select name="status" label="Status" :selected="old('status', $buyer->status?->value ?? 'active')">
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $buyer->status?->value ?? 'active') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-admin.select>
            </div>
        </x-admin.form-card>
    </div>
</x-admin.tab-navigation>
