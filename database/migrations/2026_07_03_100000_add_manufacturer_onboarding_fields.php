<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manufacturers', function (Blueprint $table) {
            $table->string('brand_name')->nullable()->after('company_logo');
            $table->string('brand_logo')->nullable()->after('brand_name');
            $table->string('whatsapp_number', 20)->nullable()->after('alternate_phone');
            $table->string('aadhar_number', 12)->nullable()->after('pan_number');
            $table->string('trademark_certificate_number')->nullable()->after('aadhar_number');
            $table->string('msme_registration_number')->nullable()->after('trademark_certificate_number');
            $table->boolean('is_product_customizable')->default(false)->after('msme_registration_number');
            $table->text('nature_of_products')->nullable()->after('is_product_customizable');
            $table->string('manufacturing_location')->nullable()->after('nature_of_products');
            $table->boolean('selling_on_other_platforms')->default(false)->after('manufacturing_location');
        });
    }

    public function down(): void
    {
        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropColumn([
                'brand_name',
                'brand_logo',
                'whatsapp_number',
                'aadhar_number',
                'trademark_certificate_number',
                'msme_registration_number',
                'is_product_customizable',
                'nature_of_products',
                'manufacturing_location',
                'selling_on_other_platforms',
            ]);
        });
    }
};
