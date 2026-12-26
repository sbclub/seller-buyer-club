<?php

use App\Models\Category;
use App\Models\CategoryAttribute;
use Database\Seeders\CategoryAttributeSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Brings an existing catalogue up to the shared definitions without touching any
 * category, product or attribute value already stored. New databases are seeded.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Category::query()->exists()) {
            return;
        }

        DB::transaction(function () {
            $this->addShuttlecocks();
            $this->moveWillowGradeToBats();
            $this->renameWeight();

            (new CategoryAttributeSeeder)->run();
        });
    }

    public function down(): void
    {
        // Categories and attributes may be in use by products, so they are kept.
    }

    private function addShuttlecocks(): void
    {
        $badminton = Category::withTrashed()->whereNull('parent_id')->where('slug', 'badminton')->first()
            ?? Category::create([
                'name' => 'Badminton',
                'slug' => 'badminton',
                'description' => 'Badminton equipment for wholesale buyers.',
                'sort_order' => (int) Category::query()->whereNull('parent_id')->max('sort_order') + 1,
                'is_active' => true,
            ]);

        if ($badminton->trashed()) {
            $badminton->restore();
        }

        $exists = Category::query()->where('parent_id', $badminton->id)->where('name', 'Shuttlecocks')->exists();

        if (! $exists) {
            $slug = Category::withTrashed()->where('slug', 'shuttlecocks')->exists() ? 'badminton-shuttlecocks' : 'shuttlecocks';

            Category::create([
                'parent_id' => $badminton->id,
                'name' => 'Shuttlecocks',
                'slug' => $slug,
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }
    }

    /**
     * Willow grades only describe bats. On the Cricket parent they would be forced on balls and pads.
     */
    private function moveWillowGradeToBats(): void
    {
        $cricket = Category::query()->whereNull('parent_id')->where('slug', 'cricket')->first();
        $bats = $cricket ? Category::query()->where('parent_id', $cricket->id)->where('slug', 'bats')->first() : null;
        $grade = $cricket ? CategoryAttribute::query()->where('category_id', $cricket->id)->where('slug', 'grade')->first() : null;

        if (! $bats || ! $grade || CategoryAttribute::withTrashed()->where('category_id', $bats->id)->where('slug', 'grade')->exists()) {
            return;
        }

        $grade->update(['category_id' => $bats->id, 'name' => 'Willow Grade']);

        // "Popular" was a misspelling of poplar, the wood.
        DB::table('attribute_options')->where('attribute_id', $grade->id)->where('value', 'popular-willow')
            ->update(['label' => 'Poplar Willow', 'value' => 'poplar-willow']);
        DB::table('product_attribute_values')->where('attribute_id', $grade->id)->where('value', 'popular-willow')
            ->update(['value' => 'poplar-willow']);
    }

    private function renameWeight(): void
    {
        CategoryAttribute::query()
            ->where('slug', 'weight-kg')
            ->whereNull('unit')
            ->get()
            ->each(function (CategoryAttribute $attribute) {
                $taken = CategoryAttribute::withTrashed()
                    ->where('category_id', $attribute->category_id)
                    ->where('slug', 'weight')
                    ->exists();

                $attribute->update([
                    'name' => 'Weight',
                    'unit' => 'kg',
                    'slug' => $taken ? $attribute->slug : 'weight',
                ]);
            });
    }
};
