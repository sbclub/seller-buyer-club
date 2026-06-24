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
        Schema::create('product_inquiries', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignUuid('buyer_id')->nullable()
                ->constrained('buyers')
                ->cascadeOnDelete();

            $table->foreignUuid('manufacturer_id')->nullable()
                ->constrained('manufacturers')
                ->cascadeOnDelete();

            $table->string('inquiry_number')->unique();

            $table->unsignedInteger('quantity')->nullable();

            $table->string('subject');

            $table->text('message');

            $table->enum('status', [
                'open',
                'in_progress',
                'answered',
                'closed',
            ])->default('open');

            $table->timestamp('last_replied_at')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index('product_id');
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
        Schema::dropIfExists('product_inquiries');
    }
};
