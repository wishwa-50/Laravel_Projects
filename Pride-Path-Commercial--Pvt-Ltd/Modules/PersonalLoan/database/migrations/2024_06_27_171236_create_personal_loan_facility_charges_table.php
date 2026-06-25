<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personal_loan_facility_charges', function (Blueprint $table) {
            $table->id();
            $table->string('facility_code');
            $table->unsignedBigInteger('facility_id')->nullable();
            $table->foreign('facility_id')->references('id')->on('personal_loan_facility_details');
            $table->string('charges_type');
            $table->float('charge_amount', 11, 2);
            $table->float('payment_amount', 11, 2);
            $table->float('balance_amount', 11, 2);
            $table->enum('payment_type', ['cash', 'cheque', 'transfer']);
            $table->string('cheque_no')->nullable();
            $table->date('cheque_date')->nullable();
            $table->string('reference_no')->nullable();
            $table->enum('status', ['pending', 'paid']);
            $table->string('remark')->nullable();
            $table->string('reject_remark')->nullable();
            $table->string('receipt_no')->nullable();
            $table->unsignedBigInteger('status_by')->nullable();
            $table->string('status_ip')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_loan_facility_charges');
    }
};
