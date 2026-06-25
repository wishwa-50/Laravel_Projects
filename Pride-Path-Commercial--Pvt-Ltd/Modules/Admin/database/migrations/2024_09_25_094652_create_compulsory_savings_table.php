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
        Schema::create('compulsory_savings', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type',['DR','CR','INT']);
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->foreign('transaction_id')->references('id')->on('payment_transaction_summaries');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->decimal('amount', 15, 2);
            $table->decimal('balance', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compulsory_savings');
    }
};
