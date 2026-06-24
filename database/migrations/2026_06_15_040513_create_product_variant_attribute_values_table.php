<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variant_attribute_values', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('variant_id')
                ->constrained('product_variants')
                ->cascadeOnDelete();

            $table->foreignUuid('attribute_id')
                ->constrained('category_attributes')
                ->cascadeOnDelete();

            $table->string('value');

            $table->timestamps();

            $table->index('variant_id');
            $table->index('attribute_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variant_attribute_values');
    }
};
