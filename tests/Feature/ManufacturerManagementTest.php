<?php

namespace Tests\Feature;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Manufacturer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;

class ManufacturerManagementTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_manufacturer_index_supports_search_and_filters(): void
    {
        $supplier = User::factory()->create(['name' => 'Filter Supplier']);
        $this->createManufacturer($supplier, ['company_name' => 'Alpha Manufacturing']);

        $otherSupplier = User::factory()->create();
        $this->createManufacturer($otherSupplier, [
            'company_name' => 'Beta Traders',
            'approval_status' => ManufacturerApprovalStatus::Pending->value,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.index', ['search' => 'Alpha']))
            ->assertOk()
            ->assertSee('Alpha Manufacturing')
            ->assertDontSee('Beta Traders');

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.index', ['approval_status' => 'pending']))
            ->assertOk()
            ->assertSee('Beta Traders')
            ->assertDontSee('Alpha Manufacturing');
    }

    public function test_admin_can_create_manufacturer_with_nested_data_and_documents(): void
    {
        Storage::fake('public');

        $supplier = User::factory()->create(['name' => 'Nested Supplier']);

        $response = $this->actingAs($this->admin)->post(route('admin.manufacturers.store'), [
            'user_id' => $supplier->id,
            'company_name' => 'Nested Manufacturing Pvt Ltd',
            'contact_person_name' => 'Nested Supplier',
            'phone' => '9123456780',
            'email' => 'nested@sbc.test',
            'website' => 'https://nested.example.com',
            'business_type' => 'Electronics',
            'business_description' => 'Precision electronics manufacturing.',
            'gst_number' => '22AAAAA0000A1Z5',
            'pan_number' => 'AAAAA0000A',
            'approval_status' => ManufacturerApprovalStatus::UnderReview->value,
            'registered_address' => [
                'address_line_1' => 'Plot 21',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '411001',
            ],
            'factory_address' => [
                'address_line_1' => 'MIDC Zone 3',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '411019',
            ],
            'social_links' => [
                ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/company/nested'],
            ],
            'documents' => [
                'gst_certificate' => UploadedFile::fake()->create('gst.pdf', 100, 'application/pdf'),
            ],
        ]);

        $manufacturer = Manufacturer::where('company_slug', 'nested-manufacturing-pvt-ltd')->firstOrFail();

        $response->assertRedirect(route('admin.manufacturers.show', $manufacturer));

        $this->assertDatabaseHas('manufacturers', [
            'id' => $manufacturer->id,
            'gst_number' => '22AAAAA0000A1Z5',
            'pan_number' => 'AAAAA0000A',
            'approval_status' => ManufacturerApprovalStatus::UnderReview->value,
        ]);
        $this->assertDatabaseHas('manufacturer_addresses', [
            'manufacturer_id' => $manufacturer->id,
            'type' => 'registered',
            'city' => 'Pune',
        ]);
        $this->assertDatabaseHas('manufacturer_addresses', [
            'manufacturer_id' => $manufacturer->id,
            'type' => 'factory',
            'city' => 'Pune',
        ]);
        $this->assertDatabaseHas('manufacturer_social_links', [
            'manufacturer_id' => $manufacturer->id,
            'platform' => 'LinkedIn',
        ]);
        $this->assertDatabaseHas('manufacturer_documents', [
            'manufacturer_id' => $manufacturer->id,
            'document_type' => 'gst_certificate',
        ]);
        $this->assertDatabaseHas('manufacturer_verifications', [
            'manufacturer_id' => $manufacturer->id,
            'action' => 'under_review',
        ]);
        $this->assertTrue(Activity::forSubject($manufacturer)->exists());
    }

    public function test_admin_can_register_a_manufacturer_and_create_its_login_account(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.create'))
            ->assertOk()
            ->assertSee('Contact & Login')
            ->assertSee('WhatsApp Number')
            ->assertSee('Aadhar Card Number')
            ->assertSee('Nature of Products');

        $response = $this->actingAs($this->admin)->post(route('admin.manufacturers.store'), [
            'manage_user_account' => true,
            'contact_person_name' => 'Admin Created Supplier',
            'email' => 'admin-created@sbc.test',
            'phone' => '9988776655',
            'alternate_phone' => '9988776644',
            'whatsapp_number' => '9988776633',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'company_name' => 'Admin Created Manufacturing',
            'brand_name' => 'AdminMade',
            'brand_logo' => UploadedFile::fake()->image('brand.png'),
            'business_type' => 'private_limited',
            'gst_number' => '27AABCU9603A1Z5',
            'pan_number' => 'AABCU9603A',
            'aadhar_number' => '123456789012',
            'is_product_customizable' => true,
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
            'selling_on_other_platforms' => false,
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
        ]);

        $manufacturer = Manufacturer::where('company_name', 'Admin Created Manufacturing')->firstOrFail();
        $user = User::where('email', 'admin-created@sbc.test')->firstOrFail();

        $response->assertRedirect(route('admin.manufacturers.show', $manufacturer));
        $this->assertSame($user->id, $manufacturer->user_id);
        $this->assertTrue($user->hasRole('Manufacturer'));
        $this->assertSame('active', $user->status);
        $this->assertTrue(Hash::check('Password@123', $user->password));
        $this->assertSame('AdminMade', $manufacturer->brand_name);
        $this->assertSame('9988776633', $manufacturer->whatsapp_number);
        Storage::disk('public')->assertExists($manufacturer->brand_logo);
    }

    public function test_admin_can_update_manufacturer_status_via_workflow_action(): void
    {
        $supplier = User::factory()->create();
        $manufacturer = $this->supplier([
            'user_id' => $supplier->id,
            'approval_status' => ManufacturerApprovalStatus::Pending->value,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.manufacturers.update-status', $manufacturer), [
                'approval_status' => ManufacturerApprovalStatus::Approved->value,
                'remarks' => 'All documents verified.',
            ])
            ->assertRedirect(route('admin.manufacturers.show', $manufacturer));

        $manufacturer->refresh();

        $this->assertSame(ManufacturerApprovalStatus::Approved, $manufacturer->approval_status);
        $this->assertNotNull($manufacturer->approved_at);
        $this->assertSame($this->admin->id, $manufacturer->approved_by);
        $this->assertDatabaseHas('manufacturer_verifications', [
            'manufacturer_id' => $manufacturer->id,
            'action' => 'approved',
            'remarks' => 'All documents verified.',
        ]);
    }

    public function test_admin_can_soft_delete_manufacturer(): void
    {
        $supplier = User::factory()->create();
        $manufacturer = $this->createManufacturer($supplier);

        $this->actingAs($this->admin)
            ->delete(route('admin.manufacturers.destroy', $manufacturer))
            ->assertRedirect(route('admin.manufacturers.index'));

        $this->assertSoftDeleted('manufacturers', ['id' => $manufacturer->id]);
    }

    public function test_manufacturer_show_page_displays_profile_sections(): void
    {
        $supplier = User::factory()->create();
        $manufacturer = $this->createManufacturer($supplier, ['company_name' => 'Showcase Manufacturing']);

        $this->actingAs($this->admin)
            ->get(route('admin.manufacturers.show', $manufacturer))
            ->assertOk()
            ->assertSee('Showcase Manufacturing')
            ->assertSee('Status History')
            ->assertSee('Activity Log');
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createManufacturer(User $user, array $overrides = []): Manufacturer
    {
        return Manufacturer::create(array_merge([
            'user_id' => $user->id,
            'company_name' => 'Test Manufacturing',
            'company_slug' => 'test-manufacturing-'.uniqid(),
            'contact_person_name' => $user->name,
            'phone' => '9000000000',
            'email' => 'test-'.$user->id.'@sbc.test',
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
        ], $overrides));
    }
}
