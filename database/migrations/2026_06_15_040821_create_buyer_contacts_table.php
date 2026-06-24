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
        Schema::create('buyer_contacts', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('buyer_id')
                ->constrained('buyers')
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('designation')->nullable();

            $table->string('phone', 20);

            $table->string('email')->nullable();

            $table->boolean('is_primary')->default(false);

            $table->timestamps();

            $table->index('buyer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buyer_contacts');
    }
};
