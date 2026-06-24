<?php

namespace App\Http\Requests\Admin;

use App\Enums\InquiryStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InquiryUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('inquiry.update');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(InquiryStatus::class)],
        ];
    }
}
