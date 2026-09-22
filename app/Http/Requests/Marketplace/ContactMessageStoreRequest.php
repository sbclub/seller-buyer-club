<?php

namespace App\Http\Requests\Marketplace;

use App\Models\ContactMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactMessageStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inquiry_type' => ['required', 'string', Rule::in(array_keys(ContactMessage::inquiryTypeOptions()))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'inquiry_type' => 'role',
            'name' => 'full name',
            'email' => 'business email',
            'phone' => 'phone number',
        ];
    }
}
