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
        Schema::create('finance_petty_cash_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reimburse_header_id');
            $table->unsignedBigInteger('branch_id')->nullable(true);
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('bank_account_id');
            $table->unsignedBigInteger('gl_id');
            $table->unsignedBigInteger('cheque_id');
            $table->decimal('amount', 15, 2);
            $table->tinyInteger('payment_method')->nullable()->comment('1-cash, 2-fund transfer, 3-cheque');
            $table->string('cheque_print_name', 200)->nullable(true);
            $table->string('fund_transfer_to', 200)->nullable(true);
            $table->integer('is_cash_cheque_print')->default(0);
            $table->integer('is_print_ac_payee')->default(0);
            $table->integer('is_print_only_voucher')->default(0);
            $table->integer('ref_no')->nullable(true)->comment('petty_cash_reimburse_header_id');
            $table->integer('is_print_voucher')->default(0);
            $table->string('description')->nullable(true);
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('updated_by')->nullable(true);
            $table->dateTime('updated_date')->nullable(true);
            $table->tinyInteger('approve_status')->nullable()->comment('0-Rejected, 1-Approved');
            $table->integer('approved_by')->nullable(true);
            $table->dateTime('approved_date')->nullable(true);
            $table->integer('rejected_by')->nullable(true);
            $table->dateTime('rejected_date')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('reimburse_header_id')->references('id')->on('finance_petty_cash_reimbursement_headers');
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('cheque_id')->references('id')->on('cheque_book_registries');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_petty_cash_payments');
    }
};
