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
        Schema::create('sample_request_attachments', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('sample_request_id')
                ->constrained('sample_requests')
                ->cascadeOnDelete();

            $table->string('file_path');

            $table->string('original_file_name')->nullable();

            $table->string('mime_type')->nullable();

            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();

            $table->index('sample_request_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_request_attachments');
    }
};
