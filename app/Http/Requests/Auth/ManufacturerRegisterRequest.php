<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ManufacturerRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $documentMimes = 'mimes:pdf,jpg,jpeg,png,webp';
        $documentMax = 'max:5120';

        return [
            'contact_person_name' => ['required', 'string', 'max:255'],
            'contact_person_designation' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'business_type' => ['required', 'string', 'max:255'],
            'business_description' => ['required', 'string', 'min:30', 'max:2000'],
            'gst_number' => ['required', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'pan_number' => ['required', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'established_year' => ['nullable', 'integer', 'digits:4', 'min:1800', 'max:'.date('Y')],
            'employee_count' => ['nullable', 'integer', 'min:1'],
            'annual_turnover' => ['nullable', 'numeric', 'min:0'],
            'company_logo' => ['nullable', 'image', 'max:2048'],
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
            'documents.gst_certificate' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.pan_card' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.business_registration' => ['nullable', 'file', $documentMimes, $documentMax],
            'documents.factory_image' => ['nullable', 'array'],
            'documents.factory_image.*' => ['file', 'image', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'contact_person_name' => 'contact person name',
            'company_name' => 'company name',
            'business_type' => 'business type',
            'business_description' => 'business description',
            'gst_number' => 'GST number',
            'pan_number' => 'PAN number',
            'registered_address.address_line_1' => 'address line 1',
            'registered_address.city' => 'city',
            'registered_address.state' => 'state',
            'registered_address.country' => 'country',
            'registered_address.postal_code' => 'postal code',
            'documents.gst_certificate' => 'GST certificate',
            'documents.pan_card' => 'PAN card',
            'documents.business_registration' => 'business registration',
            'documents.factory_image' => 'factory images',
        ];
    }
}
