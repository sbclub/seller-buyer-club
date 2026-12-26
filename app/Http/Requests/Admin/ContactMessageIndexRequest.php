<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContactMessageStatus;
use App\Models\ContactMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactMessageIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('contact_message.view');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(ContactMessageStatus::class)],
            'inquiry_type' => ['nullable', 'string', Rule::in(array_keys(ContactMessage::inquiryTypeOptions()))],
            'owner' => ['nullable', 'in:none,me'],
            'sort_by' => ['nullable', 'string'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
