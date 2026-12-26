<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ProductStatus;
use App\Enums\SampleRequestStatus;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Models\ProductInquiry;
use App\Models\SampleRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryAndSampleRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_product_inquiry(): void
    {
        $product = $this->createApprovedProduct();

        $response = $this->post(route('products.inquiries.store', $product), [
            'contact_name' => 'Jane Buyer',
            'contact_email' => 'jane@example.com',
            'contact_phone' => '9876543210',
            'message' => 'I need pricing for bulk orders.',
            'quantity' => 500,
        ]);

        $response->assertRedirect(route('products.show', $product));
        $response->assertSessionHas('submission');

        $this->assertDatabaseHas('product_inquiries', [
            'product_id' => $product->id,
            'contact_name' => 'Jane Buyer',
            'contact_email' => 'jane@example.com',
            'contact_phone' => '9876543210',
            'message' => 'I need pricing for bulk orders.',
            'quantity' => 500,
            'status' => InquiryStatus::Open->value,
        ]);

        $inquiry = ProductInquiry::first();
        $this->assertStringStartsWith('INQ-', $inquiry->inquiry_number);
    }

    public function test_guest_can_submit_sample_request(): void
    {
        $product = $this->createApprovedProduct();

        $response = $this->post(route('products.sample-requests.store', $product), [
            'contact_name' => 'John Sample',
            'contact_email' => 'john@example.com',
            'contact_phone' => '9123456789',
            'quantity' => 2,
            'shipping_address' => '42 Market Street, Mumbai, Maharashtra 400001',
            'message' => 'Please ship ASAP.',
        ]);

        $response->assertRedirect(route('products.show', $product));
        $response->assertSessionHas('submission');

        $this->assertDatabaseHas('sample_requests', [
            'product_id' => $product->id,
            'contact_name' => 'John Sample',
            'contact_email' => 'john@example.com',
            'contact_phone' => '9123456789',
            'quantity' => 2,
            'shipping_address' => '42 Market Street, Mumbai, Maharashtra 400001',
            'message' => 'Please ship ASAP.',
            'status' => SampleRequestStatus::Requested->value,
        ]);

        $sample = SampleRequest::first();
        $this->assertStringStartsWith('SMP-', $sample->request_number);
    }

    public function test_product_page_shows_inquiry_and_sample_forms(): void
    {
        $product = $this->createApprovedProduct();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Send Inquiry')
            ->assertSee('Order Sample')
            ->assertSee('inquiryModal')
            ->assertSee('sampleModal')
            ->assertSee('Submit Inquiry')
            ->assertSee('Submit Sample Request');
    }

    public function test_admin_can_view_inquiries_and_sample_requests(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@sbc.com')->firstOrFail();
        $product = $this->createApprovedProduct();

        ProductInquiry::create([
            'product_id' => $product->id,
            'manufacturer_id' => $product->manufacturer_id,
            'inquiry_number' => 'INQ-TEST-001',
            'contact_name' => 'Jane Buyer',
            'contact_email' => 'jane@example.com',
            'contact_phone' => '9876543210',
            'subject' => 'Inquiry: '.$product->name,
            'message' => 'Need a quote.',
            'status' => InquiryStatus::Open,
        ]);

        SampleRequest::create([
            'product_id' => $product->id,
            'manufacturer_id' => $product->manufacturer_id,
            'request_number' => 'SMP-TEST-001',
            'contact_name' => 'John Sample',
            'contact_email' => 'john@example.com',
            'contact_phone' => '9123456789',
            'quantity' => 1,
            'shipping_address' => 'Test address',
            'status' => SampleRequestStatus::Requested,
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee('INQ-TEST-001')
            ->assertSee('Jane Buyer');

        $inquiry = ProductInquiry::first();

        $this->get(route('admin.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee('Need a quote.')
            ->assertSee('jane@example.com');

        $this->get(route('admin.sample-requests.index'))
            ->assertOk()
            ->assertSee('SMP-TEST-001')
            ->assertSee('John Sample');

        $sample = SampleRequest::first();

        $this->get(route('admin.sample-requests.show', $sample))
            ->assertOk()
            ->assertSee('Test address');
    }

    public function test_inquiry_requires_valid_fields(): void
    {
        $product = $this->createApprovedProduct();

        $this->from(route('products.show', $product))
            ->post(route('products.inquiries.store', $product), [])
            ->assertRedirect(route('products.show', $product))
            ->assertSessionHasErrors(['contact_name', 'contact_email', 'contact_phone', 'message']);
    }

    private function createApprovedProduct(): Product
    {
        $user = User::factory()->create();

        $manufacturer = Manufacturer::create([
            'user_id' => $user->id,
            'company_name' => 'Acme Industries',
            'company_slug' => 'acme-industries',
            'contact_person_name' => 'Acme Owner',
            'phone' => '9000000001',
            'email' => 'acme@test.com',
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
        ]);

        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);

        return Product::create([
            'manufacturer_id' => $manufacturer->id,
            'category_id' => $category->id,
            'name' => 'Detail Widget',
            'slug' => 'detail-widget',
            'sku' => 'DET-1',
            'base_price' => 1200,
            'status' => ProductStatus::Approved->value,
        ]);
    }
}
