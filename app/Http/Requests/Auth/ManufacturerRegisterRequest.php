<?php

namespace App\Http\Requests\Auth;

use App\Enums\BusinessType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ManufacturerRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contact_person_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'alternate_phone' => ['required', 'string', 'max:20'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_logo' => ['required', 'image', 'max:2048'],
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

    public function attributes(): array
    {
        return [
            'contact_person_name' => 'contact person name',
            'alternate_phone' => 'alternate number',
            'whatsapp_number' => 'WhatsApp number',
            'company_name' => 'company name',
            'brand_name' => 'brand name',
            'brand_logo' => 'brand logo',
            'business_type' => 'business type',
            'gst_number' => 'GST number',
            'pan_number' => 'PAN number',
            'aadhar_number' => 'Aadhar card number',
            'trademark_certificate_number' => 'trademark certificate number',
            'msme_registration_number' => 'MSME registration number',
            'is_product_customizable' => 'product customizable',
            'established_year' => 'established year',
            'employee_count' => 'employees',
            'registered_address.address_line_1' => 'registered address',
            'registered_address.city' => 'city',
            'registered_address.state' => 'state',
            'registered_address.country' => 'country',
            'registered_address.postal_code' => 'postal code',
            'factory_address.address_line_1' => 'factory address',
            'factory_address.city' => 'factory city',
            'factory_address.state' => 'factory state',
            'factory_address.country' => 'factory country',
            'factory_address.postal_code' => 'factory postal code',
            'nature_of_products' => 'nature of products',
            'manufacturing_location' => 'manufacturing location',
            'selling_on_other_platforms' => 'selling on other platforms',
            'terms_accepted' => 'terms and conditions',
            'declaration_accepted' => 'declaration',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_product_customizable' => $this->boolean('is_product_customizable'),
            'selling_on_other_platforms' => $this->boolean('selling_on_other_platforms'),
            'terms_accepted' => $this->boolean('terms_accepted'),
            'declaration_accepted' => $this->boolean('declaration_accepted'),
        ]);
    }
}
