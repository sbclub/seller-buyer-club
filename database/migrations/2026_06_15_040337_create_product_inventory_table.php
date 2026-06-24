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
        Schema::create('product_inventory', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('product_id')
                ->unique()
                ->constrained('products')
                ->cascadeOnDelete();

            $table->unsignedInteger('stock_quantity')->default(0);

            $table->enum('stock_status', [
                'in_stock',
                'out_of_stock',
                'pre_order',
            ])->default('in_stock');

            $table->integer('lead_time_days')->nullable();

            $table->integer('manufacturing_time_days')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_inventory');
    }
};
