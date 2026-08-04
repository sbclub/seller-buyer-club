<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class ManufacturerUpdateRequest extends ManufacturerStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manufacturer.update');
    }

    public function rules(): array
    {
        $manufacturer = $this->route('manufacturer');

        $rules = parent::rules();
        $rules['user_id'] = ['required', 'integer', 'exists:users,id', Rule::unique('manufacturers')->ignore($manufacturer)];
        $rules['company_slug'] = ['nullable', 'string', 'max:255', Rule::unique('manufacturers')->ignore($manufacturer)];
        $rules['brand_logo'] = ['nullable', 'image', 'max:2048'];
        $rules['password'] = ['nullable', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()];
        $rules['registered_address.address_line_1'] = ['sometimes', 'required', 'string', 'max:255'];
        $rules['registered_address.city'] = ['sometimes', 'required', 'string', 'max:100'];
        $rules['registered_address.state'] = ['sometimes', 'required', 'string', 'max:100'];
        $rules['registered_address.country'] = ['sometimes', 'required', 'string', 'max:100'];
        $rules['registered_address.postal_code'] = ['sometimes', 'required', 'string', 'max:20'];

        return $rules;
    }
}
