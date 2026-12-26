<?php

namespace App\Http\Requests\Marketplace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Validator;

class MarketplaceProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'uuid'],
            'manufacturer_id' => ['nullable', 'uuid'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'specs' => ['nullable', 'array'],
            'specs.*' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $min = $this->input('min_price');
            $max = $this->input('max_price');

            if ($validator->errors()->isEmpty() && filled($min) && filled($max) && (float) $min > (float) $max) {
                $validator->errors()->add('max_price', 'The maximum price must be the same as or higher than the minimum price.');
            }
        }];
    }

    public function attributes(): array
    {
        return ['min_price' => 'minimum price', 'max_price' => 'maximum price'];
    }

    /**
     * Back to the list with the other filters kept. The rejected values are left out of the
     * address, otherwise the browser would be sent to the same failing page again.
     */
    protected function getRedirectUrl(): string
    {
        $failed = array_map(fn (string $key) => explode('.', $key)[0], array_keys($this->validator->failed()));
        $kept = Arr::except($this->query(), [...$failed, 'min_price', 'max_price', 'page']);

        return route('products.index', array_filter($kept, filled(...)));
    }

    /**
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        return $this->validated();
    }
}
