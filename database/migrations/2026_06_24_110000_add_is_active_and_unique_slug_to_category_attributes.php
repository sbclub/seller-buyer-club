<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_attributes', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('sort_order');

            $table->unique(['category_id', 'slug']);
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('category_attributes', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropUnique(['category_id', 'slug']);
            $table->dropColumn('is_active');
        });
    }
};
