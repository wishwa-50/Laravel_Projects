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
        Schema::create('payment_transaction_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('facility_code');
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->double('amount', 11, 2);
            $table->double('compulsory_saving', 11, 2)->default(0);
            $table->double('default_amount', 11, 2)->default(0);
            $table->double('interest', 11, 2)->default(0);
            $table->double('capital', 11, 2)->default(0);
            $table->double('debit', 11, 2)->default(0);
            $table->double('credit', 11, 2)->default(0);
            $table->string('receipt_no')->nullable();
            $table->unsignedBigInteger('receipt_no_id')->nullable();
            $table->foreign('receipt_no_id')->references('id')->on('group_loan_payments');
            $table->enum('payment_type', ['cash', 'cheque', 'transfer', 'debit'])->default('debit');
            $table->string('transaction_category')->default('debit');
            $table->string('cheque_no')->nullable();
            $table->double('balance', 11, 2);
            $table->enum('status', ['confirm', 'reject', 'return', 'pending', 'pending-cancel'])->default('confirm');
            $table->string('remark')->nullable();
            $table->datetime('date')->nullable();
            $table->enum('installment_status', ['completed', 'pending'])->nullable();
            $table->double('compulsory_saving_balance', 11, 2)->default(0);
            $table->double('default_balance', 11, 2)->default(0);
            $table->double('interest_balance', 11, 2)->default(0);
            $table->double('capital_balance', 11, 2)->default(0);
            $table->unsignedBigInteger('status_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('created_ip')->nullable();
            $table->string('updated_ip')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transaction_summeries');
    }
};
