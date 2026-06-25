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
        Schema::create('personal_loan_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('personal_loan_facility_details');
            $table->float('paid_amount', 11, 2);
            $table->string('transaction_category')->nullable();
            $table->string('remark')->nullable();
            $table->enum('status', ['confirm', 'reject', 'return', 'canceled', 'pending-cancel']);
            $table->enum('payment_type', ['cash', 'cheque', 'transfer']);
            $table->string('cheque_no')->nullable();
            $table->date('cheque_date')->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->unsignedBigInteger('deposit_bank_id')->nullable();
            $table->foreign('deposit_bank_id')->references('id')->on('banks');
            $table->date('deposit_date')->nullable();
            $table->unsignedBigInteger('cash_in_hand_bank_id')->nullable();
            $table->foreign('cash_in_hand_bank_id')->references('id')->on('banks');
            $table->string('recipt_no');
            $table->string('reference_no')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->string('status_ip')->nullable();
            $table->string('created_ip')->nullable();
            $table->string('updated_ip')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_loan_payments');
    }
};
