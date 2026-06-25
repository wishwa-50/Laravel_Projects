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
        Schema::create('loan_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->double('transaction_amount', 10, 2)->default(0);
            $table->double('capital_amount', 10, 2)->default(0);
            $table->double('interest_amount', 10, 2)->default(0);
            $table->double('default_amount', 10, 2)->default(0);
            $table->double('od_amount', 10, 2)->default(0);
            $table->double('early_settlement_fee', 10, 2)->default(0);
            $table->string('receipt_no', 50);
            $table->char('transaction_type', 5);
            $table->dateTime('created_date');
            $table->integer('created_user_id');
            $table->char('transaction_status', 5);
            $table->longText('remark');
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('pawning_loans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_transactions');
    }
};
