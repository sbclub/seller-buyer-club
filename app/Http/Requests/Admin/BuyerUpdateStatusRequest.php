<?php

namespace App\Http\Requests\Admin;

use App\Enums\BuyerStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuyerUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('buyer.update');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(BuyerStatus::class)],
        ];
    }
}
