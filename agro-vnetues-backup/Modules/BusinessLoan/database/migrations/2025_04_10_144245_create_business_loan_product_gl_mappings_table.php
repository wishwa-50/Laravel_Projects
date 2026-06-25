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
        Schema::create('business_loan_product_gl_mappings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('entry_posting_id');
            $table->unsignedBigInteger('gl_category_id')->nullable();
            $table->unsignedBigInteger('gl_id')->nullable();
            $table->tinyInteger('is_npl');
            $table->tinyInteger('status')->default(0);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('product_id')->references('id')->on('business_loan_products');
            $table->foreign('entry_posting_id')->references('id')->on('finance_entry_posting_categories');
            $table->foreign('gl_category_id')->references('id')->on('finance_categories');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_product_gl_mappings');
    }
};
