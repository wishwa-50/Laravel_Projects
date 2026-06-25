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
        Schema::create('finance_scheduled_payment_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheduled_payment_id')->constrained('finance_scheduled_payments');
            $table->string('voucher_no');
            $table->decimal('payment_amount', 15, 2);
            $table->decimal('paid_amount', 15, 2)->nullable();
            $table->date('scheduled_date');
            $table->date('payment_date')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['cash', 'cheque', 'fund_transfer', 'card'])->nullable();
            $table->foreignId('credit_gl_id')->nullable()->constrained('finance_charts_of_accounts');
            $table->foreignId('bank_id')->nullable()->constrained('banks');
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts');
            $table->foreignId('cheque_id')->nullable()->constrained('cheque_book_registries');
            $table->string('cheque_no')->nullable();
            $table->string('fund_transfer_to')->nullable();
            $table->string('cheque_print_name')->nullable();
            $table->boolean('is_cash_cheque_print')->default(false);
            $table->boolean('is_print_ac_payee')->default(false);
            $table->boolean('is_print_only_voucher')->default(false);
            $table->boolean('is_print_voucher')->default(false);
            $table->string('ref_no')->nullable();
            $table->text('description');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->tinyInteger('approve_status')->nullable()->comment('null-pending, 1-approved, 0-rejected');
            $table->text('approve_comment')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users');
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_scheduled_payment_lists');
    }
};
