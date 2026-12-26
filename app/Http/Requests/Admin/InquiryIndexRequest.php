<?php

namespace App\Http\Requests\Admin;

use App\Enums\InquiryStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InquiryIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('inquiry.view');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(InquiryStatus::class)],
            'product_id' => ['nullable', 'uuid', 'exists:products,id'],
            'owner' => ['nullable', 'in:none,me'],
            'sort_by' => ['nullable', 'string'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
