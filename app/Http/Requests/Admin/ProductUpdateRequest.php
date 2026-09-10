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
        $rules['pricing_tiers'] = ['sometimes', 'array'];
        $rules['inventory'] = ['sometimes', 'array'];
        $rules['inventory.stock_quantity'] = ['sometimes', 'integer', 'min:0'];
        $rules['inventory.stock_status'] = ['sometimes', 'in:in_stock,out_of_stock,pre_order'];
        $rules['inventory.lead_time_days'] = ['nullable', 'integer', 'min:0'];
        $rules['inventory.manufacturing_time_days'] = ['nullable', 'integer', 'min:0'];

        return $rules;
    }

    public function withValidator($validator): void
    {
        // Media is optional on update when existing assets are kept.
    }
}
