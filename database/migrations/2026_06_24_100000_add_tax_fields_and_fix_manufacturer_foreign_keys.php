<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manufacturers', function (Blueprint $table) {
            $table->string('gst_number', 15)->nullable()->after('annual_turnover');
            $table->string('pan_number', 10)->nullable()->after('gst_number');

            $table->index('gst_number');
            $table->index('pan_number');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropColumn('approved_by');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->foreignId('approved_by')
                ->nullable()
                ->after('approval_status')
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::table('manufacturer_verifications', function (Blueprint $table) {
            $table->dropColumn('performed_by');
        });

        Schema::table('manufacturer_verifications', function (Blueprint $table) {
            $table->foreignId('performed_by')
                ->after('remarks')
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('manufacturer_verifications', function (Blueprint $table) {
            $table->dropForeign(['performed_by']);
            $table->dropColumn('performed_by');
        });

        Schema::table('manufacturer_verifications', function (Blueprint $table) {
            $table->uuid('performed_by')->after('remarks');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn('approved_by');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->uuid('approved_by')->nullable()->after('approval_status');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropIndex(['gst_number']);
            $table->dropIndex(['pan_number']);
            $table->dropColumn(['gst_number', 'pan_number']);
        });
    }
};
