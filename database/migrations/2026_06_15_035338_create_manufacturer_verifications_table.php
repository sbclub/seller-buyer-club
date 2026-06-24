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
        Schema::create('manufacturer_verifications', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('manufacturer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('action', [
                'submitted',
                'under_review',
                'approved',
                'rejected',
                'suspended',
                'reactivated',
            ]);

            $table->text('remarks')->nullable();

            $table->uuid('performed_by');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturer_verifications');
    }
};
