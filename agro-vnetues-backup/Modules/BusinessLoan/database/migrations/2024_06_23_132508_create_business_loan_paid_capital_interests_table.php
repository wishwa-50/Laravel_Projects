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
        Schema::create('business_loan_paid_capital_interests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('business_loan_facility_details');
            $table->float('paid_capital', 11, 2)->nullable()->default(0);
            $table->float('paid_interest', 11, 2)->nullable()->default(0);
            $table->float('over_payment', 11, 2)->nullable()->default(0);
            $table->float('paid_default', 11, 2)->nullable()->default(0);
            $table->float('paid_debit', 11, 2)->nullable()->default(0);
            $table->dateTime('date_time')->useCurrent();
            $table->enum('status', ['paid', 'cancelled'])->default('paid');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->string('receipt_no')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_paid_capital_interests');
    }
};
