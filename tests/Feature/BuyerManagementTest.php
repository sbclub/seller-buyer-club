<?php

namespace Tests\Feature;

use App\Enums\BuyerStatus;
use App\Models\Buyer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class BuyerManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_buyer_index_supports_search_and_filters(): void
    {
        $buyerUser = User::factory()->create(['name' => 'Alpha Buyer']);
        $this->createBuyer($buyerUser, ['company_name' => 'Alpha Retailers']);

        $otherUser = User::factory()->create();
        $this->createBuyer($otherUser, [
            'company_name' => 'Beta Wholesale',
            'status' => BuyerStatus::Suspended->value,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.buyers.index', ['search' => 'Alpha']))
            ->assertOk()
            ->assertSee('Alpha Retailers')
            ->assertDontSee('Beta Wholesale');

        $this->actingAs($this->admin)
            ->get(route('admin.buyers.index', ['status' => 'suspended']))
            ->assertOk()
            ->assertSee('Beta Wholesale')
            ->assertDontSee('Alpha Retailers');
    }

    public function test_admin_can_create_buyer_with_nested_data(): void
    {
        $buyerUser = User::factory()->create(['name' => 'Retail Buyer']);

        $response = $this->actingAs($this->admin)->post(route('admin.buyers.store'), [
            'user_id' => $buyerUser->id,
            'company_name' => 'North Retail Group',
            'business_type' => 'Retailer',
            'business_description' => 'National retail chain.',
            'gst_number' => '22AAAAA0000A1Z5',
            'pan_number' => 'AAAAA0000A',
            'website' => 'https://northretail.example.com',
            'status' => BuyerStatus::Active->value,
            'billing_address' => [
                'address_line_1' => '100 Market Street',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'country' => 'India',
                'postal_code' => '110001',
            ],
            'shipping_address' => [
                'address_line_1' => 'Warehouse 5',
                'city' => 'Gurgaon',
                'state' => 'Haryana',
                'country' => 'India',
                'postal_code' => '122001',
            ],
            'contacts' => [
                [
                    'name' => 'Retail Buyer',
                    'designation' => 'Procurement Head',
                    'phone' => '9123456780',
                    'email' => 'buyer@sbc.test',
                    'is_primary' => true,
                ],
            ],
        ]);

        $buyer = Buyer::where('company_name', 'North Retail Group')->firstOrFail();

        $response->assertRedirect(route('admin.buyers.show', $buyer));

        $this->assertDatabaseHas('buyers', [
            'id' => $buyer->id,
            'gst_number' => '22AAAAA0000A1Z5',
            'status' => BuyerStatus::Active->value,
        ]);
        $this->assertDatabaseHas('buyer_addresses', ['buyer_id' => $buyer->id, 'type' => 'billing', 'city' => 'Delhi']);
        $this->assertDatabaseHas('buyer_addresses', ['buyer_id' => $buyer->id, 'type' => 'shipping', 'city' => 'Gurgaon']);
        $this->assertDatabaseHas('buyer_contacts', ['buyer_id' => $buyer->id, 'phone' => '9123456780', 'is_primary' => true]);
    }

    public function test_admin_can_update_buyer_status(): void
    {
        $buyer = $this->createBuyer(User::factory()->create());

        $this->actingAs($this->admin)
            ->patch(route('admin.buyers.update-status', $buyer), ['status' => 'suspended'])
            ->assertRedirect(route('admin.buyers.show', $buyer));

        $this->assertDatabaseHas('buyers', ['id' => $buyer->id, 'status' => BuyerStatus::Suspended->value]);
    }

    public function test_admin_can_soft_delete_buyer(): void
    {
        $buyer = $this->createBuyer(User::factory()->create());

        $this->actingAs($this->admin)
            ->delete(route('admin.buyers.destroy', $buyer))
            ->assertRedirect(route('admin.buyers.index'));

        $this->assertSoftDeleted('buyers', ['id' => $buyer->id]);
    }

    public function test_buyer_show_page_displays_profile_sections(): void
    {
        $buyer = $this->createBuyer(User::factory()->create(['name' => 'Show Buyer']), [
            'company_name' => 'Showcase Retail',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.buyers.show', $buyer))
            ->assertOk()
            ->assertSee('Showcase Retail')
            ->assertSee('Show Buyer');

        $this->assertGreaterThan(0, Activity::forSubject($buyer)->count());
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createBuyer(User $user, array $overrides = []): Buyer
    {
        $buyer = Buyer::create(array_merge([
            'user_id' => $user->id,
            'company_name' => 'Test Buyers Co',
            'status' => BuyerStatus::Active->value,
        ], $overrides));

        $buyer->addresses()->create([
            'type' => 'billing',
            'address_line_1' => '1 Test Lane',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'postal_code' => '400001',
            'is_default' => true,
        ]);

        $buyer->contacts()->create([
            'name' => $user->name,
            'phone' => '9000000000',
            'email' => $user->email,
            'is_primary' => true,
        ]);

        return $buyer;
    }
}
