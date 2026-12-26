<?php

namespace App\Http\Requests\Marketplace;

use App\Http\Requests\Concerns\NormalizesPhones;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class ProductInquiryStoreRequest extends FormRequest
{
    use NormalizesPhones;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizePhones('contact_phone');
    }

    public function rules(): array
    {
        return [
            'submission_token' => ['nullable', 'uuid'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', new PhoneNumber],
            'message' => ['required', 'string', 'max:5000'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100000000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'contact_name' => 'name',
            'contact_email' => 'email',
            'contact_phone' => 'phone number',
        ];
    }
}
