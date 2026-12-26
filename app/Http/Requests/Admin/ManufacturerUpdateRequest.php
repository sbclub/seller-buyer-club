<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class ManufacturerUpdateRequest extends ManufacturerStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manufacturer.update');
    }

    /**
     * Only a draft can be saved as a draft again; a supplier under review keeps its status.
     */
    public function savesDraft(): bool
    {
        return parent::savesDraft() && $this->route('manufacturer')->isDraft();
    }

    public function rules(): array
    {
        $manufacturer = $this->route('manufacturer');

        if ($this->savesDraft()) {
            return $this->draftRules();
        }

        $rules = parent::rules();
        // A supplier that started as a draft has no login until it is invited.
        $rules['user_id'] = [Rule::requiredIf($manufacturer->user_id !== null), 'nullable', 'integer', 'exists:users,id', Rule::unique('manufacturers')->ignore($manufacturer)];
        $rules['company_slug'] = ['nullable', 'string', 'max:255', Rule::unique('manufacturers')->ignore($manufacturer)];
        $rules['password'] = ['nullable', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()];
        $rules['registered_address.address_line_1'] = ['sometimes', 'required', 'string', 'max:255'];
        $rules['registered_address.city'] = ['sometimes', 'required', 'string', 'max:100'];
        $rules['registered_address.state'] = ['sometimes', 'required', 'string', 'max:100'];
        $rules['registered_address.country'] = ['sometimes', 'required', 'string', 'max:100'];
        $rules['registered_address.postal_code'] = ['sometimes', 'required', 'string', 'max:20'];

        return $rules;
    }
}
