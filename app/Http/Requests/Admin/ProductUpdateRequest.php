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
        $rules['sku'] = ['nullable', 'string', 'max:255', Rule::unique('products')->ignore($product)];
        $rules['primary_image'] = ['nullable', 'file', 'image', 'max:2048'];
        $rules['gallery_images'] = ['nullable', 'array'];
        $rules['gallery_images.*'] = ['file', 'image', 'max:2048'];
        $rules['videos'] = ['nullable', 'array'];

        return $rules;
    }
}
