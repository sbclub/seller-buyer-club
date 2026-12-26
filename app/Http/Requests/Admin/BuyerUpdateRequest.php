<?php

namespace App\Http\Requests\Admin;

class BuyerUpdateRequest extends BuyerStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('buyer.update');
    }

    public function rules(): array
    {
        return [
            ...$this->baseRules(),
            'user_id' => ['required', 'integer', $this->eligibleAccount($this->route('buyer'))],
        ];
    }
}
