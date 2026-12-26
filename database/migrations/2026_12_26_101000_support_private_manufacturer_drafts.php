<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manufacturer_import_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('file_name');
            $table->string('file_hash', 64)->index();
            $table->string('sheet_name')->nullable();
            $table->string('status', 20)->default('preview')->index();
            $table->json('mapping')->nullable();
            $table->json('rows')->nullable();
            $table->json('results')->nullable();
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('imported_at')->nullable();
            $table->timestamp('rolled_back_at')->nullable();
            $table->timestamps();
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            // A draft holds only what is known so far, so nothing beyond the company name is mandatory.
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('contact_person_name')->nullable()->change();
            $table->string('phone', 20)->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('approval_status', 20)->default('pending')->change();
            // NULL means "not answered yet", which is different from "no".
            $table->boolean('is_product_customizable')->nullable()->default(null)->change();
            $table->boolean('selling_on_other_platforms')->nullable()->default(null)->change();

            $table->string('owner_name')->nullable()->after('contact_person_designation');
            $table->boolean('is_unbranded')->default(false)->after('brand_name');
            $table->text('intake_notes')->nullable()->after('rejection_reason');
            $table->foreignUuid('import_batch_id')->nullable()->after('intake_notes')
                ->constrained('manufacturer_import_batches')->nullOnDelete();
            $table->unsignedInteger('import_row')->nullable()->after('import_batch_id');
            $table->timestamp('invitation_sent_at')->nullable()->after('import_row');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('manufacturer_addresses', function (Blueprint $table) {
            // Adds "operating", kept apart from the registered and factory addresses.
            $table->string('type', 30)->change();
            $table->string('address_line_1')->nullable()->change();
            $table->string('city')->nullable()->change();
            $table->string('state')->nullable()->change();
            $table->string('country')->nullable()->change();
            $table->string('postal_code')->nullable()->change();
        });

        Schema::table('manufacturer_documents', function (Blueprint $table) {
            $table->string('disk', 20)->default('public')->after('document_number');
        });
    }

    public function down(): void
    {
        Schema::table('manufacturer_documents', function (Blueprint $table) {
            $table->dropColumn('disk');
        });

        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropForeign(['import_batch_id']);
        });

        // Columns stay nullable: drafts saved in the meantime have gaps that cannot be filled in.
        Schema::table('manufacturers', function (Blueprint $table) {
            $table->dropColumn(['owner_name', 'is_unbranded', 'intake_notes', 'import_batch_id', 'import_row', 'invitation_sent_at']);
        });

        Schema::dropIfExists('manufacturer_import_batches');
    }
};
