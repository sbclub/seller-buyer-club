<?php

namespace Tests\Feature;

use App\Enums\AttributeInputType;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class CategoryAttributeManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_attribute_index_filters_by_category_and_input_type(): void
    {
        $clothing = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'is_active' => true]);
        $sports = Category::create(['name' => 'Sports', 'slug' => 'sports', 'is_active' => true]);

        CategoryAttribute::create([
            'category_id' => $clothing->id,
            'name' => 'Color',
            'slug' => 'color',
            'input_type' => AttributeInputType::Select->value,
            'is_active' => true,
        ]);

        CategoryAttribute::create([
            'category_id' => $sports->id,
            'name' => 'Weight',
            'slug' => 'weight',
            'input_type' => AttributeInputType::Number->value,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.category-attributes.index', [
                'category_id' => $clothing->id,
                'input_type' => 'select',
            ]));

        $response->assertOk();
        $attributes = $response->viewData('attributes');
        $this->assertTrue($attributes->contains('name', 'Color'));
        $this->assertFalse($attributes->contains('name', 'Weight'));
    }

    public function test_admin_can_create_select_attribute_with_options(): void
    {
        $category = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'is_active' => true]);

        $this->actingAs($this->admin)
            ->post(route('admin.category-attributes.store'), [
                'category_id' => $category->id,
                'name' => 'Size',
                'input_type' => 'select',
                'is_required' => '1',
                'is_active' => '1',
                'sort_order' => 1,
                'options' => [
                    ['label' => 'Small', 'value' => 's'],
                    ['label' => 'Medium', 'value' => 'm'],
                    ['label' => 'Large', 'value' => 'l'],
                ],
            ])
            ->assertRedirect();

        $attribute = CategoryAttribute::where('category_id', $category->id)->where('slug', 'size')->firstOrFail();

        $this->assertSame(3, $attribute->options()->count());
        $this->assertDatabaseHas('attribute_options', ['attribute_id' => $attribute->id, 'value' => 'm']);
        $this->assertTrue(Activity::forSubject($attribute)->exists());
    }

    public function test_select_attribute_requires_at_least_one_option(): void
    {
        $category = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'is_active' => true]);

        $this->actingAs($this->admin)
            ->post(route('admin.category-attributes.store'), [
                'category_id' => $category->id,
                'name' => 'Color',
                'input_type' => 'select',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('options');
    }

    public function test_duplicate_slug_within_same_category_is_auto_resolved(): void
    {
        $category = Category::create(['name' => 'Sports', 'slug' => 'sports', 'is_active' => true]);

        CategoryAttribute::create([
            'category_id' => $category->id,
            'name' => 'Material',
            'slug' => 'material',
            'input_type' => AttributeInputType::Text->value,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.category-attributes.store'), [
                'category_id' => $category->id,
                'name' => 'Material',
                'input_type' => 'text',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('category_attributes', [
            'category_id' => $category->id,
            'slug' => 'material-1',
        ]);
    }

    public function test_attribute_show_displays_options_and_category_mapping(): void
    {
        $category = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'is_active' => true]);
        $attribute = CategoryAttribute::create([
            'category_id' => $category->id,
            'name' => 'Color',
            'slug' => 'color',
            'input_type' => AttributeInputType::Color->value,
            'is_active' => true,
        ]);
        $attribute->options()->create(['label' => 'Red', 'value' => 'red', 'sort_order' => 0]);

        $this->actingAs($this->admin)
            ->get(route('admin.category-attributes.show', $attribute))
            ->assertOk()
            ->assertSee('Color')
            ->assertSee('Clothing')
            ->assertSee('Red')
            ->assertSee('Activity Log');
    }
}
