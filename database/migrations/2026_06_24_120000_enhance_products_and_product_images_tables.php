<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('special_offer')->nullable()->after('moq');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('approved_by');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('approved_by')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropColumn('thumbnail_path');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn('approved_by');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->uuid('approved_by')->nullable()->after('status');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('special_offer');
        });
    }
};
