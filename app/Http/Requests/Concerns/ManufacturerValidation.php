<?php

namespace App\Http\Requests\Concerns;

use App\Rules\PhoneNumber;
use Illuminate\Validation\Rule;

/**
 * Validation rules, messages and input normalisation shared by the admin
 * "Add / Edit Manufacturer" form and the public manufacturer registration form,
 * so both sides accept the same data and show the same error messages.
 */
trait ManufacturerValidation
{
    protected function phoneRules(bool $required, string $label = 'phone number'): array
    {
        return [$required ? 'required' : 'nullable', 'string', new PhoneNumber($label)];
    }

    /**
     * A supplier either names a brand or states that the goods are unbranded.
     */
    protected function brandRules(bool $required): array
    {
        return [
            Rule::requiredIf($required && ! $this->boolean('is_unbranded')),
            'nullable', 'string', 'max:255',
        ];
    }

    protected function logoRules(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }

    protected function normalizeManufacturerInput(): void
    {
        $values = [];

        foreach (['phone', 'alternate_phone', 'whatsapp_number'] as $field) {
            if (is_string($this->input($field))) {
                $values[$field] = PhoneNumber::normalize($this->input($field));
            }
        }

        foreach (['gst_number', 'pan_number'] as $field) {
            if (is_string($this->input($field))) {
                $values[$field] = strtoupper(preg_replace('/\s+/', '', $this->input($field)));
            }
        }

        if (is_string($this->input('aadhar_number'))) {
            $values['aadhar_number'] = preg_replace('/[\s\-]/', '', $this->input('aadhar_number'));
        }

        $values['is_unbranded'] = $this->boolean('is_unbranded');

        $this->merge($values);
    }

    /**
     * Trim social link rows and add "https://" to URLs typed without a scheme
     * (e.g. "facebook.com/brand"). This also keeps saved links to http(s) only.
     */
    protected function normalizeSocialLinks(): void
    {
        $links = $this->input('social_links');

        if (! is_array($links)) {
            return;
        }

        foreach ($links as $index => $link) {
            if (! is_array($link)) {
                continue;
            }

            $platform = is_string($link['platform'] ?? null) ? trim($link['platform']) : null;
            $url = is_string($link['url'] ?? null) ? trim($link['url']) : null;

            if (filled($url) && ! preg_match('#^https?://#i', $url)) {
                $url = 'https://'.ltrim(preg_replace('#^[a-z][a-z0-9+.\-]*://#i', '', $url), '/');
            }

            $links[$index] = ['platform' => $platform ?: null, 'url' => $url ?: null];
        }

        $this->merge(['social_links' => $links]);
    }

