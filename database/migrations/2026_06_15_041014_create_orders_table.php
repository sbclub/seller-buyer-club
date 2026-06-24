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
        Schema::create('orders', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->string('order_number')->unique();

            $table->foreignUuid('buyer_id')
                ->constrained('buyers')
                ->cascadeOnDelete();

            $table->foreignUuid('manufacturer_id')
                ->constrained('manufacturers')
                ->cascadeOnDelete();

            $table->decimal('subtotal', 12, 2);

            $table->decimal('discount_amount', 12, 2)
                ->default(0);

            $table->decimal('shipping_amount', 12, 2)
                ->default(0);

            $table->decimal('tax_amount', 12, 2)
                ->default(0);

            $table->decimal('grand_total', 12, 2);

            $table->enum('status', [
                'pending',
                'confirmed',
                'production',
                'quality_check',
                'ready_to_ship',
                'shipped',
                'delivered',
                'cancelled',
                'refunded',
            ])->default('pending');

            $table->timestamp('confirmed_at')->nullable();

            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index('buyer_id');
            $table->index('manufacturer_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
