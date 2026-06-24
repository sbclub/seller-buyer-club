<?php

namespace Tests\Feature;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_with_approved_content(): void
    {
        [$manufacturer, $category] = $this->seedApprovedManufacturerAndCategory();

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Public Widget',
            'slug' => 'public-widget',
            'sku' => 'PUB-1',
            'base_price' => 999,
            'status' => ProductStatus::Approved->value,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('featuredManufacturers');
        $response->assertViewHas('latestProducts');
        $this->assertTrue($response->viewData('latestProducts')->contains('sku', 'PUB-1'));
    }

    public function test_manufacturer_listing_only_shows_approved_manufacturers(): void
    {
        [$approved] = $this->seedApprovedManufacturerAndCategory();

        Manufacturer::create([
            'user_id' => User::factory()->create()->id,
            'company_name' => 'Pending Corp',
            'company_slug' => 'pending-corp',
            'contact_person_name' => 'Pending Owner',
            'phone' => '9000000099',
            'email' => 'pending@test.com',
            'approval_status' => ManufacturerApprovalStatus::Pending->value,
        ]);

        $response = $this->get(route('manufacturers.index'));

        $response->assertOk();
        $manufacturers = $response->viewData('manufacturers');
        $this->assertTrue($manufacturers->contains('company_slug', $approved->company_slug));
        $this->assertFalse($manufacturers->contains('company_slug', 'pending-corp'));
    }

    public function test_product_listing_supports_filters_and_hides_unapproved(): void
    {
        [$manufacturer, $category] = $this->seedApprovedManufacturerAndCategory();

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Approved Item',
            'slug' => 'approved-item',
            'sku' => 'APP-1',
            'base_price' => 500,
            'status' => ProductStatus::Approved->value,
        ]);

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Draft Item',
            'slug' => 'draft-item',
            'sku' => 'DRF-1',
            'base_price' => 100,
            'status' => ProductStatus::Draft->value,
        ]);

        $response = $this->get(route('products.index', ['search' => 'Approved']));

        $response->assertOk();
        $products = $response->viewData('products');
        $this->assertTrue($products->contains('sku', 'APP-1'));
        $this->assertFalse($products->contains('sku', 'DRF-1'));
    }

    public function test_product_detail_page_shows_approved_product(): void
    {
        [$manufacturer, $category] = $this->seedApprovedManufacturerAndCategory();

        $product = Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Detail Widget',
            'slug' => 'detail-widget',
            'sku' => 'DET-1',
            'base_price' => 1200,
            'short_description' => 'A great widget for wholesale.',
            'status' => ProductStatus::Approved->value,
        ]);

        $this->get(route('products.show', $product))->assertOk()->assertSee('Detail Widget');

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Hidden Widget',
            'slug' => 'hidden-widget',
            'sku' => 'HID-1',
            'base_price' => 100,
            'status' => ProductStatus::Draft->value,
        ]);

        $this->get(route('products.show', 'hidden-widget'))->assertNotFound();
    }

    public function test_manufacturer_profile_page_loads(): void
    {
        [$manufacturer, $category] = $this->seedApprovedManufacturerAndCategory();

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Mfg Product',
            'slug' => 'mfg-product',
            'sku' => 'MFG-1',
            'base_price' => 300,
            'status' => ProductStatus::Approved->value,
        ]);

        $this->get(route('manufacturers.show', $manufacturer))
            ->assertOk()
            ->assertSee($manufacturer->company_name)
            ->assertSee('Mfg Product');
    }

    /**
     * @return array{0: Manufacturer, 1: Category}
     */
    private function seedApprovedManufacturerAndCategory(): array
    {
        $user = User::factory()->create();

        $manufacturer = Manufacturer::create([
            'user_id' => $user->id,
            'company_name' => 'Acme Industries',
            'company_slug' => 'acme-industries',
            'contact_person_name' => 'Acme Owner',
            'phone' => '9000000001',
            'email' => 'acme@test.com',
            'business_type' => 'Manufacturer',
            'business_description' => 'Quality industrial products.',
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
        ]);

        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);

        return [$manufacturer, $category];
    }
}
