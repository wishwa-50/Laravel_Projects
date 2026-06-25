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
        Schema::create('personal_loan_payment_cancels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('personal_loan_facility_details');
            $table->unsignedBigInteger('receipt_no_id')->nullable();
            $table->foreign('receipt_no_id')->references('id')->on('personal_loan_payments');
            $table->float('receipt_amount', 11, 2);
            $table->enum('status', ['pending', 'approved', 'reject'])->default('pending');
            $table->string('request_user_remark')->nullable();
            $table->unsignedBigInteger('request_user_id')->nullable();
            $table->foreign('request_user_id')->references('id')->on('users');
            $table->string('request_ip')->nullable();
            $table->string('approved_user_remark')->nullable();
            $table->unsignedBigInteger('approved_user_id')->nullable();
            $table->foreign('approved_user_id')->references('id')->on('users');
            $table->string('approved_ip')->nullable();
            $table->string('reject_ip')->nullable();
            $table->unsignedBigInteger('reject_user_id')->nullable();
            $table->foreign('reject_user_id')->references('id')->on('users');
            $table->string('reject_user_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_loan_payment_cancels');
    }
};
