<?php

namespace Tests\Unit;

use App\Enums\AttributeInputType;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use App\Services\Admin\CategoryAttributeService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CategoryAttributeServiceTest extends TestCase
{
    use RefreshDatabase;

    private CategoryAttributeService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->service = app(CategoryAttributeService::class);
    }

    public function test_text_attribute_does_not_persist_options(): void
    {
        $category = Category::create(['name' => 'General', 'slug' => 'general', 'is_active' => true]);

        $attribute = $this->service->create([
            'category_id' => $category->id,
            'name' => 'Warranty',
            'input_type' => AttributeInputType::Text->value,
            'is_active' => true,
            'options' => [['label' => 'Ignored', 'value' => 'ignored']],
        ]);

        $this->assertSame(0, $attribute->options()->count());
    }

    public function test_delete_is_blocked_when_attribute_is_used_by_products(): void
    {
        $this->expectException(ValidationException::class);

        $manufacturer = \App\Models\Manufacturer::create([
            'user_id' => \App\Models\User::factory()->create()->id,
            'company_name' => 'Attr Mfg',
            'company_slug' => 'attr-mfg',
            'contact_person_name' => 'Owner',
            'phone' => '9000000002',
            'email' => 'attrmfg@test.com',
            'approval_status' => 'approved',
        ]);

        $category = Category::create(['name' => 'Parts', 'slug' => 'parts', 'is_active' => true]);
        $attribute = CategoryAttribute::create([
            'category_id' => $category->id,
            'name' => 'Voltage',
            'slug' => 'voltage',
            'input_type' => AttributeInputType::Text->value,
            'is_active' => true,
        ]);

        $product = Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Part A',
            'slug' => 'part-a',
            'sku' => 'PART-A-1',
            'base_price' => 50,
            'status' => 'approved',
        ]);

        ProductAttributeValue::create([
            'product_id' => $product->id,
            'attribute_id' => $attribute->id,
            'value' => '220V',
        ]);

        $this->service->delete($attribute);
    }
}
