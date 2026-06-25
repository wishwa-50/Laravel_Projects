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
        Schema::create('finance_other_supplier_payments', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no');
            $table->foreignId('from_branch_id')->nullable()->constrained('branches');
            $table->foreignId('supplier_id')->nullable()->constrained('finance_suppliers');
            $table->date('payment_date');
            $table->enum('payment_method', ['cash', 'cheque', 'fund_transfer', 'card'])->nullable();
            $table->foreignId('bank_id')->nullable()->constrained('banks');
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts');
            $table->foreignId('cheque_id')->nullable()->constrained('cheque_book_registries');
            $table->decimal('amount', 15, 2);
            $table->string('fund_transfer_to')->nullable();
            $table->string('cheque_print_name')->nullable();
            $table->boolean('is_cash_cheque_print')->nullable();
            $table->boolean('is_print_ac_payee')->nullable();
            $table->boolean('is_print_only_voucher')->nullable();
            $table->boolean('is_print_voucher')->nullable();
            $table->foreignId('credit_gl_id')->constrained('finance_charts_of_accounts');
            $table->text('description')->nullable();
            $table->string('ref_no')->nullable();
            $table->tinyInteger('approve_status')->nullable()->comment('null-pending,1-approved,0-rejected');
            $table->text('approve_comment')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users');
            $table->timestamp('rejected_at')->nullable();
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_other_supplier_payments');
    }
};
