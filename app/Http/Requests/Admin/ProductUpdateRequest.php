<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class ProductUpdateRequest extends ProductStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('product.update');
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $rules = parent::rules();
        $rules['slug'] = ['nullable', 'string', 'max:255', Rule::unique('products')->ignore($product)];
        $rules['sku'] = ['required', 'string', 'max:255', Rule::unique('products')->ignore($product)];

        return $rules;
    }
}
