<?php

namespace App\Http\Requests\Admin;

use App\Enums\BuyerStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuyerStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('buyer.create');
    }

    public function rules(): array
    {
        return $this->baseRules();
    }

    protected function prepareForValidation(): void
    {
        $contacts = array_values(array_filter($this->input('contacts', []), function ($contact, $index) {
            if ($index === 0) {
                return true;
            }

            return collect($contact)->except('is_primary')->filter(fn ($value) => trim((string) $value) !== '')->isNotEmpty();
        }, ARRAY_FILTER_USE_BOTH));

        $this->merge(['contacts' => $contacts]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        $addressRules = [
            'billing_address.address_line_1' => ['required', 'string', 'max:255'],
            'billing_address.address_line_2' => ['nullable', 'string', 'max:255'],
            'billing_address.city' => ['required', 'string', 'max:100'],
            'billing_address.state' => ['required', 'string', 'max:100'],
            'billing_address.country' => ['required', 'string', 'max:100'],
            'billing_address.postal_code' => ['required', 'string', 'max:20'],
            'shipping_address.address_line_1' => ['nullable', 'string', 'max:255'],
            'shipping_address.address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping_address.city' => ['nullable', 'string', 'max:100'],
            'shipping_address.state' => ['nullable', 'string', 'max:100'],
            'shipping_address.country' => ['nullable', 'string', 'max:100'],
            'shipping_address.postal_code' => ['nullable', 'string', 'max:20'],
            'warehouse_address.address_line_1' => ['nullable', 'string', 'max:255'],
            'warehouse_address.address_line_2' => ['nullable', 'string', 'max:255'],
            'warehouse_address.city' => ['nullable', 'string', 'max:100'],
            'warehouse_address.state' => ['nullable', 'string', 'max:100'],
            'warehouse_address.country' => ['nullable', 'string', 'max:100'],
            'warehouse_address.postal_code' => ['nullable', 'string', 'max:20'],
        ];

        return array_merge([
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:buyers,user_id'],
            'company_name' => ['required', 'string', 'max:255'],
            'gst_number' => ['nullable', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'pan_number' => ['nullable', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'business_description' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::enum(BuyerStatus::class)],
            'contacts' => ['required', 'array', 'min:1'],
            'contacts.*.name' => ['required', 'string', 'max:255'],
            'contacts.*.designation' => ['nullable', 'string', 'max:255'],
            'contacts.*.phone' => ['required', 'string', 'max:20'],
            'contacts.*.email' => ['nullable', 'email', 'max:255'],
            'contacts.*.is_primary' => ['nullable', 'boolean'],
        ], $addressRules);
    }

    public function attributes(): array
    {
        return [
            'billing_address.address_line_1' => 'billing address line 1',
            'billing_address.city' => 'billing city',
            'billing_address.state' => 'billing state',
            'billing_address.country' => 'billing country',
            'billing_address.postal_code' => 'billing postal code',
            'contacts.*.name' => 'contact name',
            'contacts.*.phone' => 'contact phone',
        ];
    }
}
