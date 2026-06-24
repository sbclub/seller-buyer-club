<?php

namespace App\Http\Requests\Admin;

use App\Enums\AttributeInputType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CategoryAttributeIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('attribute.view');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'input_type' => ['nullable', new Enum(AttributeInputType::class)],
            'is_active' => ['nullable', 'in:0,1'],
            'is_required' => ['nullable', 'in:0,1'],
            'sort_by' => ['nullable', 'in:name,slug,input_type,sort_order,is_active,created_at'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
