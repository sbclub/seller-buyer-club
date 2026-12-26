<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Unconfirmed terms stay empty instead of being stored as 0 or 1.
            $table->decimal('base_price', 12, 2)->nullable()->change();
            $table->integer('moq')->nullable()->default(null)->change();
        });

        Schema::table('product_inventory', function (Blueprint $table) {
            $table->unsignedInteger('stock_quantity')->nullable()->default(null)->change();
            $table->string('stock_status', 20)->default('unknown')->change();
        });

        // "In stock" with nothing in stock was only ever the old form default.
        DB::table('product_inventory')
            ->where('stock_status', 'in_stock')
            ->where('stock_quantity', 0)
            ->update(['stock_status' => 'unknown', 'stock_quantity' => null]);

        Schema::table('category_attributes', function (Blueprint $table) {
            $table->string('unit', 20)->nullable()->after('input_type');
            $table->boolean('applies_to_children')->default(true)->after('is_variant');
        });
    }

    public function down(): void
    {
        Schema::table('category_attributes', function (Blueprint $table) {
            $table->dropColumn(['unit', 'applies_to_children']);
        });

        DB::table('product_inventory')->whereNull('stock_quantity')->update(['stock_quantity' => 0]);
        DB::table('product_inventory')->where('stock_status', 'unknown')->update(['stock_status' => 'out_of_stock']);
    }
};
