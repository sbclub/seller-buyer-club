<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('grade')->nullable()->after('moq');
            $table->decimal('item_weight', 10, 2)->nullable()->after('grade');
            $table->string('weight_unit', 10)->nullable()->after('item_weight');
            $table->string('target_audience')->nullable()->after('weight_unit');
            $table->string('skill_level')->nullable()->after('target_audience');
            $table->string('sport_category')->nullable()->after('skill_level');
            $table->string('age_group')->nullable()->after('sport_category');
            $table->json('product_tags')->nullable()->after('age_group');
            $table->string('variant_color')->nullable()->after('product_tags');
            $table->string('variant_material')->nullable()->after('variant_color');
            $table->string('variant_size')->nullable()->after('variant_material');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'grade',
                'item_weight',
                'weight_unit',
                'target_audience',
                'skill_level',
                'sport_category',
                'age_group',
                'product_tags',
                'variant_color',
                'variant_material',
                'variant_size',
            ]);
        });
    }
};
