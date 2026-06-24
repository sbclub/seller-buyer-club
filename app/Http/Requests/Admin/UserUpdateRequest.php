<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserUpdateRequest extends UserStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('user.update');
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)], 'phone' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user)], 'password' => ['nullable', 'confirmed', Password::defaults()], 'status' => ['required', 'in:active,pending,suspended,rejected'], 'email_verified' => ['sometimes', 'boolean'], 'roles' => ['sometimes', 'array'], 'roles.*' => ['string', 'exists:roles,name']];
    }
}
