<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_category_index_supports_search_and_filters(): void
    {
        Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);
        Category::create(['name' => 'Furniture', 'slug' => 'furniture', 'is_active' => false]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['search' => 'Electro']));

        $response->assertOk();
        $this->assertTrue($response->viewData('categories')->contains('name', 'Electronics'));
        $this->assertFalse($response->viewData('categories')->contains('name', 'Furniture'));

        $inactiveResponse = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['is_active' => '0']));

        $inactiveResponse->assertOk();
        $this->assertTrue($inactiveResponse->viewData('categories')->contains('name', 'Furniture'));
        $this->assertFalse($inactiveResponse->viewData('categories')->contains('name', 'Electronics'));
    }

    public function test_admin_can_create_nested_categories_with_unique_slug(): void
    {
        $parent = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'is_active' => true]);

        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'parent_id' => $parent->id,
                'name' => 'Clothing',
                'description' => 'Apparel and garments',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $child = Category::where('parent_id', $parent->id)->firstOrFail();

        $this->assertSame('clothing-1', $child->slug);
        $this->assertDatabaseHas('categories', [
            'id' => $child->id,
            'parent_id' => $parent->id,
            'name' => 'Clothing',
        ]);
        $this->assertTrue(Activity::forSubject($child)->exists());
    }

    public function test_category_show_displays_children_and_metadata(): void
    {
        $parent = Category::create(['name' => 'Sports', 'slug' => 'sports', 'is_active' => true]);
        $child = Category::create([
            'name' => 'Badminton',
            'slug' => 'badminton',
            'parent_id' => $parent->id,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.categories.show', $parent))
            ->assertOk()
            ->assertSee('Sports')
            ->assertSee('Badminton')
            ->assertSee('Child Categories')
            ->assertSee('Activity Log');
    }

    public function test_cannot_assign_category_to_its_own_descendant(): void
    {
        $root = Category::create(['name' => 'Root', 'slug' => 'root', 'is_active' => true]);
        $child = Category::create(['name' => 'Child', 'slug' => 'child', 'parent_id' => $root->id, 'is_active' => true]);

        $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $root), [
                'parent_id' => $child->id,
                'name' => 'Root',
                'slug' => 'root',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_cannot_delete_category_with_children(): void
    {
        $parent = Category::create(['name' => 'Parent Cat', 'slug' => 'parent-cat', 'is_active' => true]);
        Category::create(['name' => 'Child Cat', 'slug' => 'child-cat', 'parent_id' => $parent->id, 'is_active' => true]);

        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $parent))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $parent->id, 'deleted_at' => null]);
    }

    public function test_top_level_filter_returns_only_root_categories(): void
    {
        $root = Category::create(['name' => 'Root Only', 'slug' => 'root-only', 'is_active' => true]);
        Category::create(['name' => 'Nested', 'slug' => 'nested', 'parent_id' => $root->id, 'is_active' => true]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['parent_id' => 'root']));

        $response->assertOk();
        $this->assertTrue($response->viewData('categories')->contains('name', 'Root Only'));
        $this->assertFalse($response->viewData('categories')->contains('name', 'Nested'));
    }
}
