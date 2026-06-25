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
        Schema::create('customer_leasing_loan_has_cr_docs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_leasing_loan_id');
            $table->string('cr_document_url')->nullable();
            $table->string('cr_document_backup_1_url')->nullable();
            $table->json('cr_document_metadata')->nullable();
            $table->string('ownership')->nullable();
            $table->string('reference_details')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Highlight: Manually naming the foreign key to stay under 64 characters 💡
            $table->foreign('customer_leasing_loan_id', 'cust_lease_loan_cr_docs_fk')
                ->references('id')
                ->on('customer_leasing_loan')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_leasing_loan_has_cr_docs');
    }
};