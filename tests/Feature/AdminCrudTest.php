<?php

namespace Tests\Feature;

use App\Models\Buyer;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_complete_all_frontend_crud_flows(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@sbc.com')->firstOrFail();
        $this->actingAs($admin);

        foreach (['roles', 'users', 'categories', 'category-attributes', 'manufacturers', 'buyers', 'products'] as $resource) {
            $this->get("/admin/{$resource}")->assertOk();
            $this->get("/admin/{$resource}/create")->assertOk();
        }

        $this->post(route('admin.roles.store'), [
            'name' => 'Catalog Manager',
            'permissions' => ['category.view', 'product.view'],
        ])->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles', ['name' => 'Catalog Manager']);

        $this->post(route('admin.users.store'), [
            'name' => 'Supplier User',
            'email' => 'supplier@sbc.test',
            'phone' => '9876543210',
            'password' => 'Test@123456',
            'password_confirmation' => 'Test@123456',
            'status' => 'active',
            'email_verified' => '1',
        ])->assertRedirect(route('admin.users.index'));
        $supplier = User::where('email', 'supplier@sbc.test')->firstOrFail();

        $this->post(route('admin.categories.store'), [
            'name' => 'Electronics',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect();
        $category = Category::where('slug', 'electronics')->firstOrFail();

        $this->post(route('admin.category-attributes.store'), [
            'category_id' => $category->id,
            'name' => 'Color',
            'input_type' => 'select',
            'is_required' => '1',
            'is_filterable' => '1',
            'is_variant' => '1',
            'options' => [['label' => 'Black', 'value' => 'black']],
        ])->assertRedirect();
        $attribute = CategoryAttribute::where('category_id', $category->id)->where('slug', 'color')->firstOrFail();
        $this->assertDatabaseHas('attribute_options', ['attribute_id' => $attribute->id, 'value' => 'black']);

        $this->post(route('admin.manufacturers.store'), [
            'user_id' => $supplier->id,
            'company_name' => 'SBC Electronics',
            'contact_person_name' => 'Supplier User',
            'phone' => '9876543210',
            'email' => 'sales@sbc.test',
            'approval_status' => 'approved',
            'registered_address' => [
                'address_line_1' => '12 Industrial Area',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '400001',
            ],
        ])->assertRedirect();
        $manufacturer = Manufacturer::where('company_slug', 'sbc-electronics')->firstOrFail();

        $buyerUser = User::factory()->create([
            'name' => 'Buyer User',
            'email' => 'buyer@sbc.test',
        ]);

        $this->post(route('admin.buyers.store'), [
            'user_id' => $buyerUser->id,
            'company_name' => 'SBC Retail',
            'status' => 'active',
            'billing_address' => [
                'address_line_1' => '22 Commerce Park',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'country' => 'India',
                'postal_code' => '110001',
            ],
            'contacts' => [
                [
                    'name' => 'Buyer User',
                    'phone' => '9876543211',
                    'email' => 'buyer@sbc.test',
                    'is_primary' => true,
                ],
            ],
        ])->assertRedirect();
        $buyer = Buyer::where('company_name', 'SBC Retail')->firstOrFail();

        $this->post(route('admin.products.store'), [
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Test Headphones',
            'sku' => 'TEST-HEADPHONE-1',
            'base_price' => 1200,
            'moq' => 2,
            'status' => 'approved',
            'inventory' => ['stock_quantity' => 50, 'stock_status' => 'in_stock'],
            'pricing_tiers' => [['min_quantity' => 10, 'max_quantity' => 20, 'price' => 1100]],
        ])->assertRedirect();
        $product = Product::where('sku', 'TEST-HEADPHONE-1')->firstOrFail();
        $this->assertDatabaseHas('product_inventory', ['product_id' => $product->id, 'stock_quantity' => 50]);

        $this->put(route('admin.products.update', $product), [
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Updated Headphones',
            'sku' => $product->sku,
            'base_price' => 1250,
            'moq' => 2,
            'status' => 'approved',
            'inventory' => ['stock_quantity' => 75, 'stock_status' => 'in_stock'],
        ])->assertRedirect(route('admin.products.show', $product));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Headphones']);

        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->delete(route('admin.buyers.destroy', $buyer))->assertRedirect(route('admin.buyers.index'));
        $this->delete(route('admin.category-attributes.destroy', $attribute))->assertRedirect(route('admin.category-attributes.index', ['category_id' => $category->id]));
        $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.categories.index'));
        $this->delete(route('admin.manufacturers.destroy', $manufacturer))->assertRedirect(route('admin.manufacturers.index'));
        $this->delete(route('admin.users.destroy', $supplier))->assertRedirect(route('admin.users.index'));

        $role = Role::where('name', 'Catalog Manager')->firstOrFail();
        $this->delete(route('admin.roles.destroy', $role))->assertRedirect(route('admin.roles.index'));
    }
}
