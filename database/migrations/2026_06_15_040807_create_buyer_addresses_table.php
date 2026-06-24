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
        Schema::create('buyer_addresses', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('buyer_id')
                ->constrained('buyers')
                ->cascadeOnDelete();

            $table->enum('type', [
                'billing',
                'shipping',
                'warehouse',
            ]);

            $table->string('address_line_1');
            $table->string('address_line_2')->nullable();

            $table->string('city');
            $table->string('state');
            $table->string('country');
            $table->string('postal_code');

            $table->boolean('is_default')->default(false);

            $table->timestamps();

            $table->index('buyer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buyer_addresses');
    }
};
