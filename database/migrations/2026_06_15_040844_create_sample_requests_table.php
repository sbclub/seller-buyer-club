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
        Schema::create('sample_requests', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->string('request_number')->unique();

            $table->foreignUuid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignUuid('buyer_id')
                ->constrained('buyers')
                ->cascadeOnDelete();

            $table->foreignUuid('manufacturer_id')
                ->constrained('manufacturers')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->text('message')->nullable();

            $table->decimal('sample_cost', 12, 2)
                ->default(0);

            $table->enum('status', [
                'requested',
                'approved',
                'rejected',
                'shipped',
                'delivered',
                'cancelled',
            ])->default('requested');

            $table->timestamp('approved_at')->nullable();

            $table->timestamp('rejected_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index('buyer_id');
            $table->index('manufacturer_id');
            $table->index('product_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_requests');
    }
};
