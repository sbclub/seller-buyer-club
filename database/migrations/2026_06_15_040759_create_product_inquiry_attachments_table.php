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
        Schema::create('product_inquiry_attachments', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('message_id')
                ->constrained('product_inquiry_messages')
                ->cascadeOnDelete();

            $table->string('file_path');

            $table->string('original_file_name')->nullable();

            $table->string('mime_type')->nullable();

            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();

            $table->index('message_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_inquiry_attachments');
    }
};
