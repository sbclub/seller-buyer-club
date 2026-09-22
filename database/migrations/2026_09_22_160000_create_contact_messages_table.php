<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('reference_number')->unique();
            $table->string('inquiry_type');
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('subject');
            $table->text('message');

            $table->enum('status', [
                'open',
                'in_progress',
                'answered',
                'closed',
            ])->default('open');

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('inquiry_type');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