    /**
     * @return array<string, string>
     */
    protected function manufacturerMessages(): array
    {
        $logoType = 'must be an image file (JPG, PNG or WEBP).';
        $tooLargeForServer = 'could not be uploaded. Please choose a smaller file (max 2 MB).';

        return [
            'contact_person_name.required' => 'Please enter the contact person\'s name.',
            'company_name.required' => 'Please enter the company name.',
            'brand_name.required' => 'Please enter the brand name, or tick "We sell unbranded goods".',

            'email.required' => 'Please enter the business email address.',
            'email.email' => 'Enter a valid email address, e.g. name@company.com.',
            'email.unique' => 'An account with this email address already exists. Please sign in or use a different email.',
            'alternate_email.email' => 'Enter a valid alternate email address, e.g. name@company.com.',

            'phone.required' => 'Please enter the phone number.',
            'phone.unique' => 'This phone number is already registered with another account.',

            'password.required' => 'Please enter a password.',
            'password.confirmed' => 'The password and confirm password fields do not match.',
            'password.min' => 'The password must be at least :min characters.',

            'brand_logo.image' => 'Brand logo '.$logoType,
            'brand_logo.mimes' => 'Brand logo '.$logoType,
            'brand_logo.max' => 'Brand logo must not be larger than 2 MB.',
            'brand_logo.uploaded' => 'Brand logo '.$tooLargeForServer,
            'company_logo.image' => 'Company logo '.$logoType,
            'company_logo.mimes' => 'Company logo '.$logoType,
            'company_logo.max' => 'Company logo must not be larger than 2 MB.',
            'company_logo.uploaded' => 'Company logo '.$tooLargeForServer,

            'business_type.required' => 'Please select a business type.',
            'business_type.enum' => 'Please select a valid business type from the list.',
            'website.url' => 'Enter a full website address starting with http:// or https://.',

            'gst_number.required' => 'Please enter the GST number.',
            'gst_number.size' => 'GST number must be exactly 15 characters, e.g. 22AAAAA0000A1Z5.',
            'gst_number.regex' => 'Enter a valid GST number, e.g. 22AAAAA0000A1Z5.',
            'pan_number.required' => 'Please enter the PAN number.',
            'pan_number.size' => 'PAN must be exactly 10 characters, e.g. ABCDE1234F.',
            'pan_number.regex' => 'Enter a valid PAN in the format ABCDE1234F.',
            'aadhar_number.required' => 'Please enter the Aadhar card number.',
            'aadhar_number.digits' => 'Aadhar number must be exactly 12 digits.',

            'established_year.required' => 'Please enter the year the business was established.',
            'established_year.integer' => 'Established year must be a 4-digit year, e.g. 2015.',
            'established_year.digits' => 'Established year must be a 4-digit year, e.g. 2015.',
            'established_year.min' => 'Established year must be 1800 or later.',
            'established_year.max' => 'Established year cannot be in the future.',
            'employee_count.required' => 'Please enter the number of employees.',
            'employee_count.integer' => 'Number of employees must be a whole number.',
            'employee_count.min' => 'Number of employees must be at least 1.',
            'annual_turnover.numeric' => 'Annual turnover must be a number.',

            'is_product_customizable.required' => 'Please choose whether your products are customizable.',
            'selling_on_other_platforms.required' => 'Please choose whether you sell on other platforms.',
            'nature_of_products.required' => 'Please describe the nature of your products.',
            'manufacturing_location.required' => 'Please enter the manufacturing location.',

            'registered_address.address_line_1.required' => 'Please enter the registered address.',
            'registered_address.city.required' => 'Please enter the city of the registered address.',
            'registered_address.state.required' => 'Please enter the state of the registered address.',
            'registered_address.country.required' => 'Please enter the country of the registered address.',
            'registered_address.postal_code.required' => 'Please enter the postal code of the registered address.',

            'social_links.*.platform.max' => 'The social link platform must not be longer than 50 characters.',
            'social_links.*.url.max' => 'The social link URL must not be longer than 255 characters.',

            // Factory image rules must come before the generic documents.* rules.
            'documents.factory_image.*.image' => 'Factory images must be image files (JPG, PNG or WEBP).',
            'documents.factory_image.*.max' => 'Each factory image must not be larger than 5 MB.',
            'documents.factory_image.*.uploaded' => 'A factory image could not be uploaded. Please choose files under 5 MB.',
            'documents.*.mimes' => 'The :attribute must be a PDF, JPG, PNG or WEBP file.',
            'documents.*.max' => 'The :attribute must not be larger than 5 MB.',
            'documents.*.uploaded' => 'The :attribute could not be uploaded. Please choose a file under 5 MB.',

            'rejection_reason.required_if' => 'Please enter a rejection reason when the status is Rejected.',

            'terms_accepted.accepted' => 'Please read and accept the Seller Terms & Conditions to continue.',
            'declaration_accepted.accepted' => 'Please confirm that the information you provided is accurate.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function manufacturerAttributes(): array
    {
        return [
            'contact_person_name' => 'contact person name',
            'email' => 'business email',
            'phone' => 'phone number',
            'alternate_phone' => 'alternate number',
            'whatsapp_number' => 'WhatsApp number',
            'company_name' => 'company name',
            'brand_name' => 'brand name',
            'brand_logo' => 'brand logo',
            'company_logo' => 'company logo',
            'business_type' => 'business type',
            'gst_number' => 'GST number',
            'pan_number' => 'PAN number',
            'aadhar_number' => 'Aadhar card number',
            'trademark_certificate_number' => 'trademark certificate number',
            'msme_registration_number' => 'MSME registration number',
            'is_product_customizable' => 'product customizable',
            'established_year' => 'established year',
            'employee_count' => 'number of employees',
            'nature_of_products' => 'nature of products',
            'manufacturing_location' => 'manufacturing location',
            'selling_on_other_platforms' => 'selling on other platforms',
            'registered_address.address_line_1' => 'registered address line 1',
            'registered_address.address_line_2' => 'registered address line 2',
            'registered_address.city' => 'registered address city',
            'registered_address.state' => 'registered address state',
            'registered_address.country' => 'registered address country',
            'registered_address.postal_code' => 'registered address postal code',
            'operating_address.address_line_1' => 'operating address line 1',
            'operating_address.city' => 'operating address city',
            'operating_address.state' => 'operating address state',
            'operating_address.postal_code' => 'operating address postal code',
            'factory_address.address_line_1' => 'factory address line 1',
            'factory_address.address_line_2' => 'factory address line 2',
            'factory_address.city' => 'factory city',
            'factory_address.state' => 'factory state',
            'factory_address.country' => 'factory country',
            'factory_address.postal_code' => 'factory postal code',
            'documents.gst_certificate' => 'GST certificate',
            'documents.pan_card' => 'PAN card',
            'documents.business_registration' => 'business registration document',
            'documents.cancelled_cheque' => 'cancelled cheque',
            'documents.address_proof' => 'address proof',
            'documents.factory_image' => 'factory images',
            'social_links.*.platform' => 'social link platform',
            'social_links.*.url' => 'social link URL',
            'approval_status' => 'approval status',
            'rejection_reason' => 'rejection reason',
            'terms_accepted' => 'terms and conditions',
            'declaration_accepted' => 'declaration',
        ];
    }
}
