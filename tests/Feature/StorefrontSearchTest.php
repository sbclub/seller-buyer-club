<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;

/** QA-02, QA-23, QA-29 and the "only approved items are public" checks. */
class StorefrontSearchTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    public function test_filters_show_count_removable_chips_and_a_useful_empty_state(): void
    {
        $category = $this->category('Hockey');
        $this->product(['name' => 'Field Stick', 'category_id' => $category->id, 'base_price' => 500]);

        $this->get(route('products.index', ['search' => 'Stick', 'category_id' => $category->id, 'min_price' => 100]))
            ->assertOk()->assertSee('1 product')->assertSee('Filters (3)')
            ->assertSee('Remove filter Hockey')->assertSee('From ₹100');

        $this->get(route('products.index', ['search' => 'zzz', 'category_id' => $category->id]))
            ->assertOk()->assertSee('No products match these filters')
            ->assertSee(e(route('quote.create', ['search' => 'zzz', 'category_id' => $category->id])), false);
    }

    public function test_price_range_is_checked_and_boundaries_are_included(): void
    {
        $this->product(['name' => 'Cheap Ball', 'base_price' => 99.5]);
        $this->product(['name' => 'Dear Ball', 'base_price' => 250]);

        $this->get(route('products.index', ['min_price' => 200, 'max_price' => 100, 'search' => 'Ball']))
            ->assertRedirect(route('products.index', ['search' => 'Ball']))->assertSessionHasErrors('max_price');
        $this->get(route('products.index', ['search' => 'Ball']))->assertOk()->assertSee('must be the same as or higher');

        $expect = fn (array $range, array $see, array $not) => tap($this->get(route('products.index', $range))->assertOk(), function ($page) use ($see, $not) {
            foreach ($see as $name) {
                $page->assertSee($name);
            }
            foreach ($not as $name) {
                $page->assertDontSee($name);
            }
        });
        $expect(['min_price' => 250, 'max_price' => 250], ['Dear Ball'], ['Cheap Ball']);
        $expect(['min_price' => '99.5', 'max_price' => '99.5'], ['Cheap Ball'], ['Dear Ball']);
        $expect(['min_price' => 0], ['Cheap Ball', 'Dear Ball'], []);
        $expect(['max_price' => 0], [], ['Cheap Ball', 'Dear Ball']);
        $expect(['min_price' => 100], ['Dear Ball'], ['Cheap Ball']);
        $expect(['max_price' => 100], ['Cheap Ball'], ['Dear Ball']);
        $this->get(route('products.index', ['min_price' => -5]))->assertSessionHasErrors('min_price');
    }

    public function test_only_approved_products_of_approved_suppliers_are_public(): void
    {
        foreach (['draft', 'pending_approval', 'rejected', 'archived'] as $status) {
            if (\App\Enums\ProductStatus::tryFrom($status)) {
                $hidden = $this->product(['name' => "Secret {$status}", 'status' => $status]);
                $this->get(route('products.show', $hidden->slug))->assertNotFound();
            }
        }
        foreach (['draft', 'pending', 'under_review', 'rejected', 'suspended'] as $status) {
            $hidden = $this->product(['name' => "Secret {$status}", 'manufacturer_id' => $this->supplier(['company_name' => "Secret Works {$status}", 'approval_status' => $status])->id]);
            $this->get(route('products.show', $hidden->slug))->assertNotFound();
        }

        $this->get(route('products.index', ['search' => 'Secret']))->assertSee('0 products')->assertDontSee('Secret Works');
        $this->get(route('manufacturers.index', ['search' => 'Secret']))->assertDontSee('Secret Works pending')->assertDontSee('Secret Works draft');
    }

    public function test_parent_category_rolls_up_its_children(): void
    {
        $this->seed(DatabaseSeeder::class);
        $cricket = Category::where('slug', 'cricket')->firstOrFail();
        $before = Category::publicProductCounts()[$cricket->id] ?? 0;
        $bat = $this->product(['name' => 'Roll Up Bat', 'category_id' => $cricket->children()->where('slug', 'bats')->value('id')]);

        $this->assertSame($before + 1, Category::publicProductCounts()[$cricket->id]);
        $this->get(route('products.index', ['category_id' => $cricket->id, 'search' => 'Roll Up']))->assertSee($bat->name);
    }

    public function test_supplier_contact_details_are_never_public(): void
    {
        $supplier = $this->supplier(['phone' => '9811122233', 'email' => 'private@works.test', 'whatsapp_number' => '9811122244', 'contact_person_name' => 'Hidden Person', 'website' => 'https://works.example']);
        $supplier->addresses()->create(['type' => 'factory', ...$this->addressData(['address_line_1' => '9 Hidden Factory Lane'])]);
        $supplier->socialLinks()->create(['platform' => 'facebook', 'url' => 'https://facebook.com/hidden-works']);
        $product = $this->product(['manufacturer_id' => $supplier->id]);

        foreach ([route('manufacturers.show', $supplier), route('manufacturers.index'), route('products.show', $product->slug), route('products.index'), '/'] as $url) {
            $page = $this->get($url)->assertOk()->assertDontSee('negotiated directly')->assertDontSee('suppliers directly');
            foreach (['9811122233', '9811122244', 'private@works.test', 'Hidden Person', 'Hidden Factory', 'Suraj Kund', 'hidden-works', 'works.example'] as $secret) {
                $page->assertDontSee($secret);
            }
        }
        $this->get(route('manufacturers.show', $supplier))->assertSee('Meerut, Uttar Pradesh');
    }
}
