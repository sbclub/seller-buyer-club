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
        $definitions = [
            'textiles-apparel' => [
                'name' => 'Textiles & Apparel',
                'description' => 'Fabrics, garments, and textile products for wholesale buyers.',
                'attributes' => [
                    ['name' => 'Material', 'slug' => 'material', 'type' => AttributeInputType::Select, 'options' => ['Cotton', 'Polyester', 'Blended', 'Silk']],
                    ['name' => 'Size', 'slug' => 'size', 'type' => AttributeInputType::Select, 'options' => ['S', 'M', 'L', 'XL', 'XXL']],
                    ['name' => 'GSM', 'slug' => 'gsm', 'type' => AttributeInputType::Number],
                    ['name' => 'Color', 'slug' => 'color', 'type' => AttributeInputType::Color],
                ],
            ],
            'electronics-components' => [
                'name' => 'Electronics & Components',
                'description' => 'Electronic parts, devices, and components for B2B procurement.',
                'attributes' => [
                    ['name' => 'Voltage', 'slug' => 'voltage', 'type' => AttributeInputType::Select, 'options' => ['110V', '220V', 'Dual Voltage']],
                    ['name' => 'Warranty', 'slug' => 'warranty', 'type' => AttributeInputType::Select, 'options' => ['6 Months', '1 Year', '2 Years']],
                    ['name' => 'Certification', 'slug' => 'certification', 'type' => AttributeInputType::Select, 'options' => ['BIS', 'CE', 'ISO', 'RoHS']],
                ],
            ],
            'sports-fitness' => [
                'name' => 'Sports & Fitness',
                'description' => 'Sports equipment and fitness gear from verified manufacturers.',
                'attributes' => [
                    ['name' => 'Sport Type', 'slug' => 'sport-type', 'type' => AttributeInputType::Select, 'options' => ['Cricket', 'Football', 'Gym', 'Yoga', 'Outdoor']],
                    ['name' => 'Age Group', 'slug' => 'age-group', 'type' => AttributeInputType::Select, 'options' => ['Kids', 'Youth', 'Adult', 'All Ages']],
                    ['name' => 'Weight (kg)', 'slug' => 'weight-kg', 'type' => AttributeInputType::Number],
                ],
            ],
            'home-kitchen' => [
                'name' => 'Home & Kitchen',
                'description' => 'Kitchenware, appliances, and home essentials at wholesale prices.',
                'attributes' => [
                    ['name' => 'Material', 'slug' => 'material', 'type' => AttributeInputType::Select, 'options' => ['Stainless Steel', 'Aluminium', 'Ceramic', 'Plastic']],
                    ['name' => 'Capacity', 'slug' => 'capacity', 'type' => AttributeInputType::Text],
                    ['name' => 'Dishwasher Safe', 'slug' => 'dishwasher-safe', 'type' => AttributeInputType::Checkbox, 'options' => ['Yes']],
                ],
            ],
            'industrial-supplies' => [
                'name' => 'Industrial Supplies',
                'description' => 'Tools, machinery parts, and industrial equipment for businesses.',
                'attributes' => [
                    ['name' => 'Grade', 'slug' => 'grade', 'type' => AttributeInputType::Select, 'options' => ['Commercial', 'Industrial', 'Heavy Duty']],
                    ['name' => 'Dimensions', 'slug' => 'dimensions', 'type' => AttributeInputType::Text],
                    ['name' => 'Load Capacity (kg)', 'slug' => 'load-capacity', 'type' => AttributeInputType::Number],
                ],
            ],
        ];

        foreach ($definitions as $slug => $definition) {
            $category = Category::query()->firstOrNew(['slug' => $slug]);

            if (! $category->exists) {
                $category->id = $this->newUuid();
            }

            $category->fill([
                'name' => $definition['name'],
                'description' => $definition['description'],
                'sort_order' => count($this->categories) + 1,
                'is_active' => true,
            ])->save();

            $this->categories[$slug] = $category;
            $this->attributes[$slug] = [];

            foreach ($definition['attributes'] as $index => $attributeDefinition) {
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
                'company_name' => 'Apex Textiles India',
                'company_slug' => 'apex-textiles-india',
                'email' => 'contact@apextextiles.in',
                'password' => 'Manufacturer@123',
                'business_type' => 'Textile Manufacturer',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'category' => 'textiles-apparel',
                'logo' => 'feature-verified.jpg',
                'banner' => 'hero-facility.jpg',
                'products' => [
                    ['name' => 'Premium Cotton T-Shirt', 'sku' => 'ATX-TS-001', 'price' => 189],
                    ['name' => 'Polyester Sports Jersey', 'sku' => 'ATX-SJ-002', 'price' => 245],
                    ['name' => 'Blended Polo Shirt', 'sku' => 'ATX-PS-003', 'price' => 320],
                    ['name' => 'Cotton Kurta Fabric Roll', 'sku' => 'ATX-KF-004', 'price' => 450],
                    ['name' => 'Silk Blend Saree Fabric', 'sku' => 'ATX-SF-005', 'price' => 890],
                ],
            ],
            [
                'company_name' => 'Nova Electronics Pvt Ltd',
                'company_slug' => 'nova-electronics',
                'email' => 'sales@novaelectronics.in',
                'password' => 'Manufacturer@123',
                'business_type' => 'Electronics Manufacturer',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'category' => 'electronics-components',
                'logo' => 'feature-catalog.jpg',
                'banner' => 'mfg-banner-default.jpg',
                'products' => [
                    ['name' => 'LED Panel Light 24W', 'sku' => 'NOV-LED-001', 'price' => 420],
                    ['name' => 'USB-C Power Adapter 65W', 'sku' => 'NOV-PA-002', 'price' => 680],
                    ['name' => 'Industrial Relay Module', 'sku' => 'NOV-RL-003', 'price' => 350],
                    ['name' => 'Smart Motion Sensor', 'sku' => 'NOV-MS-004', 'price' => 275],
                    ['name' => 'PCB Assembly Board', 'sku' => 'NOV-PCB-005', 'price' => 1200],
                ],
            ],
            [
                'company_name' => 'FitPro Sports Manufacturing',
                'company_slug' => 'fitpro-sports',
                'email' => 'info@fitprosports.in',
                'password' => 'Manufacturer@123',
                'business_type' => 'Sports Goods Manufacturer',
                'city' => 'Ludhiana',
                'state' => 'Punjab',
                'category' => 'sports-fitness',
                'logo' => 'feature-network.jpg',
                'banner' => 'showcase-team.jpg',
                'products' => [
                    ['name' => 'Professional Cricket Bat', 'sku' => 'FIT-CB-001', 'price' => 1450],
                    ['name' => 'Training Football Size 5', 'sku' => 'FIT-FB-002', 'price' => 380],
                    ['name' => 'Adjustable Dumbbell Set', 'sku' => 'FIT-DB-003', 'price' => 2200],
                    ['name' => 'Yoga Mat Premium', 'sku' => 'FIT-YM-004', 'price' => 290],
                    ['name' => 'Outdoor Camping Tent', 'sku' => 'FIT-CT-005', 'price' => 3500],
                ],
            ],
            [
                'company_name' => 'KitchenCraft India',
                'company_slug' => 'kitchencraft-india',
                'email' => 'hello@kitchencraft.in',
                'password' => 'Manufacturer@123',
                'business_type' => 'Kitchenware Manufacturer',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'category' => 'home-kitchen',
                'logo' => 'feature-pricing.jpg',
                'banner' => 'step-connect.jpg',
                'products' => [
                    ['name' => 'Stainless Steel Cookware Set', 'sku' => 'KIT-CW-001', 'price' => 1850],
                    ['name' => 'Non-Stick Frying Pan 28cm', 'sku' => 'KIT-FP-002', 'price' => 520],
                    ['name' => 'Ceramic Dinner Set 24pc', 'sku' => 'KIT-DS-003', 'price' => 2400],
                    ['name' => 'Insulated Water Bottle 1L', 'sku' => 'KIT-WB-004', 'price' => 180],
                    ['name' => 'Commercial Blender 2L', 'sku' => 'KIT-BL-005', 'price' => 4200],
                ],
            ],
            [
                'company_name' => 'Bharat Industrial Tools',
                'company_slug' => 'bharat-industrial-tools',
                'email' => 'orders@bharattools.in',
                'password' => 'Manufacturer@123',
                'business_type' => 'Industrial Equipment Supplier',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'category' => 'industrial-supplies',
                'logo' => 'feature-security.jpg',
                'banner' => 'hero-b2b-trade.jpg',
                'products' => [
                    ['name' => 'Heavy Duty Wrench Set', 'sku' => 'BHT-WS-001', 'price' => 980],
                    ['name' => 'Industrial Safety Helmet', 'sku' => 'BHT-SH-002', 'price' => 320],
                    ['name' => 'Hydraulic Floor Jack 3T', 'sku' => 'BHT-FJ-003', 'price' => 5600],
                    ['name' => 'Steel Storage Rack 5-Tier', 'sku' => 'BHT-SR-004', 'price' => 4100],
                    ['name' => 'Pallet Truck 2.5T', 'sku' => 'BHT-PT-005', 'price' => 18500],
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
                'file_size' => File::size(storage_path('app/public/'.$bannerPath)),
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

        $category = $this->categories[$data['category']];
        $categoryAttributes = $this->attributes[$data['category']];

        foreach ($data['products'] as $productIndex => $productData) {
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

    private function copyToStorage(string $publicRelativePath, string $storagePath): string
    {
        $source = public_path($publicRelativePath);
        $destination = storage_path('app/public/'.$storagePath);

        File::ensureDirectoryExists(dirname($destination));
        File::copy($source, $destination);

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
