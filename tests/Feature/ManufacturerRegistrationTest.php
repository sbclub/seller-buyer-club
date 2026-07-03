<?php

namespace Tests\Feature;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Manufacturer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManufacturerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            \Database\Seeders\PermissionsSeeder::class,
        ]);
    }

    public function test_manufacturer_registration_page_loads(): void
    {
        $this->get(route('register.manufacturer'))
            ->assertOk()
            ->assertSee('Register as Manufacturer')
            ->assertDontSee('Designation')
            ->assertDontSee('Website (optional)')
            ->assertDontSee('Business Description')
            ->assertDontSee('Annual Turnover')
            ->assertDontSee('GST Certificate');
    }

    public function test_guest_can_register_as_manufacturer(): void
    {
        Storage::fake('public');

        $response = $this->post(route('register.manufacturer.store'), [
            'contact_person_name' => 'Rahul Sharma',
            'email' => 'rahul@newmfg.in',
            'phone' => '9876543210',
            'alternate_phone' => '9876543211',
            'whatsapp_number' => '9876543212',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'company_name' => 'New Mfg Industries',
            'brand_name' => 'NewMfg Brand',
            'brand_logo' => UploadedFile::fake()->image('brand-logo.jpg'),
            'business_type' => 'private_limited',
            'gst_number' => '27AABCU9603A1Z5',
            'pan_number' => 'AABCU9603A',
            'aadhar_number' => '123456789012',
            'is_product_customizable' => true,
            'established_year' => 2015,
            'employee_count' => 120,
            'registered_address' => [
                'address_line_1' => 'Plot 12, MIDC Area',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '411001',
            ],
            'nature_of_products' => 'Electronics and electrical components',
            'manufacturing_location' => 'Pune, Maharashtra',
            'selling_on_other_platforms' => false,
            'terms_accepted' => true,
            'declaration_accepted' => true,
        ]);

        $response->assertRedirect(route('manufacturer.pending'));

        $this->assertDatabaseHas('users', [
            'email' => 'rahul@newmfg.in',
            'status' => 'pending',
        ]);

        $manufacturer = Manufacturer::query()->where('company_name', 'New Mfg Industries')->first();

        $this->assertNotNull($manufacturer);
        $this->assertSame(ManufacturerApprovalStatus::Pending, $manufacturer->approval_status);
        $this->assertTrue($manufacturer->user->hasRole('Manufacturer'));
        $this->assertAuthenticatedAs($manufacturer->user);
    }

    public function test_pending_manufacturer_is_redirected_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'pending@mfg.in',
            'password' => bcrypt('Password@123'),
            'status' => 'pending',
        ]);

        $user->assignRole('Manufacturer');

        Manufacturer::query()->create([
            'user_id' => $user->id,
            'company_name' => 'Pending Corp',
            'company_slug' => 'pending-corp',
            'contact_person_name' => 'Pending User',
            'phone' => '9999999991',
            'email' => 'pending@mfg.in',
            'business_description' => 'Pending manufacturer profile.',
            'approval_status' => ManufacturerApprovalStatus::Pending->value,
        ]);

        $this->post('/login', [
            'email' => 'pending@mfg.in',
            'password' => 'Password@123',
        ])->assertRedirect(route('manufacturer.pending'));
    }
}
