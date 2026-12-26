<?php

namespace App\Http\Requests\Marketplace;

use Illuminate\Validation\Rule;

class QuoteRequestStoreRequest extends ProductInquiryStoreRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'company_name' => ['nullable', 'string', 'max:255'],
            'product' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'uuid', Rule::exists('categories', 'id')->where('is_active', true)],
            'search_context' => ['nullable', 'string', 'max:255'],
        ];
    }
}
