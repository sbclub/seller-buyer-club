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
        Schema::create('category_attributes', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('slug');

            $table->enum('input_type', [
                'text',
                'textarea',
                'number',
                'select',
                'multi_select',
                'radio',
                'checkbox',
                'color',
            ]);

            $table->boolean('is_required')->default(false);

            $table->boolean('is_filterable')->default(false);

            $table->boolean('is_variant')->default(false);

            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->softDeletes();

            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_attributes');
    }
};
