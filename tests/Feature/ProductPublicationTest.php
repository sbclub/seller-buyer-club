<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use App\Models\User;
use App\Services\Admin\ProductService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;

/** QA-15, QA-16, QA-17, QA-18, QA-19. */
class ProductPublicationTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'admin@sbc.com')->firstOrFail());
    }

    public function test_incomplete_product_stays_private_until_everything_is_confirmed(): void
    {
        $supplier = $this->supplier(['approval_status' => 'draft']);
        $category = $this->category('Archery');

        $this->post(route('admin.products.store'), ['status' => 'draft', 'manufacturer_id' => $supplier->id, 'name' => 'Recurve Bow', 'inventory' => ['stock_status' => 'unknown', 'stock_quantity' => '']])
            ->assertSessionHasNoErrors();
        $product = Product::where('name', 'Recurve Bow')->firstOrFail();
        $this->assertNull($product->base_price);
        $this->assertNull($product->moq);
        $this->assertNull($product->inventory->stock_quantity);

        $this->get(route('admin.products.show', $product))->assertOk()
            ->assertSee('Private: guests cannot see this product.')->assertSee('is not approved yet')->assertSee('Confirm a price above zero.')
            ->assertSee('Price on request')->assertDontSee('₹0');
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Send for approval');
        $this->get(route('products.show', $product->slug))->assertNotFound();

        $this->patch(route('admin.products.update-status', $product), ['status' => 'approved'])->assertSessionHasErrors('status');

        $supplier->update(['approval_status' => 'approved']);
        $this->put(route('admin.products.update', $product), [
            'status' => 'pending_approval', 'manufacturer_id' => $supplier->id, 'parent_category_id' => $category->id, 'name' => 'Recurve Bow',
            'description' => 'Take-down bow.', 'base_price' => 4500, 'moq' => 5, 'primary_image' => UploadedFile::fake()->image('bow.jpg'),
            'inventory' => ['stock_status' => 'in_stock', 'stock_quantity' => 1],
        ])->assertSessionHasNoErrors();
        $this->get(route('products.show', $product->refresh()->slug))->assertNotFound();

        $this->patch(route('admin.products.update-status', $product), ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->get(route('products.show', $product->slug))->assertOk()->assertSee('₹4,500')->assertSee('In Stock');

        $this->patch(route('admin.products.update-status', $product), ['status' => 'draft'])->assertSessionHasNoErrors();
        $this->get(route('products.show', $product->slug))->assertNotFound();
        $this->get(route('products.index', ['search' => 'Recurve']))->assertSee('0 products');
    }

    public function test_editing_a_live_product_cannot_remove_what_made_it_publishable(): void
    {
        $product = $this->product();

        $this->put(route('admin.products.update', $product), [
            'manufacturer_id' => $product->manufacturer_id, 'parent_category_id' => $product->category_id, 'name' => $product->name,
            'description' => 'x', 'base_price' => '', 'moq' => 10, 'inventory' => ['stock_status' => 'in_stock', 'stock_quantity' => 5],
        ])->assertSessionHasErrors('status');
        $this->assertSame('1000.00', number_format((float) $product->refresh()->base_price, 2, '.', ''));
    }

    public function test_supplier_must_be_eligible(): void
    {
        $rejected = $this->supplier(['approval_status' => 'rejected']);

        $this->post(route('admin.products.store'), ['status' => 'draft', 'manufacturer_id' => $rejected->id, 'name' => 'X'])->assertSessionHasErrors('manufacturer_id');
        $this->post(route('admin.products.store'), ['status' => 'draft', 'name' => 'X'])->assertSessionHasErrors('manufacturer_id');
    }

    public function test_stock_zero_one_negative_and_pre_order(): void
    {
        $supplier = $this->supplier();
        $save = fn (array $inventory) => $this->post(route('admin.products.store'), ['status' => 'draft', 'manufacturer_id' => $supplier->id, 'name' => 'Stock '.uniqid(), 'inventory' => $inventory]);

        $save(['stock_status' => 'in_stock', 'stock_quantity' => 0])->assertSessionHasErrors();
        $save(['stock_status' => 'in_stock', 'stock_quantity' => -1])->assertSessionHasErrors('inventory.stock_quantity');
        $save(['stock_status' => 'pre_order', 'stock_quantity' => 0])->assertSessionHasErrors('inventory.lead_time_days');
        $save(['stock_status' => 'in_stock', 'stock_quantity' => 1])->assertSessionHasNoErrors();
        $save(['stock_status' => 'out_of_stock', 'stock_quantity' => 0])->assertSessionHasNoErrors();
        $save(['stock_status' => 'pre_order', 'stock_quantity' => 0, 'lead_time_days' => 30])->assertSessionHasNoErrors();
    }

    public function test_storefront_shows_the_same_facts_on_card_detail_and_request_forms(): void
    {
        $product = $this->product(['name' => 'Pre Order Bat', 'base_price' => 1499.5, 'moq' => 25], ['stock_quantity' => 0, 'stock_status' => 'pre_order', 'lead_time_days' => 30]);
        auth()->logout();

        foreach ([route('products.index', ['search' => 'Pre Order Bat']), route('products.show', $product->slug), route('quote.create', ['product' => $product->slug])] as $url) {
            $this->get($url)->assertOk()->assertSee('₹1,499.50')->assertSee('25 units')->assertSee('Pre-order')->assertSee('30');
        }
        $this->assertSame(2, substr_count($this->get(route('products.show', $product->slug))->getContent(), 'Lead time: 30 days'));

        // Rows saved before this release could say "in stock" with nothing in stock.
        $product->inventory->update(['stock_quantity' => 0, 'stock_status' => 'in_stock']);
        $this->get(route('products.show', $product->slug))->assertDontSee('In Stock');
    }

    public function test_children_inherit_parent_attributes_once_and_show_the_unit(): void
    {
        $cricket = Category::where('slug', 'cricket')->firstOrFail();
        $bats = $cricket->children()->where('slug', 'bats')->firstOrFail();
        $attributes = app(ProductService::class)->categoryAttributes($bats);

        $this->assertEqualsCanonicalizing(['age-group', 'weight', 'grade'], $attributes->pluck('slug')->all());
        $this->getJson(route('admin.categories.product-attributes', $bats))->assertOk()
            ->assertJsonFragment(['slug' => 'weight', 'unit' => 'kg', 'inherited' => true]);

        $product = $this->product(['category_id' => $bats->id, 'status' => 'pending_approval']);
        $this->patch(route('admin.products.update-status', $product), ['status' => 'approved'])->assertSessionHasErrors('status');

        foreach ($attributes as $attribute) {
            $product->attributeValues()->create(['attribute_id' => $attribute->id, 'value' => $attribute->options->first()?->value ?? '1.2']);
        }
        $this->patch(route('admin.products.update-status', $product), ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->get(route('products.show', $product->slug))->assertOk()->assertSee('Weight')->assertSee('1.2 kg');

        $grade = $attributes->firstWhere('slug', 'grade');
        $this->get(route('products.index', ['category_id' => $bats->id, 'specs' => [$grade->id => $grade->options->first()->value]]))->assertSee($product->name);
        $this->get(route('products.index', ['category_id' => $bats->id, 'specs' => [$grade->id => $grade->options->last()->value]]))->assertDontSee($product->name);
    }

    public function test_attribute_form_saves_unit_and_inheritance(): void
    {
        $category = $this->category('Rowing');
        $this->get(route('admin.category-attributes.create'))->assertOk()->assertSee('Also used by subcategories')->assertSee('Unit (optional)');
        $this->post(route('admin.category-attributes.store'), ['category_id' => $category->id, 'name' => 'Length', 'input_type' => 'number', 'unit' => 'cm', 'applies_to_children' => '0', 'is_active' => '1'])->assertSessionHasNoErrors();

        $attribute = CategoryAttribute::where('name', 'Length')->firstOrFail();
        $this->assertSame('cm', $attribute->unit);
        $this->assertFalse($attribute->applies_to_children);
        $this->get(route('admin.category-attributes.index', ['category_id' => $category->id]))->assertOk()->assertSee('(cm)');
        $this->get(route('admin.category-attributes.show', $attribute))->assertOk()->assertSee('Used by subcategories');
    }

    public function test_shuttlecocks_exist_and_category_counts_follow_public_products(): void
    {
        $badminton = Category::where('slug', 'badminton')->firstOrFail();
        $shuttles = $badminton->children()->where('name', 'Shuttlecocks')->firstOrFail();
        $this->assertGreaterThanOrEqual(4, app(ProductService::class)->categoryAttributes($shuttles)->count());

        $this->product(['category_id' => $shuttles->id]);
        $this->product(['category_id' => $shuttles->id, 'status' => ProductStatus::Draft->value]);
        $this->product(['category_id' => $shuttles->id, 'manufacturer_id' => $this->supplier(['approval_status' => 'suspended'])->id]);

        $counts = Category::publicProductCounts();
        $this->assertSame([1, 1], [$counts[$badminton->id], $counts[$shuttles->id]]);
        $this->get(route('products.index', ['category_id' => $badminton->id]))->assertSee('1 product')->assertSee('Badminton (1)')->assertSee('Shuttlecocks (1)');

        $admin = $this->get(route('admin.categories.index'))->assertOk()->assertSee('On the site');
        $this->assertSame(1, $admin->viewData('publicCounts')[$shuttles->id]);
        $this->get(route('admin.categories.show', $shuttles))->assertOk()->assertSee('3 saved directly in this category');
    }

    public function test_volume_pricing_rejects_gaps_overlaps_and_negative_values(): void
    {
        $supplier = $this->supplier();
        $save = fn (array $tiers) => $this->post(route('admin.products.store'), ['status' => 'draft', 'manufacturer_id' => $supplier->id, 'name' => 'Tier '.uniqid(), 'pricing_tiers' => $tiers]);
        $row = fn ($min, $max, $price) => ['min_quantity' => $min, 'max_quantity' => $max, 'price' => $price];

        $save([$row(1, 9, 100), $row(11, null, 90)])->assertSessionHasErrors('pricing_tiers.1.min_quantity');
        $save([$row(1, 10, 100), $row(10, null, 90)])->assertSessionHasErrors('pricing_tiers.1.min_quantity');
        $save([$row(1, null, 100), $row(10, null, 90)])->assertSessionHasErrors();
        $save([$row(10, 5, 100)])->assertSessionHasErrors();
        $save([$row(-1, 5, 100)])->assertSessionHasErrors();
        $save([$row(1, 5, -100)])->assertSessionHasErrors();
        $save([$row(1, 9, 100), $row(10, 49, 90), $row(50, null, 80)])->assertSessionHasNoErrors();
    }

    public function test_price_below_at_and_above_each_break_and_removing_all_rows(): void
    {
        $product = $this->product();
        $product->pricingTiers()->createMany([
            ['min_quantity' => 1, 'max_quantity' => 9, 'price' => 100], ['min_quantity' => 10, 'max_quantity' => 49, 'price' => 90], ['min_quantity' => 50, 'max_quantity' => null, 'price' => 80],
        ]);
        $product->load('pricingTiers');
        $this->assertSame([100.0, 90.0, 90.0, 90.0, 80.0, 80.0], array_map($product->unitPriceFor(...), [9, 10, 11, 49, 50, 51]));

        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Volume pricing')->assertSee('Minimum quantity')->assertSee('Maximum quantity')->assertDontSee('MOQ Vise');
        $this->get(route('products.show', $product->slug))->assertSee('and above')->assertSee('₹80 – ₹100');

        $this->put(route('admin.products.update', $product), [
            'manufacturer_id' => $product->manufacturer_id, 'parent_category_id' => $product->category_id, 'name' => $product->name, 'description' => 'x',
            'base_price' => 1000, 'moq' => 10, 'pricing_tiers' => '', 'inventory' => ['stock_status' => 'in_stock', 'stock_quantity' => 5],
        ])->assertSessionHasNoErrors();
        $this->assertSame(0, $product->pricingTiers()->count());
    }
}
