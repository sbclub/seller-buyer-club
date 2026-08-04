<?php

namespace App\Http\Requests\Admin;

use App\Enums\BusinessType;
use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ManufacturerDocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ManufacturerStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manufacturer.create');
    }

    public function rules(): array
    {
        $isCreatingAccount = ! $this->route('manufacturer') && blank($this->input('user_id'));
        $linkedUserId = $this->route('manufacturer')?->user_id ?? $this->input('user_id');

        $addressRules = [
            'registered_address.address_line_1' => ['required', 'string', 'max:255'],
            'registered_address.address_line_2' => ['nullable', 'string', 'max:255'],
            'registered_address.city' => ['required', 'string', 'max:100'],
            'registered_address.state' => ['required', 'string', 'max:100'],
            'registered_address.country' => ['required', 'string', 'max:100'],
            'registered_address.postal_code' => ['required', 'string', 'max:20'],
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
            'company_logo' => ['nullable', 'image', 'max:2048'],
            'brand_name' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'max:255'],
            'brand_logo' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'image', 'max:2048'],
            'contact_person_name' => ['required', 'string', 'max:255'],
            'contact_person_designation' => ['nullable', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($linkedUserId),
            ],
            'alternate_phone' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'max:20'],
            'whatsapp_number' => [Rule::requiredIf($isCreatingAccount), 'nullable', 'string', 'max:20'],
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
            'approval_status' => ['sometimes', Rule::enum(ManufacturerApprovalStatus::class)],
            'rejection_reason' => ['nullable', 'string', 'required_if:approval_status,rejected'],
            'status_remarks' => ['nullable', 'string', 'max:1000'],
            'social_links' => ['nullable', 'array'],
            'social_links.*.platform' => ['required_with:social_links.*.url', 'string', 'max:50'],
            'social_links.*.url' => ['required_with:social_links.*.platform', 'url', 'max:255'],
            'documents.gst_certificate' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.pan_card' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.business_registration' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.cancelled_cheque' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.address_proof' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.factory_image' => ['nullable', 'array'],
            'documents.factory_image.*' => ['file', 'image', 'max:5120'],
        ], $addressRules);
    }

    public function attributes(): array
    {
        return [
            'contact_person_name' => 'name',
            'brand_name' => 'brand name',
            'brand_logo' => 'brand logo',
            'whatsapp_number' => 'WhatsApp number',
            'aadhar_number' => 'Aadhar card number',
            'is_product_customizable' => 'product customizable',
            'nature_of_products' => 'nature of products',
            'manufacturing_location' => 'manufacturing location',
            'selling_on_other_platforms' => 'selling on other platforms',
            'registered_address.address_line_1' => 'address line 1',
            'registered_address.city' => 'city',
            'registered_address.state' => 'state',
            'registered_address.country' => 'country',
            'registered_address.postal_code' => 'postal code',
            'documents.gst_certificate' => 'GST certificate',
            'documents.pan_card' => 'PAN card',
            'documents.business_registration' => 'business registration',
            'documents.cancelled_cheque' => 'cancelled cheque',
            'documents.address_proof' => 'address proof',
            'documents.factory_image' => 'factory images',
        ];
    }

    protected function prepareForValidation(): void
    {
        $booleanFields = [
            'manage_user_account',
            'is_product_customizable',
            'selling_on_other_platforms',
        ];

        $values = [];
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $values[$field] = $this->boolean($field);
            }
        }

        $this->merge($values);
    }
}
