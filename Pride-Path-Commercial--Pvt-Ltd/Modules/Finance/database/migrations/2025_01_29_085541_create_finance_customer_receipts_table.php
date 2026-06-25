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
        Schema::create('finance_customer_receipts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->string('receipt_no');
            $table->date('date');
            $table->unsignedBigInteger('customer_id');
            $table->enum('payment_method', ['cash', 'fund_transfer', 'cheque', 'card']);
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
            $table->unsignedBigInteger('gl_id')->nullable();
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->decimal('outstanding_amount', 15, 2);
            $table->decimal('paid_amount', 15, 2);
            $table->decimal('balance_amount', 15, 2);
            $table->text('description')->nullable();
            $table->string('ref_no');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->tinyInteger('approve_status')->nullable()->comment('NULL-pending, 0-rejected, 1-approved');
            $table->text('approve_comment')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_customer_receipts');
    }
};
