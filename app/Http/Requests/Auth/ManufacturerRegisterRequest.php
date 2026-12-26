<?php

namespace App\Http\Requests\Auth;

use App\Enums\BusinessType;
use App\Http\Requests\Concerns\ManufacturerValidation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ManufacturerRegisterRequest extends FormRequest
{
    use ManufacturerValidation;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contact_person_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => [...$this->phoneRules(required: true), 'unique:users,phone'],
            'alternate_phone' => $this->phoneRules(required: false, label: 'alternate number'),
            'whatsapp_number' => $this->phoneRules(required: false, label: 'WhatsApp number'),
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'is_unbranded' => ['boolean'],
            'brand_name' => $this->brandRules(required: true),
            'brand_logo' => $this->logoRules(),
            'business_type' => ['required', Rule::enum(BusinessType::class)],
            'gst_number' => ['required', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'pan_number' => ['required', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'aadhar_number' => ['required', 'string', 'digits:12'],
            'trademark_certificate_number' => ['nullable', 'string', 'max:100'],
            'msme_registration_number' => ['nullable', 'string', 'max:100'],
            'established_year' => ['required', 'integer', 'digits:4', 'min:1800', 'max:'.date('Y')],
            'employee_count' => ['required', 'integer', 'min:1'],
            'is_product_customizable' => ['required', 'boolean'],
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
            'nature_of_products' => ['required', 'string', 'max:2000'],
            'manufacturing_location' => ['required', 'string', 'max:255'],
            'selling_on_other_platforms' => ['required', 'boolean'],
            'terms_accepted' => ['accepted'],
            'declaration_accepted' => ['accepted'],
        ];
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

        $values = [
            'terms_accepted' => $this->boolean('terms_accepted'),
            'declaration_accepted' => $this->boolean('declaration_accepted'),
        ];

        // Only cast the Yes/No radios when one was chosen, so "required" still
        // catches an unanswered question instead of silently saving "No".
        foreach (['is_product_customizable', 'selling_on_other_platforms'] as $field) {
            if ($this->filled($field)) {
                $values[$field] = $this->boolean($field);
            }
        }

        $this->merge($values);
    }
}
