<?php

namespace Database\Seeders;

use App\Enums\AttributeInputType;
use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ManufacturerDocumentType;
use App\Enums\ProductStatus;
use App\Enums\UserStatus;
use App\Models\AttributeOption;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Manufacturer;
use App\Models\ManufacturerAddress;
use App\Models\ManufacturerDocument;
use App\Models\ManufacturerVerification;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use App\Models\ProductInventory;
use App\Models\ProductPricingTier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class MarketplaceDataSeeder extends Seeder
{
    /** @var array<string, Category> */
    private array $categories = [];

    /** @var array<string, array<string, CategoryAttribute>> */
    private array $attributes = [];

    private ?int $adminId = null;

    public function run(): void
    {
        $this->adminId = User::query()->where('email', 'admin@sbc.com')->value('id');

        Role::firstOrCreate(['name' => 'Manufacturer', 'guard_name' => 'web']);

        $this->seedCategories();
        $this->seedManufacturersAndProducts();
    }

    private function seedCategories(): void
    {
        $attributeDefinitions = [
            'cricket' => [
                ['name' => 'Grade', 'slug' => 'grade', 'type' => AttributeInputType::Select, 'options' => ['English Willow', 'Kashmir Willow', 'Popular Willow']],
                ['name' => 'Age Group', 'slug' => 'age-group', 'type' => AttributeInputType::Select, 'options' => ['Kids', 'Youth', 'Adult', 'All Ages']],
                ['name' => 'Weight (kg)', 'slug' => 'weight-kg', 'type' => AttributeInputType::Number],
            ],
        ];

        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();

        foreach ($categories as $category) {
            $this->categories[$category->slug] = $category;
            $this->attributes[$category->slug] = [];
        }

        foreach ($attributeDefinitions as $slug => $definitions) {
            $category = $this->categories[$slug] ?? null;

            if (! $category) {
                continue;
            }

            foreach ($definitions as $index => $attributeDefinition) {
                $attribute = CategoryAttribute::query()->firstOrNew([
                    'category_id' => $category->id,
                    'slug' => $attributeDefinition['slug'],
                ]);

                if (! $attribute->exists) {
                    $attribute->id = $this->newUuid();
                }

                $attribute->fill([
                    'name' => $attributeDefinition['name'],
                    'input_type' => $attributeDefinition['type']->value,
                    'is_required' => true,
                    'is_filterable' => true,
                    'is_variant' => false,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ])->save();

                $this->attributes[$slug][$attributeDefinition['slug']] = $attribute;

                if (! empty($attributeDefinition['options'])) {
                    $attribute->options()->delete();

                    foreach ($attributeDefinition['options'] as $optionIndex => $optionLabel) {
                        AttributeOption::query()->create([
                            'id' => $this->newUuid(),
                            'attribute_id' => $attribute->id,
                            'label' => $optionLabel,
                            'value' => Str::slug($optionLabel),
                            'sort_order' => $optionIndex + 1,
                        ]);
                    }
                }
            }
        }
    }

    private function seedManufacturersAndProducts(): void
    {
        $manufacturers = [
            [
                'company_name' => 'FitPro Sports Manufacturing',
                'company_slug' => 'fitpro-sports',
                'email' => 'info@fitprosports.in',
                'password' => 'Manufacturer@123',
                'business_type' => 'Sports Goods Manufacturer',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
                'category' => 'bats',
                'attribute_category' => 'cricket',
                'logo' => 'feature-network.jpg',
                'banner' => 'showcase-team.jpg',
                'products' => [
                    ['name' => 'Professional Cricket Bat', 'sku' => 'FIT-CB-001', 'price' => 1450, 'category' => 'bats', 'attribute_category' => 'cricket'],
                    ['name' => 'Training Football Size 5', 'sku' => 'FIT-FB-002', 'price' => 380, 'category' => 'footballs', 'attribute_category' => 'football'],
                    ['name' => 'Adjustable Dumbbell Set', 'sku' => 'FIT-DB-003', 'price' => 2200, 'category' => 'dumbbells', 'attribute_category' => 'gym'],
                    ['name' => 'Yoga Mat Premium', 'sku' => 'FIT-YM-004', 'price' => 290, 'category' => 'mats', 'attribute_category' => 'yoga'],
                    ['name' => 'Outdoor Camping Tent', 'sku' => 'FIT-CT-005', 'price' => 3500, 'category' => 'tents', 'attribute_category' => 'outdoor'],
                ],
            ],
        ];

        foreach ($manufacturers as $index => $data) {
            $this->seedManufacturerWithProducts($data, $index);
        }
    }

  /**
   * @param  array<string, mixed>  $data
   */
    private function seedManufacturerWithProducts(array $data, int $index): void
    {
        $user = User::query()->firstOrNew(['email' => $data['email']]);

        if (! $user->exists) {
            $user->uuid = (string) Str::uuid();
        }

        $user->fill([
                'name' => $data['company_name'].' Admin',
                'password' => Hash::make($data['password']),
                'phone' => '98'.str_pad((string) (10000000 + $index), 8, '0', STR_PAD_LEFT),
                'status' => UserStatus::ACTIVE->value,
                'email_verified_at' => now(),
            ])->save();

        $user->syncRoles(['Manufacturer']);

        $logoPath = $this->copyToStorage("assets/marketplace/images/{$data['logo']}", "manufacturers/logos/{$data['company_slug']}.jpg");
        $bannerPath = $this->copyToStorage("assets/marketplace/images/{$data['banner']}", "manufacturers/documents/{$data['company_slug']}/factory-banner.jpg");

        $manufacturer = Manufacturer::query()->firstOrNew(['company_slug' => $data['company_slug']]);

        if (! $manufacturer->exists) {
            $manufacturer->id = $this->newUuid();
        }

        $manufacturer->fill([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'company_logo' => $logoPath,
                'contact_person_name' => 'Operations Manager',
                'contact_person_designation' => 'Head of Sales',
                'phone' => $user->phone,
                'email' => $data['email'],
                'website' => 'https://'.Str::slug($data['company_name']).'.example.in',
                'business_type' => $data['business_type'],
                'business_description' => "{$data['company_name']} is a verified B2B manufacturer on Seller Buyer Club, supplying quality {$data['business_type']} products to wholesale buyers across India.",
                'gst_number' => '27AABCU'.str_pad((string) (9600 + $index), 4, '0', STR_PAD_LEFT).'A1Z5',
                'pan_number' => 'AABCU'.str_pad((string) (9600 + $index), 4, '0', STR_PAD_LEFT).'A',
                'established_year' => 2005 + $index,
                'employee_count' => 50 + ($index * 25),
                'annual_turnover' => 5000000 + ($index * 2500000),
                'approval_status' => ManufacturerApprovalStatus::Approved->value,
                'approved_by' => $this->adminId,
                'approved_at' => now()->subDays(30 - $index),
            ])->save();

        $this->upsertAddress($manufacturer, 'registered', [
                'address_line_1' => 'Plot '.($index + 10).', Industrial Area Phase '.($index + 1),
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => 'India',
                'postal_code' => (string) (400000 + ($index * 1111)),
                'is_default' => true,
            ]);

        $this->upsertAddress($manufacturer, 'factory', [
                'address_line_1' => 'Factory Unit '.($index + 1).', MIDC Industrial Estate',
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => 'India',
                'postal_code' => (string) (400100 + ($index * 1111)),
                'is_default' => false,
            ]);

        $document = ManufacturerDocument::query()->firstOrNew([
            'manufacturer_id' => $manufacturer->id,
            'document_type' => ManufacturerDocumentType::FactoryImage->value,
            'original_file_name' => 'factory-banner.jpg',
        ]);

        if (! $document->exists) {
            $document->id = $this->newUuid();
        }

        $document->fill([
                'file_path' => $bannerPath,
                'mime_type' => 'image/jpeg',
                'file_size' => Storage::disk('public')->size($bannerPath),
                'verification_status' => 'approved',
                'verified_by' => $this->adminId,
                'verified_at' => now(),
            ])->save();

        if (! ManufacturerVerification::query()->where('manufacturer_id', $manufacturer->id)->where('action', 'approved')->exists()) {
            ManufacturerVerification::query()->create([
                'id' => $this->newUuid(),
                'manufacturer_id' => $manufacturer->id,
                'action' => 'approved',
                'remarks' => 'Seeded verified manufacturer for marketplace demo.',
                'performed_by' => $this->adminId,
            ]);
        }

        $defaultCategory = $this->categories[$data['category']] ?? null;
        $defaultAttributeCategorySlug = $data['attribute_category'] ?? $data['category'];
        $defaultCategoryAttributes = $this->attributes[$defaultAttributeCategorySlug] ?? [];

        foreach ($data['products'] as $productIndex => $productData) {
            $categorySlug = $productData['category'] ?? $data['category'];
            $attributeCategorySlug = $productData['attribute_category'] ?? $data['attribute_category'] ?? $categorySlug;
            $category = $this->categories[$categorySlug] ?? $defaultCategory;
            $categoryAttributes = $this->attributes[$attributeCategorySlug] ?? $defaultCategoryAttributes;

            if (! $category) {
                continue;
            }

            $slug = Str::slug($productData['name']);
            $imageFile = ['feature-catalog.jpg', 'feature-pricing.jpg', 'feature-network.jpg', 'feature-security.jpg', 'feature-support.jpg'][$productIndex % 5];
            $imagePath = $this->copyToStorage(
                "assets/marketplace/images/{$imageFile}",
                "products/{$manufacturer->id}/{$slug}.jpg",
            );

            $product = Product::query()->firstOrNew(['sku' => $productData['sku']]);

            if (! $product->exists) {
                $product->id = $this->newUuid();
            }

            $product->fill([
                    'manufacturer_id' => $manufacturer->id,
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'slug' => $slug,
                    'brand' => $data['company_name'],
                    'short_description' => "Wholesale {$productData['name']} from {$data['company_name']}.",
                    'description' => "High-quality {$productData['name']} manufactured by {$data['company_name']}. Ideal for bulk procurement with transparent MOQ-based pricing tiers.",
                    'primary_image' => $imagePath,
                    'base_price' => $productData['price'],
                    'moq' => 10,
                    'status' => ProductStatus::Approved->value,
                    'approved_by' => $this->adminId,
                    'approved_at' => now()->subDays(20 - $productIndex),
                ])->save();

            $inventory = ProductInventory::query()->firstOrNew(['product_id' => $product->id]);

            if (! $inventory->exists) {
                $inventory->id = $this->newUuid();
            }

            $inventory->fill([
                    'stock_quantity' => 500 + ($productIndex * 100),
                    'stock_status' => 'in_stock',
                    'lead_time_days' => 7,
                    'manufacturing_time_days' => 14,
                ])->save();

            ProductPricingTier::query()->where('product_id', $product->id)->delete();
            foreach ([
                ['min' => 10, 'max' => 49, 'price' => $productData['price']],
                ['min' => 50, 'max' => 199, 'price' => round($productData['price'] * 0.92, 2)],
                ['min' => 200, 'max' => null, 'price' => round($productData['price'] * 0.85, 2)],
            ] as $tier) {
                ProductPricingTier::query()->create([
                    'id' => $this->newUuid(),
                    'product_id' => $product->id,
                    'min_quantity' => $tier['min'],
                    'max_quantity' => $tier['max'],
                    'price' => $tier['price'],
                ]);
            }

            $this->seedProductAttributes($product, $categoryAttributes, $productIndex);
        }
    }

    /**
     * @param  array<string, CategoryAttribute>  $categoryAttributes
     */
    private function seedProductAttributes(Product $product, array $categoryAttributes, int $productIndex): void
    {
        $product->attributeValues()->delete();

        foreach ($categoryAttributes as $slug => $attribute) {
            $value = match ($attribute->input_type) {
                AttributeInputType::Select, AttributeInputType::Radio => $attribute->options()->orderBy('sort_order')->skip($productIndex % max(1, $attribute->options()->count()))->value('value')
                    ?? $attribute->options()->orderBy('sort_order')->value('value'),
                AttributeInputType::Number => (string) (100 + ($productIndex * 25)),
                AttributeInputType::Checkbox => 'yes',
                AttributeInputType::Color => '#1e3a5f',
                default => 'Standard',
            };

            if (blank($value)) {
                continue;
            }

            ProductAttributeValue::query()->create([
                'id' => $this->newUuid(),
                'product_id' => $product->id,
                'attribute_id' => $attribute->id,
                'value' => $value,
            ]);
        }
    }

    /**
     * Copy a bundled demo image onto the public disk. Going through the disk (not a raw file copy)
     * lets tests swap it for Storage::fake(), so test runs don't fill the real storage folder.
     */
    private function copyToStorage(string $publicRelativePath, string $storagePath): string
    {
        Storage::disk('public')->put($storagePath, File::get(public_path($publicRelativePath)));

        return $storagePath;
    }

    private function newUuid(): string
    {
        return (string) Str::uuid();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function upsertAddress(Manufacturer $manufacturer, string $type, array $payload): void
    {
        $address = ManufacturerAddress::query()->firstOrNew([
            'manufacturer_id' => $manufacturer->id,
            'type' => $type,
        ]);

        if (! $address->exists) {
            $address->id = $this->newUuid();
        }

        $address->fill($payload)->save();
    }
}
