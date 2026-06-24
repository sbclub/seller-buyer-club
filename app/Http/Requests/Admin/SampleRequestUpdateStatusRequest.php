<?php

namespace App\Http\Requests\Admin;

use App\Enums\SampleRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SampleRequestUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('sample_request.update');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(SampleRequestStatus::class)],
            'rejection_reason' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ];
    }
}
