<?php

namespace App\Http\Requests\Marketplace;

use App\Http\Requests\Concerns\NormalizesPhones;
use App\Rules\PhoneNumber;
use App\Support\UploadLimits;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;
use Throwable;

class ReturnRequestStoreRequest extends FormRequest
{
    use NormalizesPhones;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizePhones('phone');
    }

    public function rules(): array
    {
        $evidence = config('sbc.returns.evidence');

        return [
            'submission_token' => ['nullable', 'uuid'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', new PhoneNumber],
            'order_id' => ['required', 'string', 'max:100'],
            'delivered_at' => ['required', 'date', 'after:2000-01-01'],
            'reason' => ['required', 'string', 'max:5000'],
            'evidence' => ['nullable', 'array', 'max:'.$evidence['max_files']],
            'evidence.*' => ['file', 'mimes:'.implode(',', $evidence['extensions']), 'max:'.$evidence['max_kb']],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->has('delivered_at')) {
                return;
            }

            try {
                $deliveredAt = Carbon::parse($this->input('delivered_at'), config('app.display_timezone'));
            } catch (Throwable) {
                return;
            }

            if ($deliveredAt->isFuture()) {
                $validator->errors()->add('delivered_at', 'The delivery time cannot be in the future.');
            }
        }];
    }

    public function attributes(): array
    {
        return [
            'order_id' => 'order ID',
            'delivered_at' => 'delivery date and time',
            'reason' => 'reason for return / exchange',
            'evidence.*' => 'evidence file',
        ];
    }

    public function messages(): array
    {
        $evidence = config('sbc.returns.evidence');
        $size = UploadLimits::label(UploadLimits::perFileKb($evidence['max_kb']));

        return [
            'evidence.max' => "Attach no more than {$evidence['max_files']} files.",
            'evidence.*.mimes' => 'Attach photos (JPG, PNG, WEBP) or PDF files only.',
            'evidence.*.max' => "Each file must be {$size} or smaller.",
            'evidence.*.uploaded' => "A file could not be uploaded. Each file must be {$size} or smaller.",
        ];
    }
}
