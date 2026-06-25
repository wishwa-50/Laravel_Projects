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
        Schema::table('customer_leasing_loan_has_cr_docs', function (Blueprint $table) {
            $table->dropColumn(['cr_document_url', 'cr_document_backup_1_url', 'cr_document_metadata', 'ownership', 'reference_details']);
        });

        Schema::table('cr_docs_has_docs', function (Blueprint $table) {
            $table->string('document_url')->after('document_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cr_docs_has_docs', function (Blueprint $table) {
            $table->dropColumn('document_url');
        });

        Schema::table('customer_leasing_loan_has_cr_docs', function (Blueprint $table) {
            $table->string('cr_document_url')->nullable();
            $table->string('cr_document_backup_1_url')->nullable();
            $table->json('cr_document_metadata')->nullable();
            $table->string('ownership')->nullable();
            $table->string('reference_details')->nullable();
        });
    }
};
