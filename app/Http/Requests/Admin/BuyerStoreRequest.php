<?php

namespace App\Http\Requests\Admin;

use App\Enums\BuyerStatus;
use App\Models\Buyer;
use App\Models\User;
use App\Rules\PhoneNumber;
use Closure;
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
        return [
            ...$this->baseRules(),
            'account_mode' => ['nullable', 'in:invite,existing'],
            'user_id' => [Rule::requiredIf(! $this->createsAccount()), 'nullable', 'integer', $this->eligibleAccount()],
            'account_name' => [Rule::requiredIf($this->createsAccount()), 'nullable', 'string', 'max:255'],
            'account_email' => [Rule::requiredIf($this->createsAccount()), 'nullable', 'email', 'max:255', Rule::unique('users', 'email')],
        ];
    }

    public function createsAccount(): bool
    {
        return $this->input('account_mode') === 'invite';
    }

    /**
     * The list on the page already leaves these accounts out; this check is what enforces it.
     */
    protected function eligibleAccount(?Buyer $current = null): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($current) {
            if ($current && (int) $value === $current->user_id) {
                return;
            }

            if (! User::query()->eligibleBuyers()->whereKey($value)->exists()) {
                $fail('This account cannot be a buyer. Staff, supplier and already linked accounts are not allowed. Invite the buyer by email instead.');
            }
        };
    }

    protected function prepareForValidation(): void
    {
        $contacts = array_values(array_filter($this->input('contacts', []), function ($contact, $index) {
            if ($index === 0) {
                return true;
            }

            return collect($contact)->except('is_primary')->filter(fn ($value) => trim((string) $value) !== '')->isNotEmpty();
        }, ARRAY_FILTER_USE_BOTH));

        $contacts = array_map(fn (array $contact) => [
            ...$contact,
            'phone' => PhoneNumber::normalize($contact['phone'] ?? null),
        ], array_filter($contacts, 'is_array'));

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
            'contacts.*.phone' => ['required', 'string', new PhoneNumber('contact phone')],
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
            'user_id' => 'buyer account',
            'account_name' => 'account holder name',
            'account_email' => 'invitation email',
        ];
    }
}
