<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class RoleUpdateRequest extends RoleStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('role.update');
    }

    public function rules(): array
    {
        $rules = parent::rules();
        $rules['name'] = ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($this->route('role'))];

        return $rules;
    }
}
