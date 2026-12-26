<?php

namespace App\Http\Requests\Admin;

use App\Enums\ManufacturerApprovalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManufacturerIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manufacturer.view');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'approval_status' => ['nullable', Rule::enum(ManufacturerApprovalStatus::class)],
            'queue' => ['nullable', 'in:review'],
            'import_batch_id' => ['nullable', 'uuid'],
            'created_from' => ['nullable', 'date'],
            'created_to' => ['nullable', 'date', 'after_or_equal:created_from'],
            'sort_by' => ['nullable', 'in:company_name,contact_person_name,approval_status,created_at'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
