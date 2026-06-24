<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_inquiries', function (Blueprint $table) {
            $table->string('contact_name')->nullable()->after('inquiry_number');
            $table->string('contact_email')->nullable()->after('contact_name');
            $table->string('contact_phone', 30)->nullable()->after('contact_email');
        });

        Schema::table('sample_requests', function (Blueprint $table) {
            $table->dropForeign(['buyer_id']);
        });

        Schema::table('sample_requests', function (Blueprint $table) {
            $table->uuid('buyer_id')->nullable()->change();
            $table->string('contact_name')->nullable()->after('request_number');
            $table->string('contact_email')->nullable()->after('contact_name');
            $table->string('contact_phone', 30)->nullable()->after('contact_email');
            $table->text('shipping_address')->nullable()->after('message');
        });

        Schema::table('sample_requests', function (Blueprint $table) {
            $table->foreign('buyer_id')->references('id')->on('buyers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_inquiries', function (Blueprint $table) {
            $table->dropColumn(['contact_name', 'contact_email', 'contact_phone']);
        });

        Schema::table('sample_requests', function (Blueprint $table) {
            $table->dropForeign(['buyer_id']);
            $table->dropColumn(['contact_name', 'contact_email', 'contact_phone', 'shipping_address']);
        });

        Schema::table('sample_requests', function (Blueprint $table) {
            $table->uuid('buyer_id')->nullable(false)->change();
            $table->foreign('buyer_id')->references('id')->on('buyers')->cascadeOnDelete();
        });
    }
};
