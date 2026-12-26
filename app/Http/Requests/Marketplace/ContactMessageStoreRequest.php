<?php

namespace App\Http\Requests\Marketplace;

use App\Http\Requests\Concerns\NormalizesPhones;
use App\Models\ContactMessage;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactMessageStoreRequest extends FormRequest
{
    use NormalizesPhones;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizePhones('phone');
    }

    public function rules(): array
    {
        return [
            'submission_token' => ['nullable', 'uuid'],
            'inquiry_type' => ['required', 'string', Rule::in(array_keys(ContactMessage::inquiryTypeOptions()))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', new PhoneNumber],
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
