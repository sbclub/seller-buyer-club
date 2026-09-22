<?php

namespace App\Http\Requests\Admin;

use App\Enums\ReturnRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnRequestUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('return_request.update');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ReturnRequestStatus::class)],
        ];
    }
}
