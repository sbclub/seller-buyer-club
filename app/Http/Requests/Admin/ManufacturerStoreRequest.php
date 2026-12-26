<?php

namespace App\Http\Requests\Admin;

use App\Enums\BusinessType;
use App\Enums\ManufacturerApprovalStatus;
use App\Http\Requests\Concerns\ManufacturerValidation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class ManufacturerStoreRequest extends FormRequest
{
    use ManufacturerValidation;

    public function authorize(): bool
    {
        return $this->user()->can('manufacturer.create');
    }

    public function rules(): array
    {
        if ($this->savesDraft()) {
            return $this->draftRules();
        }

        $isCreatingAccount = ! $this->route('manufacturer') && blank($this->input('user_id'));
        $linkedUserId = $this->route('manufacturer')?->user_id ?? $this->input('user_id');

        $addressRules = [
            'registered_address.address_line_1' => ['required', 'string', 'max:255'],
            'registered_address.address_line_2' => ['nullable', 'string', 'max:255'],
            'registered_address.city' => ['required', 'string', 'max:100'],
            'registered_address.state' => ['required', 'string', 'max:100'],
            'registered_address.country' => ['required', 'string', 'max:100'],
            'registered_address.postal_code' => ['required', 'string', 'max:20'],
            ...$this->optionalAddressRules('operating_address'),
            'factory_address.address_line_1' => ['nullable', 'string', 'max:255'],
            'factory_address.address_line_2' => ['nullable', 'string', 'max:255'],
            'factory_address.city' => ['nullable', 'string', 'max:100'],
            'factory_address.state' => ['nullable', 'string', 'max:100'],
            'factory_address.country' => ['nullable', 'string', 'max:100'],
            'factory_address.postal_code' => ['nullable', 'string', 'max:20'],
        ];

        $documentMimes = 'mimes:pdf,jpg,jpeg,png,webp';
        $documentMax = 'max:5120';

        return array_merge([
            'user_id' => ['nullable', 'integer', 'exists:users,id', 'unique:manufacturers,user_id'],
            'manage_user_account' => ['nullable', 'boolean'],
            'password' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'confirmed', Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'company_slug' => ['nullable', 'string', 'max:255', 'unique:manufacturers,company_slug'],
            'company_logo' => $this->logoRules(),
            'is_unbranded' => ['boolean'],
            'brand_name' => $this->brandRules(required: $isCreatingAccount),
            'brand_logo' => $this->logoRules(),
            'contact_person_name' => ['required', 'string', 'max:255'],
            'contact_person_designation' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'intake_notes' => ['nullable', 'string', 'max:5000'],
            'phone' => [
                ...$this->phoneRules(required: true),
                Rule::unique('users', 'phone')->ignore($linkedUserId),
            ],
            'alternate_phone' => $this->phoneRules(required: false, label: 'alternate number'),
            'whatsapp_number' => $this->phoneRules(required: false, label: 'WhatsApp number'),
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($linkedUserId),
            ],
            'alternate_email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'business_type' => $isCreatingAccount
                ? ['required', Rule::enum(BusinessType::class)]
                : ['nullable', 'string', 'max:255'],
            'business_description' => ['nullable', 'string'],
            'gst_number' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'pan_number' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'aadhar_number' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'digits:12'],
            'trademark_certificate_number' => ['nullable', 'string', 'max:100'],
            'msme_registration_number' => ['nullable', 'string', 'max:100'],
            'is_product_customizable' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'boolean'],
            'nature_of_products' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'max:2000'],
            'manufacturing_location' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'max:255'],
            'selling_on_other_platforms' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'boolean'],
            'established_year' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'integer', 'digits:4', 'min:1800', 'max:'.date('Y')],
            'employee_count' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'integer', 'min:1'],
            'annual_turnover' => ['nullable', 'numeric', 'min:0'],
            'approval_status' => ['sometimes', Rule::enum(ManufacturerApprovalStatus::class)->except([ManufacturerApprovalStatus::Draft])],
            'rejection_reason' => ['nullable', 'string', 'required_if:approval_status,rejected'],
            'status_remarks' => ['nullable', 'string', 'max:1000'],
            'social_links' => ['nullable', 'array'],
            // Social links are optional and never block saving: rows without both a platform and a
            // URL are skipped when saving, and a missing "https://" is added (normalizeSocialLinks).
            'social_links.*.platform' => ['nullable', 'string', 'max:50'],
            'social_links.*.url' => ['nullable', 'string', 'max:255'],
            'documents.gst_certificate' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.pan_card' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.business_registration' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.cancelled_cheque' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.address_proof' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.factory_image' => ['nullable', 'array'],
            'documents.factory_image.*' => ['file', 'image', 'max:5120'],
        ], $addressRules);
    }

    /**
     * "Save draft" keeps whatever is known so far. Only the company name is needed to find
     * the record again; anything else that was typed must still be in a valid format.
     */
    public function savesDraft(): bool
    {
        return $this->boolean('save_as_draft');
    }

    /**
     * @return array<string, mixed>
     */
    protected function draftRules(): array
    {
        $manufacturer = $this->route('manufacturer');

        return [
            'save_as_draft' => ['boolean'],
            'company_name' => ['required', 'string', 'max:255'],
            'company_slug' => ['nullable', 'string', 'max:255', Rule::unique('manufacturers')->ignore($manufacturer)],
            'company_logo' => $this->logoRules(),
            'is_unbranded' => ['boolean'],
            'brand_name' => $this->brandRules(required: false),
            'brand_logo' => $this->logoRules(),
            'contact_person_name' => ['nullable', 'string', 'max:255'],
            'contact_person_designation' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'intake_notes' => ['nullable', 'string', 'max:5000'],
            'phone' => [...$this->phoneRules(required: false), Rule::unique('users', 'phone')->ignore($manufacturer?->user_id)],
            'alternate_phone' => $this->phoneRules(required: false, label: 'alternate number'),
            'whatsapp_number' => $this->phoneRules(required: false, label: 'WhatsApp number'),
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($manufacturer?->user_id)],
            'alternate_email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'business_description' => ['nullable', 'string'],
            'gst_number' => ['nullable', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'pan_number' => ['nullable', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'aadhar_number' => ['nullable', 'string', 'digits:12'],
            'trademark_certificate_number' => ['nullable', 'string', 'max:100'],
            'msme_registration_number' => ['nullable', 'string', 'max:100'],
            'is_product_customizable' => ['nullable', 'boolean'],
            'nature_of_products' => ['nullable', 'string', 'max:2000'],
            'manufacturing_location' => ['nullable', 'string', 'max:255'],
            'selling_on_other_platforms' => ['nullable', 'boolean'],
            'established_year' => ['nullable', 'integer', 'digits:4', 'min:1800', 'max:'.date('Y')],
            'employee_count' => ['nullable', 'integer', 'min:1'],
            'annual_turnover' => ['nullable', 'numeric', 'min:0'],
            'social_links' => ['nullable', 'array'],
            'social_links.*.platform' => ['nullable', 'string', 'max:50'],
            'social_links.*.url' => ['nullable', 'string', 'max:255'],
            'documents.gst_certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'documents.pan_card' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'documents.business_registration' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'documents.cancelled_cheque' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'documents.address_proof' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'documents.factory_image' => ['nullable', 'array'],
            'documents.factory_image.*' => ['file', 'image', 'max:5120'],
            ...$this->optionalAddressRules('registered_address'),
            ...$this->optionalAddressRules('operating_address'),
            ...$this->optionalAddressRules('factory_address'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function optionalAddressRules(string $prefix): array
    {
        return [
            "{$prefix}.address_line_1" => ['nullable', 'string', 'max:255'],
            "{$prefix}.address_line_2" => ['nullable', 'string', 'max:255'],
            "{$prefix}.city" => ['nullable', 'string', 'max:100'],
            "{$prefix}.state" => ['nullable', 'string', 'max:100'],
            "{$prefix}.country" => ['nullable', 'string', 'max:100'],
            "{$prefix}.postal_code" => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * Choosing Approved or Rejected on the form needs the same permission as the status action.
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            $status = $this->input('approval_status');
            $current = $this->route('manufacturer')?->approval_status?->value;
            $permission = [
                ManufacturerApprovalStatus::Approved->value => 'manufacturer.approve',
                ManufacturerApprovalStatus::Rejected->value => 'manufacturer.reject',
            ][$status] ?? null;

            if (! $this->savesDraft() && $permission && $status !== $current && ! $this->user()->can($permission)) {
                $validator->errors()->add('approval_status', 'You do not have permission to set this approval status.');
            }
        }];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated();

        if ($this->savesDraft()) {
            unset($data['save_as_draft']);
            $data['approval_status'] = ManufacturerApprovalStatus::Draft->value;
        }

        return data_get($data, $key, $default);
    }

    public function messages(): array
    {
        return $this->manufacturerMessages();
    }

    public function attributes(): array
    {
        return $this->manufacturerAttributes();
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeManufacturerInput();
        $this->normalizeSocialLinks();

        $booleanFields = [
            'manage_user_account',
            'is_product_customizable',
            'selling_on_other_platforms',
        ];

        $values = [];
        foreach ($booleanFields as $field) {
            if ($this->filled($field)) {
                $values[$field] = $this->boolean($field);
            }
        }

        $this->merge($values);
    }
}
