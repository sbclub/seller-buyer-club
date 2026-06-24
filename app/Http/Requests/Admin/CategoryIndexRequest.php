<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('category.view');
    }

    public function rules(): array
    {
        $parentRules = ['nullable', 'string'];

        if ($this->input('parent_id') === 'root') {
            $parentRules[] = 'in:root';
        } elseif (filled($this->input('parent_id'))) {
            $parentRules[] = 'uuid';
            $parentRules[] = 'exists:categories,id';
        }

        return [
            'search' => ['nullable', 'string', 'max:255'],
            'parent_id' => $parentRules,
            'is_active' => ['nullable', 'in:0,1'],
            'created_from' => ['nullable', 'date'],
            'created_to' => ['nullable', 'date', 'after_or_equal:created_from'],
            'sort_by' => ['nullable', 'in:name,slug,sort_order,is_active,created_at'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
