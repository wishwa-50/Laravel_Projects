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
        Schema::create('pawning_loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->string('code')->unique();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('period');
            $table->unsignedBigInteger('type_id');
            $table->double('max_loan_amount', 10, 2);
            $table->double('loan_amount', 10, 2);
            $table->double('interest_amount', 10, 2);
            $table->double('agreed_amount', 10, 2);
            $table->double('installment_amount', 10, 2);
            $table->double('capital_balance_amount', 10, 2);
            $table->double('current_loan_amount', 10, 2)->default(0);
            $table->double('interest_balance_amount', 10, 2)->default(0);
            $table->integer('due_installment')->default(0);
            $table->double('arrears_amount', 10, 2)->default(0);
            $table->double('od_amount', 10, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->date('maturity_date')->nullable();
            $table->date('settled_date')->nullable();
            $table->dateTime('created_date');
            $table->unsignedBigInteger('created_user_id');
            $table->dateTime('approved_date')->nullable();
            $table->integer('approved_user_id')->nullable();
            $table->longText('approved_user_remark')->nullable();
            $table->longText('cash_issue_user_remark')->nullable();
            $table->longText('reject_user_remark')->nullable();
            $table->unsignedBigInteger('reject_user_id')->nullable();
            $table->dateTime('cash_issue_date')->nullable();
            $table->unsignedBigInteger('cash_issue_user_id')->nullable();
            $table->integer('loan_status')->default(0)->comment('0-pending,1-approved,2-cancelled,3-matured,4-settled,5-rejected');
            $table->integer('is_approved')->default(0)->comment('1-approved,0-pending');
            $table->integer('is_cash_issue')->default(0)->comment('1-issued,0-not issued');
            $table->date('loan_renewal_date');

            $table->string('cancel_request_reason')->nullable();
            $table->integer('cancel_request_user')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->integer('canceled_user')->nullable();
            $table->timestamps();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('cash_issue_user_id')->references('id')->on('users');
            $table->foreign('created_user_id')->references('id')->on('users');
            $table->foreign('type_id')->references('id')->on('pawning_types');
            $table->foreign('reject_user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawning_loans');
    }
};
