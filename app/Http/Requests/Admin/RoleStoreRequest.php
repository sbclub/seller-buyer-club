<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RoleStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('role.create');
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255', 'unique:roles,name'], 'permissions' => ['sometimes', 'array'], 'permissions.*' => ['string', 'exists:permissions,name']];
    }
}
