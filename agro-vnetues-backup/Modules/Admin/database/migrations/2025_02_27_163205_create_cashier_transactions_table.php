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
        Schema::create('cashier_transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('cash_register_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('cashier_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['debit', 'credit']);
            $table->string('description')->nullable();
            $table->foreign('cashier_id')->references('id')->on('cashiers');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('gl_id')->nullable();
            $table->date('date');
            $table->string('ref_no')->nullable();
            $table->integer('created_by')->unsigned()->nullable(true);
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('account_id')->references('id')->on('bank_accounts');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashier_transactions');
    }
};
