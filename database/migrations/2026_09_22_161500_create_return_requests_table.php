<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('reference_number')->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('order_id');
            $table->text('reason');

            $table->enum('status', [
                'open',
                'in_progress',
                'answered',
                'closed',
            ])->default('open');

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('email');
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_requests');
    }
};
