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
        Schema::create('sample_shipments', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('sample_request_id')
                ->unique()
                ->constrained('sample_requests')
                ->cascadeOnDelete();

            $table->string('courier_name')->nullable();

            $table->string('tracking_number')->nullable();

            $table->date('shipped_date')->nullable();

            $table->date('expected_delivery_date')->nullable();

            $table->date('delivered_date')->nullable();

            $table->enum('status', [
                'pending',
                'shipped',
                'in_transit',
                'delivered',
                'returned',
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('tracking_number');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_shipments');
    }
};
