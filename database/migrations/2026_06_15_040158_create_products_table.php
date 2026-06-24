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
        Schema::create('products', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('manufacturer_id')
                ->constrained('manufacturers')
                ->cascadeOnDelete();

            $table->foreignUuid('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('slug')->unique();

            $table->string('sku')->unique();

            $table->string('brand')->nullable();

            $table->text('short_description')->nullable();

            $table->longText('description')->nullable();

            $table->string('primary_image')->nullable();

            $table->decimal('base_price', 12, 2);

            $table->integer('moq')->default(1);

            $table->enum('status', [
                'draft',
                'pending_approval',
                'approved',
                'rejected',
                'archived',
            ])->default('draft');

            $table->uuid('approved_by')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index('manufacturer_id');
            $table->index('category_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
