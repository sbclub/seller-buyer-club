<?php

namespace Tests\Feature;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Manufacturer;
use App\Models\User;
use Database\Seeders\PermissionsSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

/**
 * Optional contact numbers, optional brand logo with the SBC fallback, and the
 * validation messages shared by the admin form and the public registration form.
 */
class ManufacturerOptionalFieldsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([PermissionsSeeder::class, SuperAdminSeeder::class]);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_registration_succeeds_with_only_the_primary_phone_and_no_brand_logo(): void
    {
        $payload = $this->registrationPayload();
        unset($payload['alternate_phone'], $payload['whatsapp_number'], $payload['brand_logo']);

        $this->post(route('register.manufacturer.store'), $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('manufacturer.pending'));

        $manufacturer = Manufacturer::where('email', 'optional@newmfg.in')->firstOrFail();

        $this->assertNull($manufacturer->alternate_phone);
        $this->assertNull($manufacturer->whatsapp_number);
        $this->assertNull($manufacturer->brand_logo);
        $this->assertFalse($manufacturer->hasCustomLogo());
        $this->assertSame(Manufacturer::defaultLogoUrl(), $manufacturer->logoUrl());
    }

    public function test_registration_requires_the_primary_phone_with_a_clear_message(): void
    {
        $payload = $this->registrationPayload(['phone' => '']);

        $this->from(route('register.manufacturer'))
            ->post(route('register.manufacturer.store'), $payload)
            ->assertRedirect(route('register.manufacturer'))
            ->assertSessionHasErrors(['phone' => 'Please enter the phone number.']);
    }

    public function test_registration_rejects_badly_formatted_optional_numbers(): void
    {
        $payload = $this->registrationPayload(['alternate_phone' => '12345', 'whatsapp_number' => 'abc']);

        $this->post(route('register.manufacturer.store'), $payload)
            ->assertSessionHasErrors(['alternate_phone', 'whatsapp_number']);

        $this->assertStringContainsString(
            'Enter a valid WhatsApp number',
            session('errors')->first('whatsapp_number'),
        );
    }

    public function test_phone_numbers_and_tax_ids_are_normalised_before_saving(): void
    {
        $payload = $this->registrationPayload([
            'phone' => '+91 98765-43210',
            'whatsapp_number' => '(987) 654 3219',
            'gst_number' => '27aabcu9603a1z5',
            'pan_number' => 'aabcu9603a',
            'aadhar_number' => '1234 5678 9012',
        ]);

        $this->post(route('register.manufacturer.store'), $payload)->assertSessionHasNoErrors();

        $manufacturer = Manufacturer::where('email', 'optional@newmfg.in')->firstOrFail();
        $this->assertSame('+919876543210', $manufacturer->phone);
        $this->assertSame('9876543219', $manufacturer->whatsapp_number);
        $this->assertSame('27AABCU9603A1Z5', $manufacturer->gst_number);
        $this->assertSame('AABCU9603A', $manufacturer->pan_number);
        $this->assertSame('123456789012', $manufacturer->aadhar_number);
    }

    public function test_unanswered_yes_no_questions_are_reported_instead_of_saved_as_no(): void
    {
        $payload = $this->registrationPayload();
        unset($payload['is_product_customizable'], $payload['selling_on_other_platforms']);

        $this->post(route('register.manufacturer.store'), $payload)
            ->assertSessionHasErrors([
                'is_product_customizable' => 'Please choose whether your products are customizable.',
                'selling_on_other_platforms' => 'Please choose whether you sell on other platforms.',
            ]);

        $this->assertDatabaseMissing('manufacturers', ['email' => 'optional@newmfg.in']);
    }

    public function test_registration_requires_accepting_the_terms(): void
    {
        $this->post(route('register.manufacturer.store'), $this->registrationPayload(['terms_accepted' => false]))
            ->assertSessionHasErrors(['terms_accepted' => 'Please read and accept the Seller Terms & Conditions to continue.']);
    }

    public function test_registration_page_has_the_terms_popup_and_optional_labels(): void
    {
        $this->get(route('register.manufacturer'))
            ->assertOk()
            ->assertSee('sellerTermsModal', false)
            ->assertSee('Seller Panel Terms &amp; Conditions', false)
            ->assertSee('Introduction &amp; Acceptance of Terms', false)
            ->assertSee('I have read and agree')
            ->assertSee('If you skip this, the default SBC logo is shown.');
    }

    public function test_registration_reopens_the_step_that_has_the_error(): void
    {
        $this->withSession(['errors' => (new ViewErrorBag)->put('default', new MessageBag([
            'registered_address.city' => ['Please enter the city of the registered address.'],
        ]))])
            ->get(route('register.manufacturer'))
            ->assertOk()
            ->assertSee('manufacturerRegistration({ step: 3', false)
            ->assertSee('Please enter the city of the registered address.');
    }

    public function test_admin_can_create_a_manufacturer_without_optional_numbers_or_logo(): void
    {
        $payload = $this->adminPayload();
        unset($payload['alternate_phone'], $payload['whatsapp_number']);

        $response = $this->actingAs($this->admin)->post(route('admin.manufacturers.store'), $payload);

        $response->assertSessionHasNoErrors();
        $manufacturer = Manufacturer::where('company_name', 'Optional Admin Mfg')->firstOrFail();
        $response->assertRedirect(route('admin.manufacturers.show', $manufacturer));
        $this->assertNull($manufacturer->brand_logo);
        $this->assertNull($manufacturer->whatsapp_number);

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.show', $manufacturer))
            ->assertOk()
            ->assertSee('the default SBC logo is shown on the marketplace');
    }

    public function test_admin_create_accepts_the_empty_social_link_row_the_form_always_sends(): void
    {
        $payload = $this->adminPayload(['social_links' => [['platform' => '', 'url' => '']]]);

        $this->actingAs($this->admin)
            ->post(route('admin.manufacturers.store'), $payload)
            ->assertSessionHasNoErrors();

        $manufacturer = Manufacturer::where('company_name', 'Optional Admin Mfg')->firstOrFail();
        $this->assertCount(0, $manufacturer->socialLinks);
    }

    public function test_social_links_are_optional_and_never_block_saving(): void
    {
        $payload = $this->adminPayload(['social_links' => [
            ['platform' => 'LinkedIn', 'url' => ''],                        // incomplete: skipped
            ['platform' => '', 'url' => 'https://facebook.com/no-platform'], // incomplete: skipped
            ['platform' => 'Instagram', 'url' => 'instagram.com/optional-brand'],
            ['platform' => 'Website', 'url' => 'https://optional-brand.example'],
            ['platform' => 'Odd', 'url' => 'javascript:alert(1)'],
        ]]);

        $this->actingAs($this->admin)
            ->post(route('admin.manufacturers.store'), $payload)
            ->assertSessionHasNoErrors();

        $links = Manufacturer::where('company_name', 'Optional Admin Mfg')->firstOrFail()
            ->socialLinks()->orderBy('platform')->pluck('url', 'platform')->all();

        $this->assertSame([
            'Instagram' => 'https://instagram.com/optional-brand',
            'Odd' => 'https://javascript:alert(1)',
            'Website' => 'https://optional-brand.example',
        ], $links);
    }

    public function test_admin_edit_form_preselects_business_type_and_status(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.manufacturers.store'), $this->adminPayload([
                'business_type' => 'partnership',
                'approval_status' => ManufacturerApprovalStatus::UnderReview->value,
            ]))
            ->assertSessionHasNoErrors();

        $manufacturer = Manufacturer::where('company_name', 'Optional Admin Mfg')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.edit', $manufacturer))
            ->assertOk()
            ->assertSee('<option value="partnership" selected>', false)
            ->assertSee('<option value="under_review" selected>', false);
    }

    public function test_admin_form_shows_errors_for_nested_address_fields(): void
    {
        $payload = $this->adminPayload();
        $payload['registered_address']['city'] = '';

        $this->actingAs($this->admin)
            ->from(route('admin.manufacturers.create'))
            ->post(route('admin.manufacturers.store'), $payload)
            ->assertRedirect(route('admin.manufacturers.create'))
            ->assertSessionHasErrors(['registered_address.city']);

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.create'))
            ->assertSee('data-tab-validation', false)
            ->assertSee('Please enter the city of the registered address.');
    }

    public function test_editing_a_manufacturer_without_a_new_logo_keeps_the_existing_logo(): void
    {
        Storage::fake('public');

        $payload = $this->adminPayload(['brand_logo' => UploadedFile::fake()->image('brand.png')]);
        $this->actingAs($this->admin)->post(route('admin.manufacturers.store'), $payload)->assertSessionHasNoErrors();

        $manufacturer = Manufacturer::where('company_name', 'Optional Admin Mfg')->firstOrFail();
        $logo = $manufacturer->brand_logo;
        $this->assertNotNull($logo);

        // An empty file input arrives as brand_logo = null; it must not wipe the saved logo.
        $update = $this->adminPayload(['user_id' => $manufacturer->user_id, 'brand_name' => 'Renamed Brand', 'brand_logo' => null]);
        unset($update['password'], $update['password_confirmation']);

        $this->actingAs($this->admin)
            ->put(route('admin.manufacturers.update', $manufacturer), $update)
            ->assertSessionHasNoErrors();

        $manufacturer->refresh();
        $this->assertSame('Renamed Brand', $manufacturer->brand_name);
        $this->assertSame($logo, $manufacturer->brand_logo);
        $this->assertSame(storage_public_url($logo), $manufacturer->logoUrl());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function registrationPayload(array $overrides = []): array
    {
        return array_merge([
            'contact_person_name' => 'Optional Fields',
            'email' => 'optional@newmfg.in',
            'phone' => '9876500000',
            'alternate_phone' => '9876500001',
            'whatsapp_number' => '9876500002',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'company_name' => 'Optional Fields Mfg',
            'brand_name' => 'Optional Brand',
            'brand_logo' => UploadedFile::fake()->image('brand-logo.jpg'),
            'business_type' => 'private_limited',
            'gst_number' => '27AABCU9603A1Z5',
            'pan_number' => 'AABCU9603A',
            'aadhar_number' => '123456789012',
            'is_product_customizable' => '1',
            'established_year' => 2015,
            'employee_count' => 40,
            'registered_address' => [
                'address_line_1' => 'Plot 1, MIDC',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '411001',
            ],
            'nature_of_products' => 'Sports goods',
            'manufacturing_location' => 'Pune, Maharashtra',
            'selling_on_other_platforms' => '0',
            'terms_accepted' => '1',
            'declaration_accepted' => '1',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function adminPayload(array $overrides = []): array
    {
        return array_merge([
            'manage_user_account' => '1',
            'contact_person_name' => 'Optional Admin',
            'email' => 'optional-admin@sbc.test',
            'phone' => '9988700000',
            'alternate_phone' => '',
            'whatsapp_number' => '',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'company_name' => 'Optional Admin Mfg',
            'brand_name' => 'Optional Admin Brand',
            'business_type' => 'private_limited',
            'gst_number' => '27AABCU9603A1Z5',
            'pan_number' => 'AABCU9603A',
            'aadhar_number' => '123456789012',
            'is_product_customizable' => '0',
            'established_year' => 2020,
            'employee_count' => 25,
            'registered_address' => [
                'address_line_1' => 'Industrial Estate 5',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '411001',
            ],
            'nature_of_products' => 'Industrial components',
            'manufacturing_location' => 'Pune, Maharashtra',
            'selling_on_other_platforms' => '1',
            'approval_status' => ManufacturerApprovalStatus::Pending->value,
        ], $overrides);
    }
}
