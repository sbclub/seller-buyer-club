<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('user.create');
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone'], 'password' => ['required', 'confirmed', Password::defaults()], 'status' => ['required', 'in:active,pending,suspended,rejected'], 'email_verified' => ['sometimes', 'boolean'], 'roles' => ['sometimes', 'array'], 'roles.*' => ['string', 'exists:roles,name']];
    }
}
