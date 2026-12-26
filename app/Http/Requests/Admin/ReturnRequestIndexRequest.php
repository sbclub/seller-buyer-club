<?php

namespace App\Http\Requests\Admin;

use App\Enums\ReturnRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnRequestIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('return_request.view');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(ReturnRequestStatus::class)],
            'owner' => ['nullable', 'in:none,me'],
            'sort_by' => ['nullable', 'string'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
