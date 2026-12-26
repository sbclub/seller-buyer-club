<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['contact_messages', 'return_requests', 'product_inquiries', 'sample_requests'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                // One token per rendered form: a retry finds the first record instead of adding another.
                $table->uuid('submission_token')->nullable()->unique();
                // Set when a signed-in person sends the form, so their account page can list it.
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->text('staff_notes')->nullable();
                $table->timestamp('confirmation_sent_at')->nullable();
                $table->timestamp('closed_at')->nullable();
            });
        }

        Schema::table('return_requests', function (Blueprint $table) {
            $table->timestamp('delivered_at')->nullable();
            $table->unsignedInteger('report_window_hours')->nullable();
        });

        Schema::create('return_request_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('return_request_id')->constrained('return_requests')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_file_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
        });

        Schema::table('product_inquiries', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('product_inquiries', function (Blueprint $table) {
            // A quote request can come from a search or a sport, before any product is chosen.
            $table->uuid('product_id')->nullable()->change();
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('search_context')->nullable();
            $table->string('company_name')->nullable();
        });

        Schema::table('product_inquiries', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_inquiries', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::table('product_inquiries', function (Blueprint $table) {
            $table->dropColumn(['category_id', 'search_context', 'company_name']);
        });

        Schema::dropIfExists('return_request_attachments');

        Schema::table('return_requests', function (Blueprint $table) {
            $table->dropColumn(['delivered_at', 'report_window_hours']);
        });

        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropForeign(['assigned_to']);
                $table->dropUnique(['submission_token']);
            });

            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn(['submission_token', 'user_id', 'assigned_to', 'staff_notes', 'confirmation_sent_at', 'closed_at']);
            });
        }
    }
};
