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
        Schema::create('finance_other_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('gl_id');
            $table->unsignedBigInteger('cheque_id');
            $table->decimal('amount',15,2);
            $table->string('cheque_print_name',200)->nullable(true);
            $table->integer('is_cash_cheque_print')->default(0);
            $table->integer('is_print_ac_payee')->default(0);
            $table->integer('is_print_only_voucher')->default(0);
            $table->integer('ref_no')->nullable(true);
            $table->string('description')->nullable(true);
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('updated_by')->nullable(true);
            $table->dateTime('updated_date')->nullable(true);
            $table->integer('approved_by')->nullable(true);
            $table->dateTime('approved_date')->nullable(true);
            $table->integer('rejected_by')->nullable(true);
            $table->dateTime('rejected_date')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->foreign('cheque_id')->references('id')->on('cheque_book_registries');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_other_payments');
    }
};
