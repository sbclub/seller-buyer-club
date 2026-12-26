<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_seeder_replaces_old_categories_with_sheet_hierarchy(): void
    {
        $legacyCategory = Category::query()->create([
            'name' => 'Legacy Category',
            'slug' => 'legacy-category',
            'is_active' => true,
        ]);

        $this->seed(CategorySeeder::class);

        $this->assertDatabaseMissing('categories', ['id' => $legacyCategory->id]);

        $cricket = Category::query()->whereNull('parent_id')->where('slug', 'cricket')->first();
        $this->assertNotNull($cricket);
        $this->assertSame('Cricket', $cricket->name);

        $cricketItems = Category::query()
            ->where('parent_id', $cricket->id)
            ->orderBy('sort_order')
            ->pluck('name')
            ->all();

        $this->assertSame([
            'Bats',
            'Balls',
            'Pads',
            'Gloves',
            'Helmets',
            'Stumps',
        ], $cricketItems);

        $mainCategoryNames = Category::query()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->pluck('name')
            ->all();

        $this->assertSame([
            'Cricket',
            'Football',
            'Gym',
            'Yoga',
            'Outdoor',
            'Badminton',
        ], $mainCategoryNames);

        $badminton = Category::query()->where('slug', 'badminton')->firstOrFail();
        $this->assertTrue(Category::query()->where('parent_id', $badminton->id)->where('name', 'Shuttlecocks')->exists());
    }
}
