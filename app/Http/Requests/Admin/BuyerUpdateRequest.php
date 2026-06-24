<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class BuyerUpdateRequest extends BuyerStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('buyer.update');
    }

    public function rules(): array
    {
        $buyer = $this->route('buyer');

        return array_merge($this->baseRules(), [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('buyers', 'user_id')->ignore($buyer?->id),
            ],
        ]);
    }
}
