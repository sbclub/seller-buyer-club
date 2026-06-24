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
        Schema::create('manufacturers', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('company_name');

            $table->string('company_slug')->unique();

            $table->string('company_logo')->nullable();

            $table->string('contact_person_name');

            $table->string('contact_person_designation')->nullable();

            $table->string('phone', 20);

            $table->string('alternate_phone', 20)->nullable();

            $table->string('email');

            $table->string('alternate_email')->nullable();

            $table->string('website')->nullable();

            $table->string('business_type')->nullable();

            $table->longText('business_description')->nullable();

            $table->year('established_year')->nullable();

            $table->unsignedInteger('employee_count')->nullable();

            $table->decimal('annual_turnover', 15, 2)->nullable();

            $table->enum('approval_status', [
                'pending',
                'under_review',
                'approved',
                'rejected',
                'suspended',
            ])->default('pending');

            $table->uuid('approved_by')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->index('approval_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturers');
    }
};
