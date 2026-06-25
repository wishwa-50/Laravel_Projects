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
        Schema::create('finance_advance_payment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable(true);
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('cheque_id');
            $table->string('cheque_print_name', 50)->nullable(true);
            $table->decimal('amount', 15, 2);
            $table->integer('is_cash_cheque_print');
            $table->integer('is_print_ac_payee');
            $table->decimal('remaining_balance', 15, 2)->nullable(true);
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
            $table->foreign('supplier_id')->references('id')->on('finance_suppliers');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->foreign('cheque_id')->references('id')->on('cheque_book_registries');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_advance_payment');
    }
};
