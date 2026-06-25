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
        Schema::create('business_loan_charges_cancels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('business_loan_facility_details');
            $table->unsignedBigInteger('charges_id');
            $table->foreign('charges_id')->references('id')->on('business_loan_facility_charges');
            $table->enum('status', ['approved', 'pending', 'rejected'])->default('pending');
            $table->unsignedBigInteger('request_user')->nullable();
            $table->foreign('request_user')->references('id')->on('users');
            $table->string('request_user_remark')->nullable();
            $table->unsignedBigInteger('approved_user')->nullable();
            $table->foreign('approved_user')->references('id')->on('users');
            $table->string('approved_user_remark')->nullable();
            $table->string('reject_user_remark')->nullable();
            $table->unsignedBigInteger('reject_user')->nullable();
            $table->foreign('reject_user')->references('id')->on('users');
            $table->date('request_date')->nullable();
            $table->date('approved_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_charges_cancels');
    }
};
