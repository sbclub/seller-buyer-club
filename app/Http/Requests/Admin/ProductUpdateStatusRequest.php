<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ProductUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');
        $status = $this->input('status');

        return match ($status) {
            ProductStatus::Approved->value => $this->user()->can('approve', $product),
            ProductStatus::Rejected->value => $this->user()->can('reject', $product),
            default => $this->user()->can('update', $product),
        };
    }

    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(ProductStatus::class)],
            'remarks' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ];
    }
}
