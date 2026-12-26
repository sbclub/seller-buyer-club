<?php

namespace App\Http\Requests\Admin;

use App\Enums\AttributeInputType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CategoryAttributeStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('attribute.create');
    }

    public function rules(): array
    {
        $categoryId = $this->input('category_id');
        $inputType = $this->input('input_type');
        $requiresOptions = in_array($inputType, [
            AttributeInputType::Select->value,
            AttributeInputType::MultiSelect->value,
            AttributeInputType::Radio->value,
            AttributeInputType::Checkbox->value,
            AttributeInputType::Color->value,
        ], true);

        return [
            'category_id' => ['required', 'uuid', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('category_attributes', 'slug')->where(fn ($query) => $query->where('category_id', $categoryId)),
            ],
            'input_type' => ['required', new Enum(AttributeInputType::class)],
            'is_required' => ['sometimes', 'boolean'],
            'is_filterable' => ['sometimes', 'boolean'],
            'is_variant' => ['sometimes', 'boolean'],
            'applies_to_children' => ['sometimes', 'boolean'],
            'unit' => ['nullable', 'string', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'options' => [$requiresOptions ? 'required' : 'nullable', 'array', $requiresOptions ? 'min:1' : ''],
            'options.*.label' => ['required_with:options', 'string', 'max:255'],
            'options.*.value' => ['required_with:options', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        foreach (['is_required', 'is_filterable', 'is_variant', 'applies_to_children', 'is_active'] as $field) {
            if ($this->has($field)) {
                $this->merge([
                    $field => filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN),
                ]);
            }
        }
    }
}
