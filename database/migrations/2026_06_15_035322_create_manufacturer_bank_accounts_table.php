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
        Schema::create('manufacturer_bank_accounts', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->foreignUuid('manufacturer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('account_holder_name');

            $table->string('bank_name');

            $table->string('account_number');

            $table->string('ifsc_code');

            $table->string('branch_name')->nullable();

            $table->string('cancelled_cheque_path')->nullable();

            $table->enum('verification_status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');

            $table->boolean('is_primary')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturer_bank_accounts');
    }
};
