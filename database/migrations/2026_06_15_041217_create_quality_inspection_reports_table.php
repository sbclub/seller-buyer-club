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
        Schema::create('quality_inspection_reports', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('quality_inspection_id')
                ->unique()
                ->constrained('quality_inspections')
                ->cascadeOnDelete();

            $table->longText('report');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_inspection_reports');
    }
};
