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
        Schema::create('manufacturer_documents', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('manufacturer_id')
                ->constrained('manufacturers')
                ->cascadeOnDelete();

            $table->enum('document_type', [
                'gst_certificate',
                'pan_card',
                'business_registration',
                'cancelled_cheque',
                'address_proof',
                'factory_image',
                'iso_certificate',
                'trademark_certificate',
                'other',
            ]);

            $table->string('document_number')->nullable();

            $table->string('file_path');

            $table->string('original_file_name')->nullable();

            $table->string('mime_type')->nullable();

            $table->unsignedBigInteger('file_size')->nullable();

            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index('manufacturer_id');
            $table->index('document_type');
            $table->index('verification_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturer_documents');
    }
};
