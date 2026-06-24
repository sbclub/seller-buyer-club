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
        Schema::create('quality_inspection_items', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('quality_inspection_id')
                ->constrained('quality_inspections')
                ->cascadeOnDelete();

            $table->string('check_name');

            $table->enum('result', [
                'pending',
                'pass',
                'fail',
            ])->default('pending');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index('quality_inspection_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_inspection_items');
    }
};
