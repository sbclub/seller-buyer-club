<?php

namespace Tests\Feature;

use App\Enums\AttributeInputType;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_product_index_supports_filters(): void
    {
        [$manufacturer, $category] = $this->seedManufacturerAndCategory();
        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Filtered Product',
            'slug' => 'filtered-product',
            'sku' => 'FILTER-1',
            'base_price' => 500,
            'status' => ProductStatus::Approved->value,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['search' => 'Filtered', 'status' => 'approved']));

        $response->assertOk();
        $this->assertTrue($response->viewData('products')->contains('sku', 'FILTER-1'));
    }

    public function test_admin_can_create_product_with_media_attributes_and_pricing_tiers(): void
    {
        Storage::fake('public');

        [$manufacturer, $category] = $this->seedManufacturerAndCategory();
        $attribute = CategoryAttribute::create([
            'category_id' => $category->id,
            'name' => 'Color',
            'slug' => 'color',
            'input_type' => AttributeInputType::Select->value,
            'is_active' => true,
        ]);
        $attribute->options()->create(['label' => 'Red', 'value' => 'red', 'sort_order' => 0]);

        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'manufacturer_id' => $manufacturer->id,
                'parent_category_id' => $category->id,
                'name' => 'Premium Widget',
                'sku' => 'WIDGET-100',
                'brand' => 'WidgetCo',
                'short_description' => 'A premium widget for wholesale buyers.',
                'description' => 'Detailed description of the premium widget for B2B procurement.',
                'base_price' => 1000,
                'moq' => 5,
                'grade' => 'Commercial',
                'item_weight' => 2.5,
                'weight_unit' => 'kg',
                'target_audience' => 'Retailers',
                'skill_level' => 'Intermediate',
                'sport_category' => 'General',
                'age_group' => 'Adult',
                'product_tags' => 'widget, premium, wholesale',
                'variant_color' => 'Red',
                'variant_material' => 'Steel',
                'variant_size' => 'Large',
                'primary_image' => UploadedFile::fake()->image('primary.jpg'),
                'gallery_images' => [UploadedFile::fake()->image('gallery.jpg')],
                'videos' => [
                    ['title' => 'Product Demo', 'video_url' => 'https://example.com/video.mp4'],
                ],
                'inventory' => [
                    'stock_quantity' => 100,
                    'stock_status' => 'in_stock',
                    'lead_time_days' => 3,
                    'manufacturing_time_days' => 7,
                ],
                'pricing_tiers' => [
                    ['min_quantity' => 1, 'max_quantity' => 9, 'price' => 1000],
                    ['min_quantity' => 10, 'max_quantity' => 20, 'price' => 800],
                ],
                'attribute_values' => [
                    $attribute->id => 'red',
                ],
            ])
            ->assertRedirect();

        $product = Product::where('sku', 'WIDGET-100')->firstOrFail();

        $this->assertDatabaseHas('product_inventory', ['product_id' => $product->id, 'stock_quantity' => 100]);
        $this->assertSame(2, $product->pricingTiers()->count());
        $this->assertDatabaseHas('product_attribute_values', ['product_id' => $product->id, 'attribute_id' => $attribute->id, 'value' => 'red']);
        $this->assertGreaterThanOrEqual(1, $product->images()->count());
        $this->assertNotNull($product->primary_image);
        $this->assertTrue(Activity::forSubject($product)->exists());
    }

    public function test_category_product_attributes_endpoint_returns_active_attributes(): void
    {
        [$manufacturer, $category] = $this->seedManufacturerAndCategory();
        CategoryAttribute::create([
            'category_id' => $category->id,
            'name' => 'Weight',
            'slug' => 'weight',
            'input_type' => AttributeInputType::Number->value,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->getJson(route('admin.categories.product-attributes', $category))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Weight', 'input_type' => 'number']);
    }

    public function test_admin_can_update_product_status(): void
    {
        [$manufacturer, $category] = $this->seedManufacturerAndCategory();
        $product = Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Status Product',
            'slug' => 'status-product',
            'sku' => 'STATUS-1',
            'base_price' => 100,
            'status' => ProductStatus::PendingApproval->value,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.products.update-status', $product), [
                'status' => ProductStatus::Approved->value,
            ])
            ->assertRedirect(route('admin.products.show', $product));

        $product->refresh();
        $this->assertSame(ProductStatus::Approved, $product->status);
        $this->assertNotNull($product->approved_at);
    }

    public function test_admin_can_update_product_with_gallery_images(): void
    {
        Storage::fake('public');

        [$manufacturer, $category] = $this->seedManufacturerAndCategory();
        $product = Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Gallery Product',
            'slug' => 'gallery-product',
            'sku' => 'GALLERY-1',
            'base_price' => 500,
            'status' => ProductStatus::Approved->value,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.products.post-update', $product), [
                'manufacturer_id' => $manufacturer->id,
                'parent_category_id' => $category->id,
                'name' => 'Gallery Product',
                'sku' => $product->sku,
                'brand' => 'WidgetCo',
                'short_description' => 'Gallery product short description.',
                'description' => 'Gallery product full description.',
                'base_price' => 500,
                'moq' => 1,
                'grade' => 'Commercial',
                'item_weight' => 1,
                'weight_unit' => 'kg',
                'target_audience' => 'Retailers',
                'skill_level' => 'Beginner',
                'sport_category' => 'General',
                'age_group' => 'Adult',
                'product_tags' => 'gallery, product',
                'variant_color' => 'Blue',
                'variant_material' => 'Plastic',
                'variant_size' => 'Medium',
                'inventory' => [
                    'stock_quantity' => 50,
                    'stock_status' => 'in_stock',
                    'lead_time_days' => 2,
                    'manufacturing_time_days' => 5,
                ],
                'gallery_images' => [UploadedFile::fake()->image('gallery-new.jpg')],
            ])
            ->assertRedirect(route('admin.products.show', $product));

        $this->assertGreaterThanOrEqual(1, $product->fresh()->images()->count());
    }

    public function test_product_show_displays_related_products_and_pricing_tiers(): void
    {
        [$manufacturer, $category] = $this->seedManufacturerAndCategory();
        $product = Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Main Product',
            'slug' => 'main-product',
            'sku' => 'MAIN-1',
            'base_price' => 100,
            'status' => ProductStatus::Approved->value,
        ]);
        $product->pricingTiers()->create(['min_quantity' => 1, 'max_quantity' => 9, 'price' => 100]);

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Related Product',
            'slug' => 'related-product',
            'sku' => 'REL-1',
            'base_price' => 90,
            'status' => ProductStatus::Approved->value,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.products.show', $product))
            ->assertOk()
            ->assertSee('Pricing Tiers')
            ->assertSee('Related Product')
            ->assertSee('Activity Log');
    }

    /**
     * @return array{0: Manufacturer, 1: Category}
     */
    private function seedManufacturerAndCategory(): array
    {
        $user = User::factory()->create();
        $manufacturer = Manufacturer::create([
            'user_id' => $user->id,
            'company_name' => 'Product Mfg',
            'company_slug' => 'product-mfg-'.uniqid(),
            'contact_person_name' => 'Owner',
            'phone' => '9000000010',
            'email' => 'productmfg@test.com',
            'approval_status' => 'approved',
        ]);
        $category = Category::create(['name' => 'Widgets', 'slug' => 'widgets-'.uniqid(), 'is_active' => true]);

        return [$manufacturer, $category];
    }
}
