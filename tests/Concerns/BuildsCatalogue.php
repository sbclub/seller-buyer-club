<?php

namespace Tests\Concerns;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\User;

/**
 * Suppliers and products that satisfy the rules for approval and publication.
 */
trait BuildsCatalogue
{
    /** @return array<string, mixed> */
    protected function completeSupplierData(array $overrides = []): array
    {
        return [
            'company_name' => 'Complete Sports Works',
            'contact_person_name' => 'Asha Verma',
            'phone' => '9876543210',
            'email' => 'complete@sbc.test',
            'brand_name' => 'Complete',
            'business_type' => 'private_limited',
            'gst_number' => '27AABCU9603A1Z5',
            'pan_number' => 'AABCU9603A',
            'aadhar_number' => '123456789012',
            'established_year' => 2015,
            'employee_count' => 40,
            'nature_of_products' => 'Cricket bats',
            'manufacturing_location' => 'Meerut',
            'is_product_customizable' => true,
            'selling_on_other_platforms' => false,
            ...$overrides,
        ];
    }

    /** @return array<string, string> */
    protected function addressData(array $overrides = []): array
    {
        return [
            'address_line_1' => '12 Suraj Kund Road',
            'city' => 'Meerut',
            'state' => 'Uttar Pradesh',
            'country' => 'India',
            'postal_code' => '250001',
            ...$overrides,
        ];
    }

    protected function supplier(array $overrides = []): Manufacturer
    {
        $slug = 'supplier-'.uniqid();

        $supplier = Manufacturer::create($this->completeSupplierData([
            'user_id' => User::factory()->create()->id,
            'company_slug' => $slug,
            'email' => $slug.'@sbc.test',
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
            ...$overrides,
        ]));
        $supplier->addresses()->create(['type' => 'registered', ...$this->addressData()]);

        return $supplier;
    }

    protected function category(string $name = 'Test Sport', ?Category $parent = null): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => str($name)->slug().'-'.uniqid(),
            'parent_id' => $parent?->id,
            'is_active' => true,
        ]);
    }

    /** A product with everything needed for publication. */
    protected function product(array $overrides = [], array $inventory = []): Product
    {
        $name = $overrides['name'] ?? 'Match Bat';

        $product = Product::create([
            'manufacturer_id' => $overrides['manufacturer_id'] ?? $this->supplier()->id,
            'category_id' => $overrides['category_id'] ?? $this->category()->id,
            'name' => $name,
            'slug' => str($name)->slug().'-'.uniqid(),
            'sku' => 'SKU-'.uniqid(),
            'description' => 'A complete description.',
            'primary_image' => 'products/photo.jpg',
            'base_price' => 1000,
            'moq' => 10,
            'status' => ProductStatus::Approved->value,
            ...$overrides,
        ]);
        $product->inventory()->create(['stock_quantity' => 50, 'stock_status' => 'in_stock', 'lead_time_days' => 7, ...$inventory]);

        return $product;
    }
}
