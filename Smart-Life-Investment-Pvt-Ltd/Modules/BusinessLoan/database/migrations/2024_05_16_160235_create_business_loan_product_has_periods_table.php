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
        Schema::create('business_loan_product_has_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('business_loan_products');
            $table->unsignedBigInteger('period_id');
            $table->foreign('period_id')->references('id')->on('loan_periods');
            $table->integer('facility_no');
            $table->double('lower_range');
            $table->double('upper_range');
            $table->double('interest_rate');
            $table->double('od_rate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_product_has_periods');
    }
};
