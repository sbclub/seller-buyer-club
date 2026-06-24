<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Services\Admin\CategoryService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CategoryServiceTest extends TestCase
{
    use RefreshDatabase;

    private CategoryService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->service = app(CategoryService::class);
    }

    public function test_generate_unique_slug_when_duplicate_name_exists(): void
    {
        Category::create(['name' => 'Widgets', 'slug' => 'widgets', 'is_active' => true]);

        $category = $this->service->create([
            'name' => 'Widgets',
            'is_active' => true,
        ]);

        $this->assertSame('widgets-1', $category->slug);
    }

    public function test_parent_select_options_exclude_category_descendants(): void
    {
        $root = Category::create(['name' => 'Root', 'slug' => 'root', 'is_active' => true]);
        $child = Category::create(['name' => 'Child', 'slug' => 'child', 'parent_id' => $root->id, 'is_active' => true]);
        $grandchild = Category::create(['name' => 'Grandchild', 'slug' => 'grandchild', 'parent_id' => $child->id, 'is_active' => true]);

        $options = $this->service->parentSelectOptions($child)->pluck('id')->all();

        $this->assertNotContains($child->id, $options);
        $this->assertNotContains($grandchild->id, $options);
        $this->assertContains($root->id, $options);
    }

    public function test_delete_throws_when_category_has_products(): void
    {
        $this->expectException(ValidationException::class);

        $manufacturer = \App\Models\Manufacturer::create([
            'user_id' => \App\Models\User::factory()->create()->id,
            'company_name' => 'Cat Mfg',
            'company_slug' => 'cat-mfg',
            'contact_person_name' => 'Owner',
            'phone' => '9000000001',
            'email' => 'catmfg@test.com',
            'approval_status' => 'approved',
        ]);

        $category = Category::create(['name' => 'Used Category', 'slug' => 'used-category', 'is_active' => true]);

        \App\Models\Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Sample Product',
            'slug' => 'sample-product',
            'sku' => 'SKU-CAT-1',
            'base_price' => 100,
            'status' => 'approved',
        ]);

        $this->service->delete($category);
    }
}
