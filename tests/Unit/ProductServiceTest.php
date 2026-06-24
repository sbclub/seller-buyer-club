<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\Admin\ProductService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->service = app(ProductService::class);
    }

    public function test_resolve_unique_slug_for_duplicate_product_names(): void
    {
        $manufacturer = \App\Models\Manufacturer::create([
            'user_id' => \App\Models\User::factory()->create()->id,
            'company_name' => 'Slug Mfg',
            'company_slug' => 'slug-mfg',
            'contact_person_name' => 'Owner',
            'phone' => '9000000011',
            'email' => 'slugmfg@test.com',
            'approval_status' => 'approved',
        ]);
        $category = \App\Models\Category::create(['name' => 'Slug Cat', 'slug' => 'slug-cat', 'is_active' => true]);

        Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Duplicate Name',
            'slug' => 'duplicate-name',
            'sku' => 'SKU-1',
            'base_price' => 10,
            'status' => 'draft',
        ]);

        $product = $this->service->create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Duplicate Name',
            'sku' => 'SKU-2',
            'base_price' => 10,
            'status' => 'draft',
        ]);

        $this->assertSame('duplicate-name-1', $product->slug);
    }
}
