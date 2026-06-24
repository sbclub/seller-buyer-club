<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class CategoryAttributeUpdateRequest extends CategoryAttributeStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('attribute.update');
    }

    public function rules(): array
    {
        $attribute = $this->route('categoryAttribute');
        $categoryId = $this->input('category_id', $attribute?->category_id);

        $rules = parent::rules();
        $rules['slug'] = [
            'nullable',
            'string',
            'max:255',
            Rule::unique('category_attributes', 'slug')
                ->where(fn ($query) => $query->where('category_id', $categoryId))
                ->ignore($attribute),
        ];

        return $rules;
    }
}
