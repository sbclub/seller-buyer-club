<?php

namespace App\Http\Requests\Admin;

use App\Enums\ManufacturerApprovalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManufacturerUpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $manufacturer = $this->route('manufacturer');
        $status = $this->input('approval_status');

        return match ($status) {
            ManufacturerApprovalStatus::Approved->value => $this->user()->can('approve', $manufacturer),
            ManufacturerApprovalStatus::Rejected->value => $this->user()->can('reject', $manufacturer),
            default => $this->user()->can('update', $manufacturer),
        };
    }

    public function rules(): array
    {
        return [
            'approval_status' => ['required', Rule::enum(ManufacturerApprovalStatus::class)->except([ManufacturerApprovalStatus::Draft])],
            'remarks' => ['nullable', 'string', 'max:1000', 'required_if:approval_status,rejected'],
        ];
    }
}
