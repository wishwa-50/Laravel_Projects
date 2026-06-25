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
        Schema::create('cr_docs_has_docs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_leasing_loan_has_cr_doc_id');
            $table->string('document_type')->nullable();
            $table->string('document_name')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('customer_leasing_loan_has_cr_doc_id', 'cr_doc_relation_fk')
                  ->references('id')
                  ->on('customer_leasing_loan_has_cr_docs')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_docs_has_docs');
    }
};
